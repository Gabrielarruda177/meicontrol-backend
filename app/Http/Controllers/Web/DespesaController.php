<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Despesa;
use Illuminate\Http\Request;

class DespesaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $despesas = Despesa::orderBy('data', 'desc')->paginate(10);
        return view('despesas.index', compact('despesas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('despesas.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'descricao' => 'required|string|max:255',
            'valor' => 'required|numeric|min:0.01',
            'data' => 'required|date'
        ]);

        Despesa::create($request->all());
        
        return redirect()->route('despesas.index')
            ->with('success', 'Despesa criada com sucesso.');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $despesa = Despesa::findOrFail($id);
        return view('despesas.show', compact('despesa'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $despesa = Despesa::findOrFail($id);
        return view('despesas.edit', compact('despesa'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $despesa = Despesa::findOrFail($id);
        
        $request->validate([
            'descricao' => 'required|string|max:255',
            'valor' => 'required|numeric|min:0.01',
            'data' => 'required|date'
        ]);

        $despesa->update($request->all());
        
        return redirect()->route('despesas.index')
            ->with('success', 'Despesa atualizada com sucesso.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $despesa = Despesa::findOrFail($id);
        $despesa->delete();
        
        return redirect()->route('despesas.index')
            ->with('success', 'Despesa removida com sucesso.');
    }
}