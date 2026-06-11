<x-guest-layout>
    <div class="mb-4 text-sm text-gray-500 leading-relaxed text-center">
        Esqueceu a senha? Digite seu e-mail cadastrado e enviaremos um link para você definir uma nova.
    </div>

    <!-- Status da Sessão (Mensagem de e-mail enviado) -->
    @if (session('status'))
        <div class="mb-4 p-4 bg-green-50 border-l-4 border-green-500 text-green-700 rounded text-xs font-semibold">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
        @csrf

        <!-- Email -->
        <div class="space-y-1">
            <label for="email" class="block font-medium text-xs text-gray-500 uppercase tracking-wider">Seu E-mail</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus 
                class="w-full h-11 px-3 text-sm border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-lg shadow-sm"
                placeholder="seu@email.com" />
            @error('email')
                <p class="text-xs text-red-600 mt-1 font-semibold">{{ $message }}</p>
            @enderror
        </div>

        <!-- Botão Recuperar -->
        <div class="pt-2">
            <button type="submit" class="w-full h-11 inline-flex justify-center items-center px-4 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold uppercase tracking-widest rounded-lg shadow transition">
                Enviar Link de Recuperação
            </button>
        </div>

        <!-- Link Voltar -->
        <div class="text-center pt-4 border-t border-gray-100 mt-4">
            <a href="{{ route('login') }}" class="text-sm font-bold text-gray-500 hover:text-gray-700 transition">
                &larr; Voltar para o Login
            </a>
        </div>
    </form>
</x-guest-layout>