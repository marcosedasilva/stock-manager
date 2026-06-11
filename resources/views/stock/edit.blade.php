<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-lg sm:text-xl text-gray-800 leading-tight">
            {{ __('Editar Cadastro do Item') }}
        </h2>
    </x-slot>

    <div class="py-6 sm:py-12">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-lg p-4 sm:p-6 border border-gray-200 shadow-sm">
                
                <form method="POST" action="{{ route('stock.item.update', $item->id) }}" class="space-y-5">
                    @csrf
                    @method('PUT') <!-- Necessário para requisições PUT no Laravel -->

                    @if ($errors->any())
                        <div class="p-4 bg-red-100 border-l-4 border-red-500 text-red-700 rounded text-sm">
                            <strong class="font-bold">Não foi possível salvar. Verifique:</strong>
                            <ul class="mt-1 list-disc list-inside text-xs">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="space-y-1">
                        <label for="name" class="block font-medium text-sm text-gray-700">Nome do Item *</label>
                        <input type="text" name="name" id="name" value="{{ old('name', $item->name) }}" class="w-full h-11 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-sm" required />
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="space-y-1">
                            <label for="brand" class="block font-medium text-sm text-gray-700">Marca</label>
                            <input type="text" name="brand" id="brand" value="{{ old('brand', $item->brand) }}" class="w-full h-11 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-sm" />
                        </div>
                        
                        <div class="space-y-1">
                            <label for="unit" class="block font-medium text-sm text-gray-700">Embalagem / Unidade *</label>
                            <input type="text" name="unit" id="unit" value="{{ old('unit', $item->unit) }}" placeholder="Ex: Garrafa de 5L" class="w-full h-11 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-sm" required />
                        </div>
                    </div>

                    <div class="space-y-1">
                        <label for="location" class="block font-medium text-sm text-gray-700">Localização física (Ex: A24)</label>
                        <input type="text" name="location" id="location" value="{{ old('location', $item->location) }}" class="w-full h-11 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-sm" />
                    </div>

                    <div class="space-y-1">
                        <label for="description" class="block font-medium text-sm text-gray-700">Descrição Geral do Produto</label>
                        <textarea name="description" id="description" rows="3" class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-sm">{{ old('description', $item->description) }}</textarea>
                    </div>

                    <!-- Informativo de segurança -->
                    <div class="p-3 bg-indigo-50 text-indigo-700 text-xs rounded-md leading-relaxed">
                        ⚠️ <strong>Nota de Integridade:</strong> A quantidade atual em estoque (<strong class="text-indigo-900">{{ $item->current_quantity == intval($item->current_quantity) ? intval($item->current_quantity) : number_format($item->current_quantity, 2, ',', '.') }} - {{ $item->unit }}</strong>) não pode ser editada por aqui. Para ajustar saldos, utilize as abas de <strong>Entrada</strong> ou <strong>Saída</strong> para auditar a movimentação.
                    </div>

                    <div class="pt-2 flex space-x-2">
                        <a href="{{ route('stock.index') }}" class="w-1/2 inline-flex justify-center items-center px-4 py-3 border border-gray-300 text-gray-700 text-xs font-bold uppercase tracking-widest rounded-md hover:bg-gray-50 transition duration-150">
                            Cancelar
                        </a>
                        <button type="submit" class="w-1/2 inline-flex justify-center items-center px-4 py-3 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold uppercase tracking-widest rounded-md shadow transition duration-150">
                            Salvar Alterações
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>