<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-3">
            <h2 class="font-semibold text-lg sm:text-xl text-gray-800 leading-tight">
                {{ __('Painel Geral de Estoque') }}
            </h2>
            <div class="grid grid-cols-3 gap-2 sm:flex sm:space-x-2">
                <a href="{{ route('stock.in.create') }}" class="inline-flex justify-center items-center px-2 sm:px-4 py-2.5 bg-green-600 hover:bg-green-700 text-white text-[11px] sm:text-xs font-bold uppercase tracking-widest rounded-md transition duration-150 shadow text-center">
                    + Entrada
                </a>
                <a href="{{ route('stock.out.create') }}" class="inline-flex justify-center items-center px-2 sm:px-4 py-2.5 bg-red-600 hover:bg-red-700 text-white text-[11px] sm:text-xs font-bold uppercase tracking-widest rounded-md transition duration-150 shadow text-center">
                    - Saída
                </a>
                <a href="{{ route('stock.export.csv') }}" class="inline-flex justify-center items-center px-2 sm:px-4 py-2.5 bg-gray-800 hover:bg-gray-700 text-white text-[11px] sm:text-xs font-bold uppercase tracking-widest rounded-md transition duration-150 shadow text-center">
                    Exportar
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-6 sm:py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            @if (session('success'))
                <div class="mb-4 p-4 bg-green-100 border-l-4 border-green-500 text-green-700 rounded shadow-sm text-sm">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm rounded-lg border border-gray-200">
                <div class="p-4 sm:p-6 text-gray-900">
                    
                    @if($items->isEmpty())
                        <div class="text-center py-8 text-sm text-gray-500">
                            Nenhum item cadastrado no momento. Registre uma nova entrada para começar.
                        </div>
                    @else
                        <!-- 1. VISÃO EM CARDS (Mobile) -->
                        <div class="block md:hidden space-y-3">
                            @foreach($items as $item)
                                <div class="p-4 bg-gray-50 rounded-lg border border-gray-200 shadow-sm space-y-2">
                                    <div class="flex justify-between items-start">
                                        <div>
                                            <h3 class="font-bold text-gray-900 text-base">{{ $item->name }}</h3>
                                            <p class="text-xs text-gray-500">{{ $item->brand }} -  {{ $item->unit }}</p>
                                            <p class="text-xs italic text-gray-500">{{ $item->description }}</p>
                                        </div>
                                        <span class="px-2.5 py-1 rounded-md text-xs font-bold {{ $item->current_quantity > 0 ? 'bg-blue-100 text-blue-800' : 'bg-red-100 text-red-800' }}">
                                            Saldo: {{ $item->current_quantity == intval($item->current_quantity) ? intval($item->current_quantity) : number_format($item->current_quantity, 2, ',', '.') }}
                                        </span>
                                    </div>
                                    <div class="flex justify-between text-xs text-gray-500 pt-2 border-t border-gray-100">
                                        <div>Loc: <strong>{{ $item->location ?? 'N/I' }}</strong></div>
                                        <div>Att: {{ $item->updated_at->format('d/m H:i') }}</div>
                                        <a href="{{ route('stock.item.edit', $item->id) }}" class="font-bold text-indigo-600 hover:text-indigo-800 px-2 py-1 bg-indigo-50 rounded">
                                            Editar
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- 2. VISÃO EM TABELA (Desktop) -->
                        <div class="hidden md:block overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Item / Marca</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Quantidade Atual</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Embalagem / Medida</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Localização</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Última Atualização</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Ações</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach($items as $item)
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="font-semibold text-gray-900">{{ $item->name }}</div>
                                                <div class="text-xs text-gray-500">{{ $item->brand }} - {{ $item->unit }}</div>
                                                <div class="text-xs italic text-gray-500">{{ $item->description }}</div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <span class="px-2.5 py-1 rounded-full text-sm font-semibold {{ $item->current_quantity > 0 ? 'bg-blue-100 text-blue-800' : 'bg-red-100 text-red-800' }}">
                                                    {{ $item->current_quantity == intval($item->current_quantity) ? intval($item->current_quantity) : number_format($item->current_quantity, 2, ',', '.') }}
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                {{ $item->unit }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                {{ $item->location ?? 'Não informada' }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                {{ $item->updated_at->format('d/m/Y H:i') }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                                <a href="{{ route('stock.item.edit', $item->id) }}" class="text-indigo-600 hover:text-indigo-900 font-bold">
                                                    Editar
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif

                </div>
            </div>
        </div>
    </div>
</x-app-layout>