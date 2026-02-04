<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produto extends Model
{
    protected $fillable = [
        'nome',
        'tipo',
        'categoria',
        'descricao',
        'preco',
        'estoque'
    ];

    /**
     * Obtém as vendas que incluem este produto (Relacionamento Muitos-para-Muitos).
     */
    public function vendas()
    {
        return $this->belongsToMany(Venda::class, 'venda_produto')
                    ->withPivot(['quantidade', 'preco_unitario', 'subtotal'])
                    ->withTimestamps();
    }
}