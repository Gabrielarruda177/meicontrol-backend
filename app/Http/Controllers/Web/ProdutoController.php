<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Produto;
use Illuminate\Http\Request;

class ProdutoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $produtos = Produto::orderBy('nome', 'asc')->paginate(10);
        return view('produtos.index', compact('produtos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('produtos.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nome' => 'required|string|max:255',
            'tipo' => 'required|string|in:produto,servico',
            'categoria' => 'nullable|string|max:100',
            'descricao' => 'nullable|string',
            'preco' => 'required|numeric|min:0.01',
            'estoque' => 'required|integer|min:0'
        ]);

        Produto::create($request->all());
        
        return redirect()->route('produtos.index')
            ->with('success', 'Produto criado com sucesso.');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $produto = Produto::with('vendas')->findOrFail($id);
        return view('produtos.show', compact('produto'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $produto = Produto::findOrFail($id);
        return view('produtos.edit', compact('produto'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $produto = Produto::findOrFail($id);
        
        $request->validate([
            'nome' => 'required|string|max:255',
            'tipo' => 'required|string|in:produto,servico',
            'categoria' => 'nullable|string|max:100',
            'descricao' => 'nullable|string',
            'preco' => 'required|numeric|min:0.01',
            'estoque' => 'required|integer|min:0'
        ]);

        $produto->update($request->all());
        
        return redirect()->route('produtos.index')
            ->with('success', 'Produto atualizado com sucesso.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $produto = Produto::findOrFail($id);
        
        // Verificar se o produto está em alguma venda
        if ($produto->vendas()->count() > 0) {
            return redirect()->route('produtos.index')
                ->with('error', 'Não é possível excluir este produto, pois existem vendas associadas.');
        }
        
        $produto->delete();
        
        return redirect()->route('produtos.index')
            ->with('success', 'Produto removido com sucesso.');
    }
}