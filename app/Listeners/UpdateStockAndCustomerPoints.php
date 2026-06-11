<?php

namespace App\Listeners;

use App\Events\TransactionCompleted;
use App\Services\StockService;

class UpdateStockAndCustomerPoints
{
    protected StockService $stockService;

    public function __construct(StockService $stockService)
    {
        $this->stockService = $stockService;
    }

    public function handle(TransactionCompleted $event): void
    {
        $transaction = $event->transaction;

        // Load items if not loaded
        $transaction->loadMissing('items');

        // 1. Deduct stock and log mutations
        foreach ($transaction->items as $item) {
            if ($item->product_id) {
                $this->stockService->adjustStock(
                    $item->product_id,
                    $item->qty,
                    'out',
                    $transaction->invoice_number,
                    'Penjualan POS',
                    $transaction->user_id
                );
            }
        }

        // 2. Add customer loyalty points (1 point per Rp 10.000)
        if ($transaction->customer_id) {
            $customer = $transaction->customer;
            if ($customer) {
                $pointsEarned = (int) floor($transaction->total / 10000);
                if ($pointsEarned > 0) {
                    $customer->increment('points', $pointsEarned);
                }
            }
        }
    }
}
