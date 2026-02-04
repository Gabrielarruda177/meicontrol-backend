<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cliente;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ClienteController extends Controller
{
    /**
     * Lista todos os clientes
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $clientes = Cliente::orderBy('nome', 'asc')->get();
        
        return response()->json([
            'success' => true,
            'data' => $clientes
        ], 200);
    }

    /**
     * Cria um novo cliente
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // Validação dos dados
        $validator = Validator::make($request->all(), [
            'nome' => 'required|string|max:255',
            'email' => 'required|email|unique:clientes,email',
            'telefone' => 'nullable|string|max:20',
            'endereco' => 'nullable|string|max:255',
            'data_nascimento' => 'nullable|date',
            'cpf' => 'nullable|string|max:14|unique:clientes,cpf'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Erro de validação',
                'errors' => $validator->errors()
            ], 422);
        }

        // Criação do cliente
        $cliente = Cliente::create($request->all());
        
        return response()->json([
            'success' => true,
            'message' => 'Cliente criado com sucesso',
            'data' => $cliente
        ], 201);
    }

    /**
     * Exibe um cliente específico
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $cliente = Cliente::find($id);
        
        if (!$cliente) {
            return response()->json([
                'success' => false,
                'message' => 'Cliente não encontrado'
            ], 404);
        }
        
        return response()->json([
            'success' => true,
            'data' => $cliente
        ], 200);
    }

    /**
     * Atualiza um cliente
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $cliente = Cliente::find($id);
        
        if (!$cliente) {
            return response()->json([
                'success' => false,
                'message' => 'Cliente não encontrado'
            ], 404);
        }

        // Validação dos dados
        $validator = Validator::make($request->all(), [
            'nome' => 'required|string|max:255',
            'email' => 'required|email|unique:clientes,email,'.$id,
            'telefone' => 'nullable|string|max:20',
            'endereco' => 'nullable|string|max:255',
            'data_nascimento' => 'nullable|date',
            'cpf' => 'nullable|string|max:14|unique:clientes,cpf,'.$id
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Erro de validação',
                'errors' => $validator->errors()
            ], 422);
        }

        // Atualização do cliente
        $cliente->update($request->all());
        
        return response()->json([
            'success' => true,
            'message' => 'Cliente atualizado com sucesso',
            'data' => $cliente
        ], 200);
    }

    /**
     * Remove um cliente
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $cliente = Cliente::find($id);
        
        if (!$cliente) {
            return response()->json([
                'success' => false,
                'message' => 'Cliente não encontrado'
            ], 404);
        }
        
        // Verificar se o cliente tem vendas associadas
        if ($cliente->vendas()->count() > 0) {
            return response()->json([
                'success' => false,
                'message' => 'Não é possível excluir este cliente, pois existem vendas associadas'
            ], 400);
        }
        
        $cliente->delete();
        
        return response()->json([
            'success' => true,
            'message' => 'Cliente removido com sucesso'
        ], 200);
    }
}