<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-lg sm:text-xl text-gray-800 leading-tight">
            {{ __('Registrar Entrada') }}
        </h2>
    </x-slot>

    <div class="py-6 sm:py-12">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-lg p-4 sm:p-6 border border-gray-200 shadow-sm">
                
                <form method="POST" action="{{ route('stock.in.store') }}" class="space-y-5">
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

                    <!-- Seletor: Existente ou Novo -->
                    <div>
                        <span class="block font-medium text-sm text-gray-700 mb-2">Origem do Item</span>
                        <div class="grid grid-cols-2 gap-2">
                            <label class="flex items-center justify-center p-3 border rounded-md cursor-pointer text-sm bg-gray-50 hover:bg-gray-100 transition">
                                <input type="radio" name="item_option" value="existing" class="text-indigo-600 focus:ring-indigo-500" {{ old('item_option', 'existing') === 'existing' ? 'checked' : '' }} onchange="toggleItemForm(this.value)">
                                <span class="ml-2 font-semibold text-gray-700">Existente</span>
                            </label>
                            <label class="flex items-center justify-center p-3 border rounded-md cursor-pointer text-sm bg-gray-50 hover:bg-gray-100 transition">
                                <input type="radio" name="item_option" value="new" class="text-indigo-600 focus:ring-indigo-500" {{ old('item_option') === 'new' ? 'checked' : '' }} onchange="toggleItemForm(this.value)">
                                <span class="ml-2 font-semibold text-gray-700">Novo Cadastro</span>
                            </label>
                        </div>
                    </div>

                    <!-- SEÇÃO: ITEM EXISTENTE -->
                    <div id="section_existing" class="space-y-1">
                        <label for="item_id" class="block font-medium text-sm text-gray-700">Selecionar Item *</label>
                        <select name="item_id" id="item_id" class="w-full h-11 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-sm">
                            <option value="">-- Escolha o Item --</option>
                            @foreach($items as $item)
                                <option value="{{ $item->id }}" {{ old('item_id') == $item->id ? 'selected' : '' }}>
                                    {{ $item->name }} {{ $item->brand ? "({$item->brand})" : '' }} {{ $item->description ? " - {$item->description}" : '' }} [Estoque: {{ $item->current_quantity == intval($item->current_quantity) ? intval($item->current_quantity) : number_format($item->current_quantity, 2, ',', '.') }} - {{ $item->unit }}]
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- SEÇÃO: NOVO ITEM -->
                    <div id="section_new" class="space-y-4 hidden">
                        <div class="border-t border-gray-200 pt-4">
                            <h3 class="text-sm font-bold text-indigo-600 uppercase tracking-wider">Informações do Novo Item</h3>
                        </div>

                        <div class="space-y-1">
                            <label for="name" class="block font-medium text-sm text-gray-700">Nome do Item *</label>
                            <input type="text" name="name" id="name" value="{{ old('name') }}" class="w-full h-11 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-sm" />
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div class="space-y-1">
                                <label for="brand" class="block font-medium text-sm text-gray-700">Marca</label>
                                <input type="text" name="brand" id="brand" value="{{ old('brand') }}" class="w-full h-11 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-sm" />
                            </div>
                            
                            <!-- Campo Unit alterado para Input de Texto Livre -->
                            <div class="space-y-1">
                                <label for="unit" class="block font-medium text-sm text-gray-700">Embalagem / Unidade *</label>
                                <input type="text" name="unit" id="unit" value="{{ old('unit') }}" placeholder="Ex: Garrafa de 5L, Caixa de 12un" class="w-full h-11 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-sm" />
                            </div>
                        </div>

                        <div class="space-y-1">
                            <label for="location" class="block font-medium text-sm text-gray-700">Localização física (Ex: A24)</label>
                            <input type="text" name="location" id="location" value="{{ old('location') }}" class="w-full h-11 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-sm" />
                        </div>
                        <div class="space-y-1">
                            <label for="description" class="block font-medium text-sm text-gray-700">Descrição do Item</label>
                            <input type="text" name="description" id="description" value="{{ old('description') }}" class="w-full h-11 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-sm" />
                        </div>
                    </div>

                    <!-- DADOS DA MOVIMENTAÇÃO -->
                    <div class="border-t border-gray-200 pt-4 space-y-4">
                        <div class="space-y-1">
                            <label for="quantity" class="block font-medium text-sm text-gray-700">Quantidade de Volumes *</label>
                            <input type="number" name="quantity" id="quantity" step="0.01" value="{{ old('quantity') }}" placeholder="Quantas embalagens/unidades" class="w-full h-11 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-sm" required />
                        </div>

                        <div class="space-y-1">
                            <label for="justification" class="block font-medium text-sm text-gray-700">Descrição / Motivo (Ex: primeiro registro)</label>
                            <textarea name="justification" id="justification" rows="3" class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-sm">{{ old('justification') }}</textarea>
                        </div>
                    </div>

                    <div class="pt-2">
                        <button type="submit" class="w-full inline-flex justify-center items-center px-4 py-3 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold uppercase tracking-widest rounded-md shadow transition duration-150 ease-in-out">
                            Registrar Entrada
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>

    <script>
        function toggleItemForm(option) {
            const sectionExisting = document.getElementById('section_existing');
            const sectionNew = document.getElementById('section_new');
            const selectItem = document.getElementById('item_id');
            const inputName = document.getElementById('name');
            const selectUnit = document.getElementById('unit');

            if (option === 'new') {
                sectionExisting.style.display = 'none';
                sectionNew.style.display = 'block';
                
                selectItem.required = false;
                inputName.required = true;
                selectUnit.required = true;
            } else {
                sectionExisting.style.display = 'block';
                sectionNew.style.display = 'none';
                
                selectItem.required = true;
                inputName.required = false;
                selectUnit.required = false;
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            const checkedOption = document.querySelector('input[name="item_option"]:checked');
            const activeOption = checkedOption ? checkedOption.value : 'existing';
            toggleItemForm(activeOption);
        });
    </script>
</x-app-layout>