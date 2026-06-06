<?php

namespace App\Services;

use App\Models\Connection;
use App\Models\User;
use Illuminate\Support\Collection;

class TransportOptimizer
{
    public function findRoutes(?Collection $connections = null): Collection
    {
        if ($connections === null) {
            $connections = Connection::with(['demand', 'offer', 'demand.user', 'offer.user', 'product'])
                ->where('status', 'aceita')
                ->whereNull('transportador_id')
                ->get();
        }

        $porOrigem = $connections->groupBy(function (Connection $conn) {
            return $this->extrairCidade(
                $conn->offer->localizacao ?? $conn->offer->user->endereco ?? ''
            );
        })->filter(fn($group, $key) => !empty($key));

        $rotas = collect();

        foreach ($porOrigem as $cidade => $conexoes) {
            $destinos = $conexoes->groupBy(function (Connection $conn) {
                return $this->extrairCidade($conn->demand->user->endereco ?? '');
            })->filter(fn($group, $key) => !empty($key));

            foreach ($destinos as $destino => $conexoesDestino) {
                $totalCarga = $conexoesDestino->sum('quantidade_fechada');

                $rotas->push([
                    'rota' => "{$cidade} → {$destino}",
                    'connections' => $conexoesDestino->values(),
                    'total_carga' => $totalCarga,
                    'qtd_conexoes' => $conexoesDestino->count(),
                    'economia' => $conexoesDestino->count() > 1
                        ? "Carga combinada: {$conexoesDestino->count()} conexões"
                        : 'Carga única',
                ]);
            }
        }

        return $rotas->sortByDesc('total_carga')->values();
    }

    public function suggestForTransporter(User $transporter): Collection
    {
        $connections = Connection::with(['demand', 'offer', 'demand.user', 'offer.user', 'product'])
            ->where('status', 'aceita')
            ->whereNull('transportador_id')
            ->get();

        if ($connections->isEmpty()) {
            return collect();
        }

        $regiaoTransp = $this->extrairRegiao($transporter->endereco ?? '');
        $rotas = $this->findRoutes($connections);

        if ($regiaoTransp) {
            $rotas = $rotas->map(function ($rota) use ($regiaoTransp) {
                $rota['prioritaria'] = str_contains($rota['rota'], $regiaoTransp);
                return $rota;
            })->sortByDesc('prioritaria')->values();
        }

        return $rotas;
    }

    private function extrairCidade(?string $endereco): ?string
    {
        if (empty($endereco)) {
            return null;
        }

        if (preg_match('/^([^,]+?)\s*[-–]\s*[A-Z]{2}$/i', trim($endereco), $matches)) {
            return trim($matches[1]);
        }

        if (preg_match('/,\s*([^,]+?)\s*[-–]\s*[A-Z]{2}$/i', trim($endereco), $matches)) {
            return trim($matches[1]);
        }

        $partes = preg_split('/[,]+/', $endereco);
        return trim(end($partes));
    }

    private function extrairRegiao(?string $endereco): ?string
    {
        if (empty($endereco)) {
            return null;
        }

        if (preg_match('/[-–\s]+([A-Z]{2})$/i', trim($endereco), $matches)) {
            return strtoupper($matches[1]);
        }
        return null;
    }
}
