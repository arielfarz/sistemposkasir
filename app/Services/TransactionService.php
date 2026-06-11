<?php

namespace App\Services;

use App\Models\Transaction;
use App\Models\TransactionItem;
use App\Models\Product;
use App\Models\Setting;
use App\Events\TransactionCompleted;
use Illuminate\Support\Facades\DB;
use Exception;

class TransactionService
{
    public function createTransaction(array $data): Transaction
    {
        return DB::transaction(function () use ($data) {
            $userId = $data['user_id'];
            $customerId = $data['customer_id'] ?? null;
            $paymentMethod = $data['payment_method'] ?? 'cash';
            $amountPaid = $data['amount_paid'];
            $notes = $data['notes'] ?? null;
            $itemsData = $data['items']; // array of [product_id, qty, discount]

            if (empty($itemsData)) {
                throw new Exception("Keranjang belanja tidak boleh kosong.");
            }

            // Calculate subtotal from products in DB (for security)
            $subtotal = 0;
            $itemsToCreate = [];

            foreach ($itemsData as $item) {
                $product = Product::findOrFail($item['product_id']);

                if (!$product->is_active) {
                    throw new Exception("Produk {$product->name} tidak aktif.");
                }

                if ($product->stock < $item['qty']) {
                    throw new Exception("Stok produk {$product->name} tidak mencukupi (Tersedia: {$product->stock}).");
                }

                $price = $product->price;
                $itemDiscount = $item['discount'] ?? 0;
                $itemSubtotal = ($price - $itemDiscount) * $item['qty'];

                $subtotal += $itemSubtotal;

                $itemsToCreate[] = [
                    'product_id' => $product->id,
                    'qty' => $item['qty'],
                    'price' => $price,
                    'discount' => $itemDiscount,
                    'subtotal' => $itemSubtotal,
                ];
            }

            // Calculate discount and tax
            $discount = $data['discount'] ?? 0; // total discount
            $taxPercentage = floatval(Setting::getValue('tax_percentage', '11'));
            $taxableAmount = max(0, $subtotal - $discount);
            $tax = ($taxPercentage / 100) * $taxableAmount;
            $total = $taxableAmount + $tax;

            // Check if payment is sufficient
            if ($amountPaid < $total) {
                throw new Exception("Pembayaran kurang. Total harus dibayar: Rp " . number_format($total, 0, ',', '.'));
            }

            $change = $amountPaid - $total;

            // Generate Invoice Number: INV/YYYYMMDD/XXXX
            $today = date('Ymd');
            $prefix = "INV/{$today}/";
            
            // Lock table for update to prevent duplicate invoice numbers under race conditions
            $lastTransaction = Transaction::where('invoice_number', 'like', $prefix . '%')
                ->orderBy('invoice_number', 'desc')
                ->lockForUpdate()
                ->first();

            if ($lastTransaction) {
                $lastNumber = intval(substr($lastTransaction->invoice_number, -4));
                $nextNumber = str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);
            } else {
                $nextNumber = '0001';
            }
            $invoiceNumber = $prefix . $nextNumber;

            // Create transaction
            $transaction = Transaction::create([
                'user_id' => $userId,
                'customer_id' => $customerId,
                'invoice_number' => $invoiceNumber,
                'subtotal' => $subtotal,
                'discount' => $discount,
                'tax' => $tax,
                'total' => $total,
                'payment_method' => $paymentMethod,
                'amount_paid' => $amountPaid,
                'change' => $change,
                'status' => 'completed',
                'notes' => $notes,
            ]);

            // Save items
            foreach ($itemsToCreate as $item) {
                $transaction->items()->create($item);
            }

            // Dispatch Event TransactionCompleted
            event(new TransactionCompleted($transaction));

            return $transaction;
        });
    }
}
