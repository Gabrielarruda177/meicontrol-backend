<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Venda;
use App\Models\Produto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class VendaController extends Controller
{
    /**
     * Lista todas as vendas
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $vendas = Venda::with('cliente')->orderBy('data_venda', 'desc')->get();
        
        return response()->json([
            'success' => true,
            'data' => $vendas
        ], 200);
    }

    /**
     * Cria uma nova venda
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // Validação dos dados
        $validator = Validator::make($request->all(), [
            'cliente_id' => 'required|exists:clientes,id',
            'produtos' => 'required|array',
            'produtos.*.id' => 'required|exists:produtos,id',
            'produtos.*.quantidade' => 'required|integer|min:1',
            'data_venda' => 'nullable|date'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Erro de validação',
                'errors' => $validator->errors()
            ], 422);
        }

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
                    return response()->json([
                        'success' => false,
                        'message' => 'Estoque insuficiente para o produto: ' . $produto->nome
                    ], 400);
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
            
            // Carrega os relacionamentos para retornar
            $venda->load('cliente', 'produtos');
            
            return response()->json([
                'success' => true,
                'message' => 'Venda criada com sucesso',
                'data' => $venda
            ], 201);
            
        } catch (\Exception $e) {
            // Desfaz a transação em caso de erro
            DB::rollBack();
            
            return response()->json([
                'success' => false,
                'message' => 'Erro ao criar venda: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Exibe uma venda específica
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $venda = Venda::with('cliente', 'produtos')->find($id);
        
        if (!$venda) {
            return response()->json([
                'success' => false,
                'message' => 'Venda não encontrada'
            ], 404);
        }
        
        return response()->json([
            'success' => true,
            'data' => $venda
        ], 200);
    }

    /**
     * Remove uma venda
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $venda = Venda::with('produtos')->find($id);
        
        if (!$venda) {
            return response()->json([
                'success' => false,
                'message' => 'Venda não encontrada'
            ], 404);
        }
        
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
            
            return response()->json([
                'success' => true,
                'message' => 'Venda removida com sucesso'
            ], 200);
            
        } catch (\Exception $e) {
            // Desfaz a transação em caso de erro
            DB::rollBack();
            
            return response()->json([
                'success' => false,
                'message' => 'Erro ao remover venda: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Obtém o total de vendas por mês
     *
     * @param  int  $mes
     * @param  int  $ano
     * @return \Illuminate\Http\Response
     */
    public function totalPorMes($mes = null, $ano = null)
    {
        $mes = $mes ?? date('m');
        $ano = $ano ?? date('Y');
        
        $total = Venda::whereMonth('data_venda', $mes)
                      ->whereYear('data_venda', $ano)
                      ->sum('total');
        
        return response()->json([
            'success' => true,
            'data' => [
                'mes' => $mes,
                'ano' => $ano,
                'total' => $total
            ]
        ], 200);
    }
}