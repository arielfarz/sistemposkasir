<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Product;
use Illuminate\Support\Facades\Log;

class CheckStockCommand extends Command
{
    protected $signature = 'pos:check-stock';
    protected $description = 'Cek semua produk dengan stok di bawah minimum dan log peringatan';

    public function handle(): int
    {
        $this->info("Memeriksa stok produk...");

        $lowStockProducts = Product::where('is_active', true)
            ->whereColumn('stock', '<', 'min_stock')
            ->get();

        if ($lowStockProducts->isEmpty()) {
            $this->info("Semua produk memiliki stok yang aman (di atas batas minimum).");
            return self::SUCCESS;
        }

        $this->warn("Ditemukan {$lowStockProducts->count()} produk dengan stok kritis!");
        
        $headers = ['SKU', 'Nama Produk', 'Stok Saat Ini', 'Batas Minimum'];
        $data = [];

        foreach ($lowStockProducts as $product) {
            $data[] = [
                $product->sku,
                $product->name,
                $product->stock,
                $product->min_stock
            ];

            // Log warnings
            Log::warning("PERINGATAN STOK RENDAH (ARTISAN): Produk '{$product->name}' (SKU: {$product->sku}) kritis. Stok: {$product->stock}, Min: {$product->min_stock}");
        }

        // Render table in terminal
        $this->table($headers, $data);

        return self::SUCCESS;
    }
}
