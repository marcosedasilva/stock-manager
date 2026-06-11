<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Estoque') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Estilos e Scripts via Vite (Tailwind) -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans text-gray-900 antialiased selection:bg-indigo-500 selection:text-white">
    <!-- Fundo moderno com degradê sutil -->
    <div class="min-h-screen flex flex-col justify-center items-center p-4 bg-gradient-to-tr from-slate-100 to-indigo-50/50">
        
        <!-- Logotipo / Ícone -->
        <div class="mb-6 text-center">
            <span class="text-4xl">📦</span>
            <h1 class="text-xl font-bold text-indigo-600 mt-2 tracking-tight">Sistema de Estoque</h1>
            <p class="text-xs text-gray-400">Controle interno de insumos</p>
        </div>

        <!-- Card de conteúdo principal (Full-width no mobile, largura fixada no desktop) -->
        <div class="w-full sm:max-w-md bg-white p-6 sm:p-8 rounded-2xl border border-gray-150 shadow-xl shadow-indigo-100/40">
            {{ $slot }}
        </div>

    </div>
</body>
</html>