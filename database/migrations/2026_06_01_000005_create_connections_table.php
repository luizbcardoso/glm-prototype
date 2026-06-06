<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('connections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('demand_id')->constrained()->cascadeOnDelete();
            $table->foreignId('offer_id')->constrained()->cascadeOnDelete();
            $table->foreignId('demand_user_id')->constrained('users');
            $table->foreignId('offer_user_id')->constrained('users');
            $table->foreignId('product_id')->constrained();
            $table->decimal('quantidade_fechada', 12, 2);
            $table->decimal('preco_fechado', 12, 2);
            $table->string('status')->default('pendente');
            $table->foreignId('transportador_id')->nullable()->constrained('users');
            $table->decimal('frete_valor', 12, 2)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('connections');
    }
};
