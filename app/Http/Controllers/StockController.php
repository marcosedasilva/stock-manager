<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreInMovementRequest;
use App\Http\Requests\StoreOutMovementRequest;
use App\Http\Requests\UpdateItemRequest;
use App\Models\Item;
use App\Models\StockMovement;
use App\Services\StockService;
use App\Exceptions\InsufficientStockException;

class StockController extends Controller
{
    protected StockService $stockService;

    public function __construct(StockService $stockService)
    {
        $this->stockService = $stockService;
    }

    public function index()
    {
        $items = Item::orderBy('name')->get();
        return view('stock.index', compact('items'));
    }

    public function createIn()
    {
        $items = Item::orderBy('name')->get();

        return view('stock.in', compact('items'));
    }
    
    public function editItem(Item $item)
    {
        return view('stock.edit', compact('item'));
    }

    public function updateItem(UpdateItemRequest $request, Item $item)
    {
        $item->update($request->validated());

        return redirect()->route('stock.index')->with('success', 'Cadastro do item atualizado com sucesso!');
    }

    public function storeIn(StoreInMovementRequest $request)
    {
        $userId = auth()->id();

        if ($request->item_option === 'new') {
            $itemData = $request->only(['name', 'brand', 'unit', 'location', 'description']);
            $this->stockService->createItemWithInitialStock(
                $itemData,
                $request->quantity,
                $request->justification,
                $userId
            );
        } else {
            $item = Item::findOrFail($request->item_id);
            $this->stockService->registerMovement(
                $item,
                'in',
                $request->quantity,
                $request->justification,
                $userId
            );
        }

        return redirect()->route('stock.index')->with('success', 'Entrada de estoque registrada com sucesso!');
    }

    public function createOut()
    {
        $items = Item::where('current_quantity', '>', 0)->orderBy('name')->get();
        return view('stock.out', compact('items'));
    }

    public function storeOut(StoreOutMovementRequest $request)
    {
        $item = Item::findOrFail($request->item_id);

        try {
            $this->stockService->registerMovement(
                $item,
                'out',
                $request->quantity,
                $request->justification,
                auth()->id()
            );
        } catch (InsufficientStockException $e) {
            return back()->withErrors(['quantity' => $e->getMessage()])->withInput();
        }

        return redirect()->route('stock.index')->with('success', 'Saída de estoque registrada com sucesso!');
    }

    public function history()
    {
        $movements = StockMovement::with(['item', 'user'])
            ->latest()
            ->paginate(15);

        return view('stock.history', compact('movements'));
    }
    
    public function exportCsv()
    {
        $fileName = 'estoque_atual_' . now()->format('Y-m-d_H-i-s') . '.csv';

        $items = Item::orderBy('name', 'asc')->get();

        $headers = [
            "Content-type"        => "text/csv; charset=utf-8",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $callback = function() use ($items) {
            $file = fopen('php://output', 'w');

            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));

            fputcsv($file, [
                'Nome do Item', 
                'Marca', 
                'Embalagem / Medida', 
                'Localização', 
                'Estoque Atual', 
                'Descrição'
            ], ';');

            foreach ($items as $item) {
                $stockFormatted = $item->current_quantity == intval($item->current_quantity) 
                    ? intval($item->current_quantity) 
                    : number_format($item->current_quantity, 2, ',', '.');

                fputcsv($file, [
                    $item->name,
                    $item->brand ?? '-',
                    $item->unit,
                    $item->location ?? '-',
                    $stockFormatted,
                    $item->description ?? '-'
                ], ';');
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}