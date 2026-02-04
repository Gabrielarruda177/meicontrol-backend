<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Venda;
use App\Models\Despesa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RelatorioController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('relatorios.index');
    }

    /**
     * Generate sales report.
     */
    public function vendas(Request $request)
    {
        $request->validate([
            'data_inicio' => 'required|date',
            'data_fim' => 'required|date|after_or_equal:data_inicio'
        ]);

        $vendas = Venda::with('cliente')
            ->whereBetween('data_venda', [$request->data_inicio, $request->data_fim])
            ->orderBy('data_venda', 'desc')
            ->get();
        
        $total = $vendas->sum('total');
        
        return view('relatorios.vendas', compact('vendas', 'total', 'request'));
    }

    /**
     * Generate expenses report.
     */
    public function despesas(Request $request)
    {
        $request->validate([
            'data_inicio' => 'required|date',
            'data_fim' => 'required|date|after_or_equal:data_inicio'
        ]);

        $despesas = Despesa::whereBetween('data', [$request->data_inicio, $request->data_fim])
            ->orderBy('data', 'desc')
            ->get();
        
        $total = $despesas->sum('valor');
        
        return view('relatorios.despesas', compact('despesas', 'total', 'request'));
    }

    /**
     * Generate profit report.
     */
    public function lucro(Request $request)
    {
        $request->validate([
            'data_inicio' => 'required|date',
            'data_fim' => 'required|date|after_or_equal:data_inicio'
        ]);

        $vendas = Venda::whereBetween('data_venda', [$request->data_inicio, $request->data_fim])
            ->orderBy('data_venda', 'desc')
            ->get();
        
        $despesas = Despesa::whereBetween('data', [$request->data_inicio, $request->data_fim])
            ->orderBy('data', 'desc')
            ->get();
        
        $totalVendas = $vendas->sum('total');
        $totalDespesas = $despesas->sum('valor');
        $lucro = $totalVendas - $totalDespesas;
        
        return view('relatorios.lucro', compact(
            'vendas', 
            'despesas', 
            'totalVendas', 
            'totalDespesas', 
            'lucro', 
            'request'
        ));
    }
}