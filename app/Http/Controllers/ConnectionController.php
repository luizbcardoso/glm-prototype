<?php

namespace App\Http\Controllers;

use App\Models\Connection;
use App\Models\Demand;
use App\Models\Offer;
use App\Services\MatchingService;
use Illuminate\Http\Request;

class ConnectionController extends Controller
{
    public function __construct(
        private MatchingService $matchingService
    ) {}

    public function index(Request $request)
    {
        $user = $request->user();

        $connections = Connection::with('demand', 'offer', 'demand.user', 'offer.user', 'product')
            ->where(function ($q) use ($user) {
                $q->where('demand_user_id', $user->id)
                  ->orWhere('offer_user_id', $user->id)
                  ->orWhere('transportador_id', $user->id);
            })
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return response()->json($connections);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'demand_id' => 'required|exists:demands,id',
            'offer_id' => 'required|exists:offers,id',
            'quantidade_fechada' => 'required|numeric|min:0.01',
            'preco_fechado' => 'required|numeric|min:0.01',
        ]);

        $demand = Demand::findOrFail($validated['demand_id']);
        $offer = Offer::findOrFail($validated['offer_id']);

        abort_if($demand->status !== 'aberta', 422, 'Demanda não está aberta');
        abort_if($offer->status !== 'disponivel', 422, 'Oferta não está disponível');
        abort_if($validated['quantidade_fechada'] > $demand->quantidade_remanescente, 422, 'Quantidade excede remanescente');
        abort_if($validated['quantidade_fechada'] > $offer->quantidade_disponivel, 422, 'Quantidade excede disponível');
        abort_if($validated['preco_fechado'] > $demand->preco_max, 422, 'Preço acima do máximo');
        abort_if($validated['preco_fechado'] < $offer->preco_min, 422, 'Preço abaixo do mínimo');

        $connection = Connection::create([
            'demand_id' => $demand->id,
            'offer_id' => $offer->id,
            'demand_user_id' => $demand->user_id,
            'offer_user_id' => $offer->user_id,
            'product_id' => $demand->product_id,
            'quantidade_fechada' => $validated['quantidade_fechada'],
            'preco_fechado' => $validated['preco_fechado'],
            'status' => 'pendente',
        ]);

        return response()->json($connection->load('demand', 'offer'), 201);
    }

    public function updateStatus(Request $request, Connection $connection)
    {
        $validated = $request->validate([
            'status' => 'required|in:aceita,recusada,finalizada',
        ]);

        if ($validated['status'] === 'aceita') {
            $this->matchingService->acceptMatch($connection);
        } elseif ($validated['status'] === 'recusada') {
            $this->matchingService->declineMatch($connection);
        } else {
            $connection->update(['status' => 'finalizada']);
        }

        return response()->json($connection->fresh()->load('demand', 'offer'));
    }
}
