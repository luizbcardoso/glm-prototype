<?php

use App\Models\Demand;
use App\Models\Offer;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    $engine = app(\App\Services\RecommendationEngine::class);
    return Inertia::render('Welcome', [
        'insights' => $engine->marketInsights(),
    ]);
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', function () {
        return Inertia::render('Dashboard');
    })->name('dashboard');

    Route::get('/demands', function () {
        return Inertia::render('Demands/Index');
    })->name('demands.index');

    Route::get('/demands/create', function () {
        return Inertia::render('Demands/Create');
    })->name('demands.create');

    Route::get('/demands/{demand}', function (Demand $demand) {
        return Inertia::render('Demands/Show', [
            'demand' => $demand->load('user', 'product', 'connections.offer.user'),
        ]);
    })->name('demands.show');

    Route::get('/offers', function () {
        return Inertia::render('Offers/Index');
    })->name('offers.index');

    Route::get('/offers/create', function () {
        return Inertia::render('Offers/Create');
    })->name('offers.create');

    Route::get('/offers/{offer}', function (Offer $offer) {
        return Inertia::render('Offers/Show', [
            'offer' => $offer->load('user', 'product', 'connections.demand.user'),
        ]);
    })->name('offers.show');

    Route::get('/producer/connections', function () {
        return Inertia::render('Producer/SimpleList');
    })->name('producer.connections');
});

require __DIR__ . '/auth.php';
