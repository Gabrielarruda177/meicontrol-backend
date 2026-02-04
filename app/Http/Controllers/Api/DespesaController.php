<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Despesa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class DespesaController extends Controller
{
    /**
     * Lista todas as despesas
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $despesas = Despesa::orderBy('data', 'desc')->get();
        
        return response()->json([
            'success' => true,
            'data' => $despesas
        ], 200);
    }

    /**
     * Cria uma nova despesa
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // Validação dos dados
        $validator = Validator::make($request->all(), [
            'descricao' => 'required|string|max:255',
            'valor' => 'required|numeric|min:0.01',
            'data' => 'required|date'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Erro de validação',
                'errors' => $validator->errors()
            ], 422);
        }

        // Criação da despesa
        $despesa = Despesa::create($request->all());
        
        return response()->json([
            'success' => true,
            'message' => 'Despesa criada com sucesso',
            'data' => $despesa
        ], 201);
    }

    /**
     * Exibe uma despesa específica
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $despesa = Despesa::find($id);
        
        if (!$despesa) {
            return response()->json([
                'success' => false,
                'message' => 'Despesa não encontrada'
            ], 404);
        }
        
        return response()->json([
            'success' => true,
            'data' => $despesa
        ], 200);
    }

    /**
     * Atualiza uma despesa
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $despesa = Despesa::find($id);
        
        if (!$despesa) {
            return response()->json([
                'success' => false,
                'message' => 'Despesa não encontrada'
            ], 404);
        }

        // Validação dos dados
        $validator = Validator::make($request->all(), [
            'descricao' => 'required|string|max:255',
            'valor' => 'required|numeric|min:0.01',
            'data' => 'required|date'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Erro de validação',
                'errors' => $validator->errors()
            ], 422);
        }

        // Atualização da despesa
        $despesa->update($request->all());
        
        return response()->json([
            'success' => true,
            'message' => 'Despesa atualizada com sucesso',
            'data' => $despesa
        ], 200);
    }

    /**
     * Remove uma despesa
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $despesa = Despesa::find($id);
        
        if (!$despesa) {
            return response()->json([
                'success' => false,
                'message' => 'Despesa não encontrada'
            ], 404);
        }
        
        $despesa->delete();
        
        return response()->json([
            'success' => true,
            'message' => 'Despesa removida com sucesso'
        ], 200);
    }

    /**
     * Obtém o total de despesas por mês
     *
     * @param  int  $mes
     * @param  int  $ano
     * @return \Illuminate\Http\Response
     */
    public function totalPorMes($mes = null, $ano = null)
    {
        $mes = $mes ?? date('m');
        $ano = $ano ?? date('Y');
        
        $total = Despesa::whereMonth('data', $mes)
                        ->whereYear('data', $ano)
                        ->sum('valor');
        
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