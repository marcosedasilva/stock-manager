<x-guest-layout>
    <h2 class="text-lg font-bold text-gray-800 mb-6 text-center">Criar nova conta</h2>

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        <!-- Nome -->
        <div class="space-y-1">
            <label for="name" class="block font-medium text-xs text-gray-500 uppercase tracking-wider">Nome Completo</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name" 
                class="w-full h-11 px-3 text-sm border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-lg shadow-sm"
                placeholder="Seu nome" />
            @error('name')
                <p class="text-xs text-red-600 mt-1 font-semibold">{{ $message }}</p>
            @enderror
        </div>

        <!-- Email -->
        <div class="space-y-1">
            <label for="email" class="block font-medium text-xs text-gray-500 uppercase tracking-wider">E-mail de Trabalho</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username" 
                class="w-full h-11 px-3 text-sm border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-lg shadow-sm"
                placeholder="seu@email.com" />
            @error('email')
                <p class="text-xs text-red-600 mt-1 font-semibold">{{ $message }}</p>
            @enderror
        </div>

        <!-- Senha -->
        <div class="space-y-1">
            <label for="password" class="block font-medium text-xs text-gray-500 uppercase tracking-wider">Senha</label>
            <input id="password" type="password" name="password" required autocomplete="new-password" 
                class="w-full h-11 px-3 text-sm border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-lg shadow-sm"
                placeholder="Mínimo 8 caracteres" />
            @error('password')
                <p class="text-xs text-red-600 mt-1 font-semibold">{{ $message }}</p>
            @enderror
        </div>

        <!-- Confirmação de Senha -->
        <div class="space-y-1">
            <label for="password_confirmation" class="block font-medium text-xs text-gray-500 uppercase tracking-wider">Confirmar Senha</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" 
                class="w-full h-11 px-3 text-sm border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-lg shadow-sm"
                placeholder="Digite a senha novamente" />
            @error('password_confirmation')
                <p class="text-xs text-red-600 mt-1 font-semibold">{{ $message }}</p>
            @enderror
        </div>

        <!-- Botão Registrar -->
        <div class="pt-2">
            <button type="submit" class="w-full h-11 inline-flex justify-center items-center px-4 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold uppercase tracking-widest rounded-lg shadow transition">
                Criar Conta
            </button>
        </div>

        <!-- Link de Login -->
        <div class="text-center pt-4 border-t border-gray-100 mt-4">
            <p class="text-sm text-gray-500">
                Já possui cadastro? 
                <a href="{{ route('login') }}" class="font-bold text-indigo-600 hover:text-indigo-800 transition">
                    Faça login
                </a>
            </p>
        </div>
    </form>
</x-guest-layout>