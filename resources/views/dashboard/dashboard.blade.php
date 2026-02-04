@extends('layouts.app')

@section('title', 'Dashboard - BizGrow')
@section('header', 'Visão Geral')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <!-- Card de Vendas -->
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-green-100 text-green-500">
                <i class="fas fa-dollar-sign text-xl"></i>
            </div>
            <div class="ml-4">
                <p class="text-sm text-gray-500">Total de Vendas</p>
                <p class="text-2xl font-semibold">R$ {{ number_format($totalVendas, 2, ',', '.') }}</p>
            </div>
        </div>
    </div>

    <!-- Card de Despesas -->
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-red-100 text-red-500">
                <i class="fas fa-money-bill-wave text-xl"></i>
            </div>
            <div class="ml-4">
                <p class="text-sm text-gray-500">Total de Despesas</p>
                <p class="text-2xl font-semibold">R$ {{ number_format($totalDespesas, 2, ',', '.') }}</p>
            </div>
        </div>
    </div>

    <!-- Card de Lucro -->
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-blue-100 text-blue-500">
                <i class="fas fa-chart-pie text-xl"></i>
            </div>
            <div class="ml-4">
                <p class="text-sm text-gray-500">Lucro Líquido</p>
                <p class="text-2xl font-semibold">R$ {{ number_format($lucro, 2, ',', '.') }}</p>
            </div>
        </div>
    </div>

    <!-- Card de Clientes -->
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-yellow-100 text-yellow-500">
                <i class="fas fa-users text-xl"></i>
            </div>
            <div class="ml-4">
                <p class="text-sm text-gray-500">Clientes Ativos</p>
                <p class="text-2xl font-semibold">{{ $totalClientes }}</p>
            </div>
        </div>
    </div>
</div>

<!-- Seção de Atividades Recentes e Gráficos -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Gráfico de Vendas vs Despesas -->
    <div class="lg:col-span-2 bg-white rounded-lg shadow p-6">
        <h2 class="text-lg font-semibold mb-4">Vendas vs. Despesas (Últimos 6 meses)</h2>
        <div class="h-64 flex items-center justify-center text-gray-400">
            <p>Gráfico será implementado aqui (com Chart.js ou similar)</p>
        </div>
    </div>

    <!-- Atividades Recentes -->
    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-lg font-semibold mb-4">Atividades Recentes</h2>
        <div class="space-y-4">
            @foreach($vendasRecentes as $venda)
                <div class="flex items-start">
                    <div class="p-2 rounded-full bg-green-100 text-green-500 mr-3">
                        <i class="fas fa-shopping-cart text-sm"></i>
                    </div>
                    <div>
                        <p class="text-sm font-medium">Nova Venda</p>
                        <p class="text-xs text-gray-500">{{ $venda->cliente->nome }} - R$ {{ number_format($venda->total, 2, ',', '.') }}</p>
                        <p class="text-xs text-gray-400">{{ $venda->created_at->diffForHumans() }}</p>
                    </div>
                </div>
            @endforeach

            @foreach($clientesRecentes as $cliente)
                <div class="flex items-start">
                    <div class="p-2 rounded-full bg-blue-100 text-blue-500 mr-3">
                        <i class="fas fa-user-plus text-sm"></i>
                    </div>
                    <div>
                        <p class="text-sm font-medium">Novo Cliente</p>
                        <p class="text-xs text-gray-500">{{ $cliente->nome }}</p>
                        <p class="text-xs text-gray-400">{{ $cliente->created_at->diffForHumans() }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection