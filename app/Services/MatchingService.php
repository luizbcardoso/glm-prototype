<?php

namespace App\Services;

use App\Models\Connection;
use App\Models\Demand;
use App\Models\Offer;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class MatchingService
{
    public function suggestForOffer(Offer $offer): Collection
    {
        $candidates = Demand::with('user', 'product')
            ->where('product_id', $offer->product_id)
            ->where('status', 'aberta')
            ->where('quantidade_remanescente', '>', 0)
            ->where('preco_max', '>=', $offer->preco_min)
            ->get();

        return $candidates->map(function (Demand $demand) use ($offer) {
            $score = 0;
            $motivos = [];

            $spread = $demand->preco_max - $offer->preco_min;
            $scorePreco = min(50, ($spread / max($offer->preco_min, 1)) * 50);
            $score += $scorePreco;
            if ($scorePreco > 10) {
                $motivos[] = 'Preço ' . number_format(($spread / $offer->preco_min) * 100, 1) . '% acima do mínimo';
            }

            $qtdMatch = min($offer->quantidade_disponivel, $demand->quantidade_remanescente);
            $scoreVolume = ($qtdMatch / max($demand->quantidade_remanescente, 1)) * 30;
            $score += $scoreVolume;
            if ($scoreVolume > 5) {
                $motivos[] = 'Cobre ' . number_format(($qtdMatch / $demand->quantidade_remanescente) * 100, 0) . '% da demanda';
            }

            $scoreLocal = 0;
            $regiaoOferta = $this->extrairRegiao($offer->localizacao ?? '');
            $regiaoDemanda = $this->extrairRegiao($demand->user->endereco ?? '');
            if ($regiaoOferta && $regiaoDemanda && $regiaoOferta === $regiaoDemanda) {
                $scoreLocal = 20;
                $motivos[] = 'Mesma região';
            }
            $score += $scoreLocal;

            return [
                'demand' => $demand,
                'score' => round(min(100, $score), 1),
                'motivo' => $motivos ? implode(' + ', $motivos) : 'Demanda compatível',
            ];
        })->sortByDesc('score')->take(10)->values();
    }

    public function suggestForDemand(Demand $demand): Collection
    {
        $candidates = Offer::with('user', 'product')
            ->where('product_id', $demand->product_id)
            ->where('status', 'disponivel')
            ->where('quantidade_disponivel', '>', 0)
            ->where('preco_min', '<=', $demand->preco_max)
            ->get();

        return $candidates->map(function (Offer $offer) use ($demand) {
            $score = 0;
            $motivos = [];

            $spread = $demand->preco_max - $offer->preco_min;
            $scorePreco = min(50, ($spread / max($demand->preco_max, 1)) * 50);
            $score += $scorePreco;
            if ($scorePreco > 10) {
                $motivos[] = $spread > 0
                    ? number_format(($spread / $demand->preco_max) * 100, 1) . '% abaixo do teto'
                    : 'Preço no teto';
            }

            $qtdMatch = min($offer->quantidade_disponivel, $demand->quantidade_remanescente);
            $scoreVolume = ($qtdMatch / max($offer->quantidade_disponivel, 1)) * 30;
            $score += $scoreVolume;
            if ($scoreVolume > 5) {
                $motivos[] = 'Aproveita ' . number_format($qtdMatch, 0) . ' unidades da oferta';
            }

            $scoreLocal = 0;
            $regiaoOferta = $this->extrairRegiao($offer->localizacao ?? '');
            $regiaoDemanda = $this->extrairRegiao($demand->user->endereco ?? '');
            if ($regiaoOferta && $regiaoDemanda && $regiaoOferta === $regiaoDemanda) {
                $scoreLocal = 20;
                $motivos[] = 'Mesma região';
            }
            $score += $scoreLocal;

            return [
                'offer' => $offer,
                'score' => round(min(100, $score), 1),
                'motivo' => $motivos ? implode(' + ', $motivos) : 'Oferta compatível',
            ];
        })->sortByDesc('score')->take(10)->values();
    }

    public function acceptMatch(Connection $connection): void
    {
        DB::transaction(function () use ($connection) {
            $demand = $connection->demand;
            $offer = $connection->offer;

            $demand->fresh();
            $offer->fresh();

            if ($connection->quantidade_fechada > $demand->quantidade_remanescente) {
                throw new \DomainException('Quantidade excede o remanescente da demanda');
            }
            if ($connection->quantidade_fechada > $offer->quantidade_disponivel) {
                throw new \DomainException('Quantidade excede o disponível da oferta');
            }

            $connection->update(['status' => 'aceita']);

            $demand->decrement('quantidade_remanescente', $connection->quantidade_fechada);
            $demand->fresh();
            if ($demand->quantidade_remanescente <= 0) {
                $demand->update(['status' => 'fechada']);
            } else {
                $demand->update(['status' => 'negociando']);
            }

            $offer->decrement('quantidade_disponivel', $connection->quantidade_fechada);
            $offer->fresh();
            if ($offer->quantidade_disponivel <= 0) {
                $offer->update(['status' => 'fechada']);
            } else {
                $offer->update(['status' => 'negociando']);
            }
        });
    }

    public function declineMatch(Connection $connection): void
    {
        $connection->update(['status' => 'recusada']);
    }

    private function extrairRegiao(string $endereco): ?string
    {
        if (preg_match('/[-\s]+([A-Z]{2})$/i', trim($endereco), $matches)) {
            return strtoupper($matches[1]);
        }
        return null;
    }
}
