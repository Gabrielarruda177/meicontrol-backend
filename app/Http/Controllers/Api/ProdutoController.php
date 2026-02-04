<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Produto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ProdutoController extends Controller
{
    /**
     * Lista todos os produtos
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $produtos = Produto::orderBy('nome', 'asc')->get();
        
        return response()->json([
            'success' => true,
            'data' => $produtos
        ], 200);
    }

    /**
     * Cria um novo produto
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // Validação dos dados
        $validator = Validator::make($request->all(), [
            'nome' => 'required|string|max:255',
            'tipo' => 'required|string|in:produto,servico',
            'categoria' => 'nullable|string|max:100',
            'descricao' => 'nullable|string',
            'preco' => 'required|numeric|min:0.01',
            'estoque' => 'required|integer|min:0'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Erro de validação',
                'errors' => $validator->errors()
            ], 422);
        }

        // Criação do produto
        $produto = Produto::create($request->all());
        
        return response()->json([
            'success' => true,
            'message' => 'Produto criado com sucesso',
            'data' => $produto
        ], 201);
    }

    /**
     * Exibe um produto específico
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $produto = Produto::find($id);
        
        if (!$produto) {
            return response()->json([
                'success' => false,
                'message' => 'Produto não encontrado'
            ], 404);
        }
        
        return response()->json([
            'success' => true,
            'data' => $produto
        ], 200);
    }

    /**
     * Atualiza um produto
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $produto = Produto::find($id);
        
        if (!$produto) {
            return response()->json([
                'success' => false,
                'message' => 'Produto não encontrado'
            ], 404);
        }

        // Validação dos dados
        $validator = Validator::make($request->all(), [
            'nome' => 'required|string|max:255',
            'tipo' => 'required|string|in:produto,servico',
            'categoria' => 'nullable|string|max:100',
            'descricao' => 'nullable|string',
            'preco' => 'required|numeric|min:0.01',
            'estoque' => 'required|integer|min:0'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Erro de validação',
                'errors' => $validator->errors()
            ], 422);
        }

        // Atualização do produto
        $produto->update($request->all());
        
        return response()->json([
            'success' => true,
            'message' => 'Produto atualizado com sucesso',
            'data' => $produto
        ], 200);
    }

    /**
     * Remove um produto
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $produto = Produto::find($id);
        
        if (!$produto) {
            return response()->json([
                'success' => false,
                'message' => 'Produto não encontrado'
            ], 404);
        }
        
        // Verificar se o produto está em alguma venda
        if ($produto->vendas()->count() > 0) {
            return response()->json([
                'success' => false,
                'message' => 'Não é possível excluir este produto, pois existem vendas associadas'
            ], 400);
        }
        
        $produto->delete();
        
        return response()->json([
            'success' => true,
            'message' => 'Produto removido com sucesso'
        ], 200);
    }

    /**
     * Atualiza o estoque de um produto
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function atualizarEstoque(Request $request, $id)
    {
        $produto = Produto::find($id);
        
        if (!$produto) {
            return response()->json([
                'success' => false,
                'message' => 'Produto não encontrado'
            ], 404);
        }

        // Validação dos dados
        $validator = Validator::make($request->all(), [
            'estoque' => 'required|integer|min:0',
            'operacao' => 'required|string|in:adicionar,substituir'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Erro de validação',
                'errors' => $validator->errors()
            ], 422);
        }

        // Atualização do estoque
        if ($request->operacao === 'adicionar') {
            $produto->estoque += $request->estoque;
        } else {
            $produto->estoque = $request->estoque;
        }
        
        $produto->save();
        
        return response()->json([
            'success' => true,
            'message' => 'Estoque atualizado com sucesso',
            'data' => $produto
        ], 200);
    }

    /**
     * Lista produtos com estoque baixo
     *
     * @param  int  $limite
     * @return \Illuminate\Http\Response
     */
    public function estoqueBaixo($limite = 5)
    {
        $produtos = Produto::where('estoque', '<=', $limite)
                           ->orderBy('estoque', 'asc')
                           ->get();
        
        return response()->json([
            'success' => true,
            'data' => $produtos,
            'message' => 'Produtos com estoque baixo (limite: ' . $limite . ')'
        ], 200);
    }
}