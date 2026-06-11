<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-lg sm:text-xl text-gray-800 leading-tight">
            {{ __('Registrar Saída') }}
        </h2>
    </x-slot>

    <div class="py-6 sm:py-12">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-lg p-4 sm:p-6 border border-gray-200 shadow-sm">
                
                <form method="POST" action="{{ route('stock.out.store') }}" class="space-y-5">
                    @csrf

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
                        <label for="item_id" class="block font-medium text-sm text-gray-700">Selecionar Item Cadastrado *</label>
                        <select name="item_id" id="item_id" class="w-full h-11 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-sm" required>
                            <option value="">-- Selecione o item --</option>
                            @foreach($items as $item)
                                <option value="{{ $item->id }}" {{ old('item_id') == $item->id ? 'selected' : '' }}>
                                    {{ $item->name }} {{ $item->brand ? "({$item->brand})" : '' }} {{ $item->description ? " - {$item->description}" : '' }} [Disponível: {{ $item->current_quantity == intval($item->current_quantity) ? intval($item->current_quantity) : number_format($item->current_quantity, 2, ',', '.') }} - {{ $item->unit }}]
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="space-y-1">
                        <label for="quantity" class="block font-medium text-sm text-gray-700">Quantidade de Volumes para Saída *</label>
                        <input type="number" name="quantity" id="quantity" step="0.01" value="{{ old('quantity') }}" class="w-full h-11 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-sm" required />
                    </div>

                    <div class="space-y-1">
                        <label for="justification" class="block font-medium text-sm text-gray-700">Descrição / Motivo da Saída *</label>
                        <textarea name="justification" id="justification" rows="3" class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-sm" required>{{ old('justification') }}</textarea>
                    </div>

                    <div class="pt-2">
                        <button type="submit" class="w-full inline-flex justify-center items-center px-4 py-3 bg-red-600 hover:bg-red-700 text-white text-xs font-bold uppercase tracking-widest rounded-md shadow transition duration-150 ease-in-out">
                            Registrar Saída
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>