<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-lg sm:text-xl text-gray-800 leading-tight">
            {{ __('Histórico de Movimentações') }}
        </h2>
    </x-slot>

    <div class="py-6 sm:py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-lg border border-gray-200 overflow-hidden shadow-sm">
                <div class="p-4 sm:p-6 text-gray-900">

                    @if($movements->isEmpty())
                        <div class="text-center py-8 text-sm text-gray-500">
                            Nenhuma movimentação foi registrada ainda.
                        </div>
                    @else
                        <!-- 1. HISTÓRICO EM CARDS (Mobile) -->
                        <div class="block md:hidden space-y-3">
                            @foreach($movements as $movement)
                                <div class="p-4 bg-gray-50 rounded-lg border border-gray-200 shadow-sm space-y-2">
                                    <div class="flex justify-between items-center">
                                        <span class="text-[10px] text-gray-400 font-semibold">
                                            {{ $movement->created_at->format('d/m/Y H:i') }}
                                        </span>
                                        @if($movement->type === 'in')
                                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-green-100 text-green-800">
                                                Entrada
                                            </span>
                                        @else
                                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-red-100 text-red-800">
                                                Saída
                                            </span>
                                        @endif
                                    </div>
                                    <div>
                                        <h4 class="font-bold text-gray-950 text-sm">
                                            {{ $movement->item->name }} 
                                            <span class="text-xs text-gray-500 font-normal">({{ $movement->item->brand }} - {{ $movement->item->unit }})</span>
                                        </h4>
                                        <p class="text-xs text-gray-500 mt-1">
                                            Qtd: <strong class="text-gray-900">
                                                {{ $movement->quantity == intval($movement->quantity) ? intval($movement->quantity) : number_format($movement->quantity, 2, ',', '.') }} 
                                            </strong>
                                        </p>
                                    </div>
                                    <div class="text-[11px] text-gray-500 pt-2 border-t border-gray-100 flex justify-between">
                                        <span>Por: <strong>{{ $movement->user->name ?? 'N/I' }}</strong></span>
                                        <span class="italic max-w-[150px] truncate">"{{ $movement->description ?? '-' }}"</span>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- 2. HISTÓRICO EM TABELA (Desktop) -->
                        <div class="hidden md:block overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Data / Hora</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Item</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Operação</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Quantidade</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Responsável</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Descrição</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach($movements as $movement)
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                {{ $movement->created_at->format('d/m/Y H:i:s') }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="font-semibold text-gray-900">{{ $movement->item->name }}</div>
                                                <div class="text-xs text-gray-500">{{ $movement->item->brand }} - {{ $movement->item->unit }}</div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                @if($movement->type === 'in')
                                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                        Entrada
                                                    </span>
                                                @else
                                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                                        Saída
                                                    </span>
                                                @endif
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-900">
                                                {{ $movement->quantity == intval($movement->quantity) ? intval($movement->quantity) : number_format($movement->quantity, 2, ',', '.') }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                {{ $movement->user->name ?? 'Usuário Removido' }}
                                            </td>
                                            <td class="px-6 py-4 text-sm text-gray-500 max-w-xs truncate">
                                                {{ $movement->description ?? '-' }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-4 px-2">
                            {{ $movements->links() }}
                        </div>
                    @endif

                </div>
            </div>
        </div>
    </div>
</x-app-layout>