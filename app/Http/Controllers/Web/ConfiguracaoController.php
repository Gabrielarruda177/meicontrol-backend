<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ConfiguracaoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Aqui você pode carregar as configurações do sistema
        // Por exemplo, de um arquivo de configuração ou do banco de dados
        
        $configuracoes = [
            'nome_empresa' => config('app.name', 'BizGrow'),
            'email_contato' => config('mail.from.address', 'contato@bizgrow.com'),
            'telefone_contato' => '(00) 0000-0000',
            'endereco' => 'Rua Exemplo, 123 - Bairro, Cidade - UF',
            'cnpj' => '00.000.000/0000-00',
            'tema' => 'dark', // dark ou light
            'idioma' => 'pt-br'
        ];
        
        return view('configuracoes.index', compact('configuracoes'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        $request->validate([
            'nome_empresa' => 'required|string|max:255',
            'email_contato' => 'required|email',
            'telefone_contato' => 'required|string|max:20',
            'endereco' => 'required|string|max:255',
            'cnpj' => 'required|string|max:18',
            'tema' => 'required|in:dark,light',
            'idioma' => 'required|string|max:5'
        ]);
        
        // Aqui você deve salvar as configurações no local apropriado
        // Pode ser em um arquivo de configuração ou no banco de dados
        
        return redirect()->route('configuracoes.index')
            ->with('success', 'Configurações atualizadas com sucesso.');
    }
}