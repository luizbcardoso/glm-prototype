<?php

namespace App\Http\Controllers;

use App\Models\Connection;
use Illuminate\Http\Request;

class GraphController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        if ($user->tipo === 'produtor') {
            return response()->json([
                'type' => 'simple',
                'connections' => Connection::with('demand', 'offer', 'product')
                    ->where('offer_user_id', $user->id)
                    ->orWhere('demand_user_id', $user->id)
                    ->orderBy('created_at', 'desc')
                    ->get(),
            ]);
        }

        $connections = Connection::with('demand', 'offer', 'demand.user', 'offer.user', 'product', 'transportador')
            ->whereIn('status', ['pendente', 'aceita', 'finalizada'])
            ->get();

        $nodes = [];
        $edges = [];
        $x = 0;
        $y = 0;

        foreach ($connections as $conn) {
            $demandNodeId = 'demand-' . $conn->demand_id;
            if (!isset($nodes[$demandNodeId])) {
                $nodes[$demandNodeId] = [
                    'id' => $demandNodeId,
                    'type' => 'demand',
                    'position' => ['x' => $x, 'y' => $y],
                    'data' => [
                        'label' => $conn->demand->user->name . ': ' . $conn->product->name,
                        'type' => 'demand',
                        'user_name' => $conn->demand->user->name,
                        'user_tipo' => $conn->demand->user->tipo,
                        'product' => $conn->product->name,
                        'quantity' => $conn->demand->quantidade,
                        'remanescente' => $conn->demand->quantidade_remanescente,
                        'status' => $conn->demand->status,
                    ],
                ];
                $x += 250;
            }

            $offerNodeId = 'offer-' . $conn->offer_id;
            if (!isset($nodes[$offerNodeId])) {
                $nodes[$offerNodeId] = [
                    'id' => $offerNodeId,
                    'type' => 'offer',
                    'position' => ['x' => $x, 'y' => $y + 120],
                    'data' => [
                        'label' => $conn->offer->user->name . ': ' . $conn->offer->quantidade . 't',
                        'type' => 'offer',
                        'user_name' => $conn->offer->user->name,
                        'user_tipo' => $conn->offer->user->tipo,
                        'product' => $conn->product->name,
                        'quantity' => $conn->offer->quantidade,
                        'disponivel' => $conn->offer->quantidade_disponivel,
                        'status' => $conn->offer->status,
                    ],
                ];
                $x += 250;
            }

            $edges[] = [
                'id' => 'conn-' . $conn->id,
                'source' => $demandNodeId,
                'target' => $offerNodeId,
                'label' => $conn->quantidade_fechada . 't @ R$ ' . number_format($conn->preco_fechado, 2),
                'data' => ['status' => $conn->status, 'connection_id' => $conn->id],
            ];

            if ($conn->transportador_id && $conn->transportador) {
                $transpNodeId = 'transp-' . $conn->transportador_id;
                if (!isset($nodes[$transpNodeId])) {
                    $nodes[$transpNodeId] = [
                        'id' => $transpNodeId,
                        'type' => 'transport',
                        'position' => ['x' => $x, 'y' => $y + 240],
                        'data' => [
                            'label' => 'Transporte: ' . $conn->transportador->name,
                            'type' => 'transport',
                            'user_name' => $conn->transportador->name,
                            'user_tipo' => 'transportador',
                        ],
                    ];
                    $x += 250;
                }
            }
        }

        return response()->json([
            'type' => 'graph',
            'nodes' => array_values($nodes),
            'edges' => $edges,
        ]);
    }
}
