<?php

namespace App\Services;

use App\Models\Product;
use App\Models\StockMutation;
use App\Events\StockUpdated;
use Illuminate\Support\Facades\DB;

class StockService
{
    public function adjustStock(int $productId, int $qty, string $type, ?string $reference = null, ?string $notes = null, ?int $userId = null): Product
    {
        return DB::transaction(function () use ($productId, $qty, $type, $reference, $notes, $userId) {
            $product = Product::findOrFail($productId);
            $beforeStock = $product->stock;
            $afterStock = $beforeStock;

            if ($type === 'in') {
                $afterStock += $qty;
            } elseif ($type === 'out') {
                $afterStock -= $qty;
            }

            $product->stock = $afterStock;
            $product->save();

            // Record mutation
            StockMutation::create([
                'product_id' => $productId,
                'type' => $type,
                'qty' => $qty,
                'before_stock' => $beforeStock,
                'after_stock' => $afterStock,
                'reference' => $reference,
                'notes' => $notes,
                'user_id' => $userId,
            ]);

            // Dispatch Event
            event(new StockUpdated($product));

            return $product;
        });
    }
}
