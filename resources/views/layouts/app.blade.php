<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'BizGrow')</title>
    <!-- Aqui você vai adicionar o CSS, como o Tailwind CSS ou Bootstrap -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100 text-gray-800">
    <div class="flex h-screen">
        <!-- Sidebar -->
        <aside class="w-64 bg-gray-800 text-white">
            <div class="p-4">
                <h1 class="text-2xl font-bold text-green-400">
                    <i class="fas fa-chart-line"></i> BizGrow
                </h1>
            </div>
            <nav class="mt-4">
                <a href="{{ route('dashboard') }}" class="block py-2 px-4 hover:bg-gray-700 {{ request()->routeIs('dashboard') ? 'bg-gray-700' : '' }}">
                    <i class="fas fa-home"></i> Dashboard
                </a>
                <a href="{{ route('clientes.index') }}" class="block py-2 px-4 hover:bg-gray-700 {{ request()->routeIs('clientes.*') ? 'bg-gray-700' : '' }}">
                    <i class="fas fa-users"></i> Clientes
                </a>
                <a href="{{ route('produtos.index') }}" class="block py-2 px-4 hover:bg-gray-700 {{ request()->routeIs('produtos.*') ? 'bg-gray-700' : '' }}">
                    <i class="fas fa-box"></i> Produtos
                </a>
                <a href="{{ route('vendas.index') }}" class="block py-2 px-4 hover:bg-gray-700 {{ request()->routeIs('vendas.*') ? 'bg-gray-700' : '' }}">
                    <i class="fas fa-shopping-cart"></i> Vendas
                </a>
                <a href="{{ route('despesas.index') }}" class="block py-2 px-4 hover:bg-gray-700 {{ request()->routeIs('despesas.*') ? 'bg-gray-700' : '' }}">
                    <i class="fas fa-file-invoice-dollar"></i> Despesas
                </a>
                <a href="{{ route('relatorios.index') }}" class="block py-2 px-4 hover:bg-gray-700 {{ request()->routeIs('relatorios.*') ? 'bg-gray-700' : '' }}">
                    <i class="fas fa-chart-bar"></i> Relatórios
                </a>
                <a href="{{ route('configuracoes.index') }}" class="block py-2 px-4 hover:bg-gray-700 {{ request()->routeIs('configuracoes.*') ? 'bg-gray-700' : '' }}">
                    <i class="fas fa-cog"></i> Configurações
                </a>
            </nav>
            <div class="absolute bottom-0 w-64 p-4 border-t border-gray-700">
                <div class="flex items-center">
                    <div class="w-10 h-10 bg-blue-500 rounded-full flex items-center justify-center">
                        <i class="fas fa-user"></i>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm font-semibold">{{ Auth::user()->name }}</p>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="text-xs text-gray-400 hover:text-white">Sair</button>
                        </form>
                    </div>
                </div>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 flex flex-col overflow-hidden">
            <!-- Header -->
            <header class="bg-white shadow-sm border-b border-gray-200 px-6 py-4">
                <h1 class="text-xl font-semibold text-gray-700">@yield('header', 'Dashboard')</h1>
            </header>

            <!-- Page Content -->
            <div class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-100 p-6">
                @if(session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                        <span class="block sm:inline">{{ session('success') }}</span>
                    </div>
                @endif

                @if(session('error'))
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                        <span class="block sm:inline">{{ session('error') }}</span>
                    </div>
                @endif

                @yield('content')
            </div>
        </main>
    </div>
</body>
</html>