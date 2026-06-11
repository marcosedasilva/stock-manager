<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Estoque</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Estilos e Scripts via Vite (Tailwind) -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-gray-50 text-gray-900 selection:bg-indigo-500 selection:text-white">
    <div class="min-h-screen flex flex-col">
        
        <!-- Menu de Navegação Mobile-First -->
        <nav class="bg-white border-b border-gray-200 shadow-sm sticky top-0 z-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                
                <!-- Topo: Identificação e Botão Sair -->
                <div class="flex justify-between items-center h-14 border-b border-gray-100 sm:border-none">
                    <div class="font-bold text-indigo-600 text-base flex items-center">
                        📦 <span class="ml-1.5 tracking-tight">Estoque</span>
                    </div>
                    
                    <div class="flex items-center space-x-3">
                        <span class="text-xs text-gray-500 hidden sm:inline">
                            Olá, <strong>{{ auth()->user()->name }}</strong>
                        </span>
                        <form method="POST" action="{{ route('logout') }}" class="m-0 inline">
                            @csrf
                            <button type="submit" class="text-xs font-bold text-red-600 hover:text-red-800 px-2 py-1.5 rounded-md hover:bg-red-50 transition duration-150">
                                Sair
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Abas de Navegação (Deslizável horizontalmente no mobile, fixo no desktop) -->
                <div class="flex overflow-x-auto whitespace-nowrap -mx-4 px-4 sm:mx-0 sm:px-0 scrollbar-none">
                    <div class="flex space-x-6 h-12">
                        <a href="{{ route('stock.index') }}" class="inline-flex items-center px-1 border-b-2 text-sm font-medium transition duration-150 {{ request()->routeIs('stock.index') || request()->routeIs('dashboard') ? 'border-indigo-500 text-indigo-600 font-semibold' : 'border-transparent text-gray-500 hover:text-gray-700' }}">
                            Painel Geral
                        </a>
                        <a href="{{ route('stock.in.create') }}" class="inline-flex items-center px-1 border-b-2 text-sm font-medium transition duration-150 {{ request()->routeIs('stock.in.create') ? 'border-indigo-500 text-indigo-600 font-semibold' : 'border-transparent text-gray-500 hover:text-gray-700' }}">
                            Entrada
                        </a>
                        <a href="{{ route('stock.out.create') }}" class="inline-flex items-center px-1 border-b-2 text-sm font-medium transition duration-150 {{ request()->routeIs('stock.out.create') ? 'border-indigo-500 text-indigo-600 font-semibold' : 'border-transparent text-gray-500 hover:text-gray-700' }}">
                            Saída
                        </a>
                        <a href="{{ route('stock.history') }}" class="inline-flex items-center px-1 border-b-2 text-sm font-medium transition duration-150 {{ request()->routeIs('stock.history') ? 'border-indigo-500 text-indigo-600 font-semibold' : 'border-transparent text-gray-500 hover:text-gray-700' }}">
                            Histórico
                        </a>
                    </div>
                </div>

            </div>
        </nav>

        <!-- Cabeçalho Dinâmico -->
        @if (isset($header))
            <header class="bg-white shadow-sm">
                <div class="max-w-7xl mx-auto py-4 px-4 sm:px-6 lg:px-8">
                    {{ $header }}
                </div>
            </header>
        @endif

        <!-- Conteúdo Principal -->
        <main class="flex-grow">
            {{ $slot }}
        </main>

        <!-- Rodapé -->
        <footer class="bg-white border-t border-gray-200 py-4 text-center text-[10px] sm:text-xs text-gray-400">
            &copy; {{ date('Y') }} - Controle de Estoque.
        </footer>
    </div>
</body>
</html>