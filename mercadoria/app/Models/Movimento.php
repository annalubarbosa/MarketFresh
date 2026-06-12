<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Mercadoria;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Movimento extends Model
{
     protected $fillable = [
        'id_mercadoria', 'tipo', 'quantidade', 'data_movimentacao' 
    ];

    public function mercadoria(): BelongsTo
    {
        return $this->belongsTo(Mercadoria::class);
    }
}
