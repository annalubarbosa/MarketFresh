<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mercadoria extends Model
{
    protected $fillable = [
        'id_mercadoria', 'nome', 'fornecedor', 'preco', 'quantidade', 'marca', 'medida', 'codigo_barra', 'estoque_minimo'
    ];

    public function movimentos()
    {
        return $this->hasMany(Movimento::class);
    }
}
