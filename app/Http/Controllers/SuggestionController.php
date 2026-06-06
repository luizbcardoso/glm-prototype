<?php

namespace App\Http\Controllers;

use App\Services\RecommendationEngine;
use Illuminate\Http\Request;

class SuggestionController extends Controller
{
    public function __construct(
        private RecommendationEngine $engine
    ) {}

    public function index(Request $request)
    {
        $user = $request->user();
        return response()->json($this->engine->personalizedFeed($user));
    }

    public function insights()
    {
        $engine = app(RecommendationEngine::class);
        return response()->json($engine->marketInsights());
    }
}
