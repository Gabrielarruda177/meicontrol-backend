<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Cliente;
use App\Models\Produto;
use App\Models\Venda;
use App\Models\Despesa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Display the dashboard.
     */
    public function index()
    {
        // Obter dados para o dashboard
        $totalVendas = Venda::sum('total');
        $totalDespesas = Despesa::sum('valor');
        $lucro = $totalVendas - $totalDespesas;
        $totalClientes = Cliente::count();
        
        // Obter vendas e despesas dos últimos 6 meses para o gráfico
        $vendasPorMes = Venda::select(
                DB::raw('MONTH(data_venda) as mes'),
                DB::raw('YEAR(data_venda) as ano'),
                DB::raw('SUM(total) as total')
            )
            ->groupBy('ano', 'mes')
            ->orderBy('ano', 'desc')
            ->orderBy('mes', 'desc')
            ->limit(6)
            ->get()
            ->reverse();
            
        $despesasPorMes = Despesa::select(
                DB::raw('MONTH(data) as mes'),
                DB::raw('YEAR(data) as ano'),
                DB::raw('SUM(valor) as total')
            )
            ->groupBy('ano', 'mes')
            ->orderBy('ano', 'desc')
            ->orderBy('mes', 'desc')
            ->limit(6)
            ->get()
            ->reverse();
        
        // Obter atividades recentes
        $vendasRecentes = Venda::with('cliente')
            ->orderBy('created_at', 'desc')
            ->limit(3)
            ->get();
            
        $clientesRecentes = Cliente::orderBy('created_at', 'desc')
            ->limit(3)
            ->get();
        
        return view('dashboard.dashboard', compact(
            'totalVendas', 
            'totalDespesas', 
            'lucro', 
            'totalClientes',
            'vendasPorMes',
            'despesasPorMes',
            'vendasRecentes',
            'clientesRecentes'
        ));
    }
}