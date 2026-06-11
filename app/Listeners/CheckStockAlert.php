<?php

namespace App\Listeners;

use App\Events\StockUpdated;
use Illuminate\Support\Facades\Log;

class CheckStockAlert
{
    public function handle(StockUpdated $event): void
    {
        $product = $event->product;

        if ($product->stock < $product->min_stock) {
            Log::warning("PERINGATAN STOK MINIMUM: Produk '{$product->name}' (SKU: {$product->sku}) memiliki stok rendah. Stok Saat Ini: {$product->stock}, Batas Minimum: {$product->min_stock}");
        }
    }
}
