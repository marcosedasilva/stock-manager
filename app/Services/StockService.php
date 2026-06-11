<?php

namespace App\Services;

use App\Models\Item;
use App\Models\StockMovement;
use App\Exceptions\InsufficientStockException;
use Illuminate\Support\Facades\DB;

class StockService
{
    public function registerMovement(Item $item, string $type, float $quantity, ?string $description, int $userId): StockMovement
    {
        return DB::transaction(function () use ($item, $type, $quantity, $description, $userId) {
            
            /** @var Item $lockedItem */
            $lockedItem = Item::where('id', $item->id)->lockForUpdate()->firstOrFail();

            if ($type === 'out') {
                if ($lockedItem->current_quantity < $quantity) {
                    throw new InsufficientStockException();
                }
                $lockedItem->current_quantity -= $quantity;
            } else {
                $lockedItem->current_quantity += $quantity;
            }

            $lockedItem->save();

            return StockMovement::create([
                'item_id' => $lockedItem->id,
                'user_id' => $userId,
                'type' => $type,
                'quantity' => $quantity,
                'description' => $description,
            ]);
        });
    }

    public function createItemWithInitialStock(array $itemData, float $quantity, ?string $description, int $userId): Item
    {
        return DB::transaction(function () use ($itemData, $quantity, $description, $userId) {
            $item = Item::create(array_merge($itemData, ['current_quantity' => 0]));

            $this->registerMovement($item, 'in', $quantity, $description, $userId);

            return $item;
        });
    }
}