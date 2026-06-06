<?php

namespace App\Services;

use App\Models\User;
use App\Models\Connection;
use App\Models\Demand;
use App\Models\Offer;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class RecommendationEngine
{
    public function personalizedFeed(User $user): Collection
    {
        $feed = match ($user->tipo) {
            'produtor' => $this->feedForProducer($user),
            'cooperativa', 'exportador', 'industria' => $this->feedForBuyer($user),
            'transportador' => $this->feedForTransporter($user),
            default => collect(),
        };

        return $feed->sortByDesc('urgencia')->take(20)->values();
    }

    private function feedForProducer(User $user): Collection
    {
        $feed = collect();

        $produtosFrequentes = Offer::where('user_id', $user->id)
            ->select('product_id', DB::raw('count(*) as total'))
            ->groupBy('product_id')
            ->orderByDesc('total')
            ->take(3)
            ->pluck('product_id');

        if ($produtosFrequentes->isNotEmpty()) {
            $demands = Demand::with('user', 'product')
                ->whereIn('product_id', $produtosFrequentes)
                ->where('status', 'aberta')
                ->where('quantidade_remanescente', '>', 0)
                ->orderBy('preco_max', 'desc')
                ->take(10)
                ->get();

            foreach ($demands as $demand) {
                $diasRestantes = $demand->data_fim
                    ? now()->diffInDays($demand->data_fim, false)
                    : null;

                $feed->push([
                    'tipo' => 'demanda_relevante',
                    'titulo' => "{$demand->user->name} quer {$demand->product->name}",
                    'descricao' => "Qtd: {$demand->quantidade_remanescente} {$demand->product->unidade} | Máx: R\$ " . number_format($demand->preco_max, 2),
                    'dados' => $demand,
                    'urgencia' => $diasRestantes !== null && $diasRestantes > 0 ? max(1, 30 - (int)$diasRestantes) : 1,
                ]);
            }
        }

        $pendingConnections = Connection::with('demand', 'offer', 'product')
            ->where('offer_user_id', $user->id)
            ->where('status', 'pendente')
            ->get();

        foreach ($pendingConnections as $conn) {
            $feed->push([
                'tipo' => 'conexao_pendente',
                'titulo' => 'Match pendente: ' . $conn->product->name,
                'descricao' => "{$conn->quantidade_fechada} @ R\$ " . number_format($conn->preco_fechado, 2),
                'dados' => $conn,
                'urgencia' => 30,
            ]);
        }

        return $feed;
    }

    private function feedForBuyer(User $user): Collection
    {
        $feed = collect();

        $produtosFrequentes = Demand::where('user_id', $user->id)
            ->select('product_id', DB::raw('count(*) as total'))
            ->groupBy('product_id')
            ->orderByDesc('total')
            ->take(3)
            ->pluck('product_id');

        if ($produtosFrequentes->isNotEmpty()) {
            $offers = Offer::with('user', 'product')
                ->whereIn('product_id', $produtosFrequentes)
                ->where('status', 'disponivel')
                ->where('quantidade_disponivel', '>', 0)
                ->orderBy('preco_min', 'asc')
                ->take(10)
                ->get();

            foreach ($offers as $offer) {
                $feed->push([
                    'tipo' => 'oferta_relevante',
                    'titulo' => "{$offer->user->name} oferece {$offer->product->name}",
                    'descricao' => "{$offer->quantidade_disponivel} {$offer->product->unidade} | A partir de R\$ " . number_format($offer->preco_min, 2),
                    'dados' => $offer,
                    'urgencia' => 15,
                ]);
            }
        }

        $pendingConnections = Connection::with('demand', 'offer', 'product')
            ->where('demand_user_id', $user->id)
            ->where('status', 'pendente')
            ->get();

        foreach ($pendingConnections as $conn) {
            $feed->push([
                'tipo' => 'conexao_pendente',
                'titulo' => 'Match pendente: ' . $conn->product->name,
                'descricao' => "{$conn->quantidade_fechada} @ R\$ " . number_format($conn->preco_fechado, 2),
                'dados' => $conn,
                'urgencia' => 30,
            ]);
        }

        return $feed;
    }

    private function feedForTransporter(User $user): Collection
    {
        $feed = collect();
        $optimizer = app(TransportOptimizer::class);
        $rotas = $optimizer->suggestForTransporter($user);

        foreach ($rotas as $rota) {
            $feed->push([
                'tipo' => 'rota_disponivel',
                'titulo' => 'Rota: ' . $rota['rota'],
                'descricao' => "{$rota['total_carga']} carga | {$rota['qtd_conexoes']} conexões | {$rota['economia']}",
                'dados' => $rota,
                'urgencia' => $rota['qtd_conexoes'] * 5,
            ]);
        }

        if ($feed->isEmpty()) {
            $feed->push([
                'tipo' => 'sem_rotas',
                'titulo' => 'Nenhuma rota disponível',
                'descricao' => 'Novas rotas aparecerão quando conexões forem fechadas.',
                'dados' => null,
                'urgencia' => 0,
            ]);
        }

        return $feed;
    }

    public function marketInsights(): array
    {
        $totalDemandas = Demand::where('status', 'aberta')
            ->where('quantidade_remanescente', '>', 0)
            ->count();

        $topProdutos = Demand::select(
            'product_id',
            DB::raw('COUNT(*) as total_demandas'),
            DB::raw('SUM(quantidade_remanescente) as volume_total')
        )
            ->where('status', 'aberta')
            ->where('quantidade_remanescente', '>', 0)
            ->groupBy('product_id')
            ->orderByDesc('total_demandas')
            ->take(5)
            ->with('product')
            ->get()
            ->map(fn($item) => [
                'produto' => $item->product->name,
                'demandas' => $item->total_demandas,
                'volume' => round($item->volume_total, 0),
                'unidade' => $item->product->unidade,
            ]);

        return [
            'total_demandas_abertas' => $totalDemandas,
            'top_produtos' => $topProdutos,
        ];
    }
}
