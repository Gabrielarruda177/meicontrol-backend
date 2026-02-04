<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    protected $fillable = [
        'nome',
        'email',
        'telefone',
        'endereco',
        'data_nascimento',
        'cpf'
    ];

    /**
     * Obtém as vendas do cliente
     */
    public function vendas()
    {
        return $this->hasMany(Venda::class);
    }
}