<?php

namespace App\Http\Controllers;

use App\Models\Demand;
use Illuminate\Http\Request;

class DemandController extends Controller
{
    public function index(Request $request)
    {
        $query = Demand::with('user', 'product')
            ->when($request->product_id, fn($q, $v) => $q->where('product_id', $v))
            ->when($request->status, fn($q, $v) => $q->where('status', $v))
            ->when($request->user_id, fn($q, $v) => $q->where('user_id', $v))
            ->orderBy('created_at', 'desc');

        return response()->json($query->paginate(20));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantidade' => 'required|numeric|min:0.01',
            'preco_max' => 'required|numeric|min:0.01',
            'data_fim' => 'nullable|date|after:today',
            'descricao' => 'nullable|string|max:500',
        ]);

        $validated['user_id'] = $request->user()->id;
        $validated['quantidade_remanescente'] = $validated['quantidade'];

        $demand = Demand::create($validated);

        return response()->json($demand->load('user', 'product'), 201);
    }

    public function show(Demand $demand)
    {
        return response()->json(
            $demand->load('user', 'product', 'connections.offer', 'connections.offer.user')
        );
    }

    public function update(Request $request, Demand $demand)
    {
        $validated = $request->validate([
            'quantidade' => 'sometimes|numeric|min:0.01',
            'preco_max' => 'sometimes|numeric|min:0.01',
            'data_fim' => 'nullable|date|after:today',
            'descricao' => 'nullable|string|max:500',
            'status' => 'sometimes|in:aberta,negociando,fechada,cancelada',
        ]);

        if (isset($validated['quantidade'])) {
            $validated['quantidade_remanescente'] = $validated['quantidade'];
        }

        $demand->update($validated);

        return response()->json($demand->load('user', 'product'));
    }

    public function destroy(Demand $demand)
    {
        $demand->delete();
        return response()->json(null, 204);
    }
}
