<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Venda extends Model
{
    protected $fillable = [
        'cliente_id',
        'total',
        'data_venda'
    ];

    /**
     * Obtém o cliente associado à venda.
     */
    public function cliente()
    {
        return $this->belongsTo(Cliente::class);
    }

    /**
     * Obtém os produtos desta venda (Relacionamento Muitos-para-Muitos).
     */
    public function produtos()
    {
        return $this->belongsToMany(Produto::class, 'venda_produto')
                    ->withPivot(['quantidade', 'preco_unitario', 'subtotal'])
                    ->withTimestamps();
    }
}