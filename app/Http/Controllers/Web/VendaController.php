<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Venda;
use App\Models\Cliente;
use App\Models\Produto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VendaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $vendas = Venda::with('cliente')->orderBy('data_venda', 'desc')->paginate(10);
        return view('vendas.index', compact('vendas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $clientes = Cliente::orderBy('nome', 'asc')->get();
        $produtos = Produto::orderBy('nome', 'asc')->get();
        return view('vendas.create', compact('clientes', 'produtos'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'cliente_id' => 'required|exists:clientes,id',
            'produtos' => 'required|array',
            'produtos.*.id' => 'required|exists:produtos,id',
            'produtos.*.quantidade' => 'required|integer|min:1',
            'data_venda' => 'nullable|date'
        ]);

        // Inicia transação
        DB::beginTransaction();
        
        try {
            // Criação da venda
            $venda = new Venda();
            $venda->cliente_id = $request->cliente_id;
            $venda->data_venda = $request->data_venda ?? now();
            $venda->save();
            
            $total = 0;
            
            // Adiciona produtos à venda e atualiza o estoque
            foreach ($request->produtos as $produtoData) {
                $produto = Produto::find($produtoData['id']);
                
                // Verifica se há estoque suficiente
                if ($produto->estoque < $produtoData['quantidade']) {
                    DB::rollBack();
                    return redirect()->back()
                        ->with('error', 'Estoque insuficiente para o produto: ' . $produto->nome)
                        ->withInput();
                }
                
                // Calcula o subtotal
                $subtotal = $produto->preco * $produtoData['quantidade'];
                $total += $subtotal;
                
                // Adiciona o produto à venda (tabela pivot)
                $venda->produtos()->attach($produto->id, [
                    'quantidade' => $produtoData['quantidade'],
                    'preco_unitario' => $produto->preco,
                    'subtotal' => $subtotal
                ]);
                
                // Atualiza o estoque
                $produto->estoque -= $produtoData['quantidade'];
                $produto->save();
            }
            
            // Atualiza o total da venda
            $venda->total = $total;
            $venda->save();
            
            // Confirma a transação
            DB::commit();
            
            return redirect()->route('vendas.index')
                ->with('success', 'Venda criada com sucesso.');
            
        } catch (\Exception $e) {
            // Desfaz a transação em caso de erro
            DB::rollBack();
            
            return redirect()->back()
                ->with('error', 'Erro ao criar venda: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $venda = Venda::with('cliente', 'produtos')->findOrFail($id);
        return view('vendas.show', compact('venda'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $venda = Venda::with('produtos')->findOrFail($id);
        
        // Inicia transação
        DB::beginTransaction();
        
        try {
            // Devolve os produtos ao estoque
            foreach ($venda->produtos as $produto) {
                $produtoModel = Produto::find($produto->id);
                $produtoModel->estoque += $produto->pivot->quantidade;
                $produtoModel->save();
            }
            
            // Remove a venda
            $venda->delete();
            
            // Confirma a transação
            DB::commit();
            
            return redirect()->route('vendas.index')
                ->with('success', 'Venda removida com sucesso.');
            
        } catch (\Exception $e) {
            // Desfaz a transação em caso de erro
            DB::rollBack();
            
            return redirect()->route('vendas.index')
                ->with('error', 'Erro ao remover venda: ' . $e->getMessage());
        }
    }
}