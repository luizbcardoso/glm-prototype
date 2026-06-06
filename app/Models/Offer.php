<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Offer extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id', 'product_id', 'quantidade', 'preco_min',
        'quantidade_disponivel', 'localizacao', 'status', 'descricao',
    ];

    protected function casts(): array
    {
        return [
            'quantidade' => 'decimal:2',
            'preco_min' => 'decimal:2',
            'quantidade_disponivel' => 'decimal:2',
        ];
    }

    public function user(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function product(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function connections(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Connection::class);
    }
}
