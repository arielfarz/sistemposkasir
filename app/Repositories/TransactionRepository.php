<?php

namespace App\Repositories;

use App\Models\Transaction;
use Illuminate\Database\Eloquent\Collection;

class TransactionRepository implements TransactionRepositoryInterface
{
    public function all(): Collection
    {
        return Transaction::with(['user', 'customer', 'items.product'])->latest()->get();
    }

    public function paginate(int $perPage = 10)
    {
        return Transaction::with(['user', 'customer'])->latest()->paginate($perPage);
    }

    public function find(int $id): ?Transaction
    {
        return Transaction::with(['user', 'customer', 'items.product'])->find($id);
    }

    public function findByInvoiceNumber(string $invoiceNumber): ?Transaction
    {
        return Transaction::with(['user', 'customer', 'items.product'])->where('invoice_number', $invoiceNumber)->first();
    }

    public function create(array $data): Transaction
    {
        return Transaction::create($data);
    }

    public function delete(int $id): bool
    {
        $transaction = $this->find($id);
        if ($transaction) {
            return $transaction->delete();
        }
        return false;
    }

    public function getRecent(int $limit = 5): Collection
    {
        return Transaction::with(['user', 'customer'])->latest()->limit($limit)->get();
    }

    public function getReportData(string $startDate, string $endDate): Collection
    {
        return Transaction::with(['user', 'customer', 'items.product'])
            ->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->where('status', 'completed')
            ->oldest()
            ->get();
    }
}
