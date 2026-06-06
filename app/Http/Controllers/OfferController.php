<?php

namespace App\Http\Controllers;

use App\Models\Offer;
use Illuminate\Http\Request;

class OfferController extends Controller
{
    public function index(Request $request)
    {
        $query = Offer::with('user', 'product')
            ->when($request->product_id, fn($q, $v) => $q->where('product_id', $v))
            ->when($request->status, fn($q, $v) => $q->where('status', $v))
            ->when($request->user_id, fn($q, $v) => $q->where('user_id', $v))
            ->when($request->localizacao, fn($q, $v) => $q->where('localizacao', 'like', "%{$v}%"))
            ->orderBy('created_at', 'desc');

        return response()->json($query->paginate(20));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantidade' => 'required|numeric|min:0.01',
            'preco_min' => 'required|numeric|min:0.01',
            'localizacao' => 'nullable|string|max:255',
            'descricao' => 'nullable|string|max:500',
        ]);

        $validated['user_id'] = $request->user()->id;
        $validated['quantidade_disponivel'] = $validated['quantidade'];

        $offer = Offer::create($validated);

        return response()->json($offer->load('user', 'product'), 201);
    }

    public function show(Offer $offer)
    {
        return response()->json(
            $offer->load('user', 'product', 'connections.demand', 'connections.demand.user')
        );
    }

    public function update(Request $request, Offer $offer)
    {
        $validated = $request->validate([
            'quantidade' => 'sometimes|numeric|min:0.01',
            'preco_min' => 'sometimes|numeric|min:0.01',
            'localizacao' => 'nullable|string|max:255',
            'descricao' => 'nullable|string|max:500',
            'status' => 'sometimes|in:disponivel,negociando,fechada,cancelada',
        ]);

        if (isset($validated['quantidade'])) {
            $validated['quantidade_disponivel'] = $validated['quantidade'];
        }

        $offer->update($validated);

        return response()->json($offer->load('user', 'product'));
    }

    public function destroy(Offer $offer)
    {
        $offer->delete();
        return response()->json(null, 204);
    }
}
