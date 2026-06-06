<?php

namespace App\Http\Controllers;

use App\Models\Connection;
use App\Models\Message;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    public function index(Request $request)
    {
        $request->validate(['connection_id' => 'required|exists:connections,id']);

        $connection = Connection::findOrFail($request->connection_id);
        $user = $request->user();

        abort_unless(
            in_array($user->id, [$connection->demand_user_id, $connection->offer_user_id, $connection->transportador_id]),
            403
        );

        return response()->json(
            Message::with('user')
                ->where('connection_id', $request->connection_id)
                ->orderBy('created_at')
                ->get()
        );
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'connection_id' => 'required|exists:connections,id',
            'texto' => 'required|string|max:1000',
        ]);

        $connection = Connection::findOrFail($validated['connection_id']);
        $user = $request->user();

        abort_unless(
            in_array($user->id, [$connection->demand_user_id, $connection->offer_user_id, $connection->transportador_id]),
            403
        );

        $message = Message::create([
            'connection_id' => $validated['connection_id'],
            'user_id' => $user->id,
            'texto' => $validated['texto'],
        ]);

        return response()->json($message->load('user'), 201);
    }
}
