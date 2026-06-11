<x-guest-layout>
    <!-- Status de Sessão (Ex: senha redefinida com sucesso) -->
    @if (session('status'))
        <div class="mb-4 p-3 bg-green-50 border-l-4 border-green-500 text-green-700 rounded text-xs">
            {{ session('status') }}
        </div>
    @endif

    <h2 class="text-lg font-bold text-gray-800 mb-6 text-center">Acesse sua conta</h2>

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <!-- Email -->
        <div class="space-y-1">
            <label for="email" class="block font-medium text-xs text-gray-500 uppercase tracking-wider">E-mail</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" 
                class="w-full h-11 px-3 text-sm border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-lg shadow-sm"
                placeholder="seu@email.com" />
            @error('email')
                <p class="text-xs text-red-600 mt-1 font-semibold">{{ $message }}</p>
            @enderror
        </div>

        <!-- Senha -->
        <div class="space-y-1">
            <div class="flex justify-between items-center">
                <label for="password" class="block font-medium text-xs text-gray-500 uppercase tracking-wider">Senha</label>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="text-xs text-indigo-600 hover:text-indigo-800 font-semibold transition">
                        Esqueceu?
                    </a>
                @endif
            </div>
            <input id="password" type="password" name="password" required autocomplete="current-password" 
                class="w-full h-11 px-3 text-sm border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-lg shadow-sm"
                placeholder="Sua senha" />
            @error('password')
                <p class="text-xs text-red-600 mt-1 font-semibold">{{ $message }}</p>
            @enderror
        </div>

        <!-- Lembrar-me -->
        <div class="flex items-center pt-1">
            <label for="remember_me" class="inline-flex items-center cursor-pointer select-none">
                <input id="remember_me" type="checkbox" name="remember" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500 w-5 h-5 sm:w-4 sm:h-4">
                <span class="ml-2 text-sm text-gray-600">Manter conectado</span>
            </label>
        </div>

        <!-- Botão Entrar -->
        <div class="pt-2">
            <button type="submit" class="w-full h-11 inline-flex justify-center items-center px-4 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold uppercase tracking-widest rounded-lg shadow transition">
                Entrar no Sistema
            </button>
        </div>

        <!-- Link de Cadastro -->
        <div class="text-center pt-4 border-t border-gray-100 mt-4">
            <p class="text-sm text-gray-500">
                Não tem acesso? 
                <a href="{{ route('register') }}" class="font-bold text-indigo-600 hover:text-indigo-800 transition">
                    Cadastre-se aqui
                </a>
            </p>
        </div>
    </form>
</x-guest-layout>