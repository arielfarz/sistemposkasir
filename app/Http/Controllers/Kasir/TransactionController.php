<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Http\Requests\CheckoutRequest;
use App\Models\Transaction;
use App\Services\TransactionService;
use App\Models\Setting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TransactionController extends Controller
{
    protected TransactionService $transactionService;

    public function __construct(TransactionService $transactionService)
    {
        $this->transactionService = $transactionService;
    }

    public function index(): View
    {
        $transactions = Transaction::with(['user', 'customer'])->latest()->paginate(10);
        return view('kasir.transactions', compact('transactions'));
    }

    public function store(CheckoutRequest $request): JsonResponse
    {
        $data = $request->validated();
        // Inject currently authenticated user as cashier
        $data['user_id'] = auth()->id();

        try {
            $transaction = $this->transactionService->createTransaction($data);
            
            return response()->json([
                'success' => true,
                'message' => 'Transaksi berhasil diproses.',
                'transaction' => $transaction,
                'print_url' => route('kasir.transactions.print', $transaction->id),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    public function show(Transaction $transaction): View
    {
        $transaction->load(['user', 'customer', 'items.product']);
        return view('kasir.show', compact('transaction'));
    }

    public function print(Transaction $transaction): View
    {
        $transaction->load(['user', 'customer', 'items.product']);
        
        $shopName = Setting::getValue('shop_name', 'Toko Berkah POS');
        $shopAddress = Setting::getValue('shop_address', '');
        $shopPhone = Setting::getValue('shop_phone', '');
        $receiptFormat = Setting::getValue('receipt_format', 'simple');

        return view('kasir.print', compact('transaction', 'shopName', 'shopAddress', 'shopPhone', 'receiptFormat'));
    }

    public function destroy(Transaction $transaction): RedirectResponse
    {
        // Security rule: Only admin can delete transactions
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Hanya Admin yang dapat menghapus transaksi.');
        }

        // Return stock before deleting transaction (optional but proper POS behavior)
        // Since it's soft delete or hard delete of transaction, we void the transaction.
        // Let's implement stock restoration:
        $stockService = app(\App\Services\StockService::class);
        foreach ($transaction->items as $item) {
            if ($item->product_id) {
                $stockService->adjustStock(
                    $item->product_id,
                    $item->qty,
                    'in',
                    $transaction->invoice_number . '-VOID',
                    'Void Transaksi Penjualan',
                    auth()->id()
                );
            }
        }

        $transaction->delete();

        return redirect()->route('kasir.transactions.index')
            ->with('success', 'Transaksi berhasil dibatalkan/dihapus, dan stok produk dikembalikan.');
    }
}
