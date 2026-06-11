<?php

namespace App\Repositories;

use App\Models\Transaction;
use Illuminate\Database\Eloquent\Collection;

interface TransactionRepositoryInterface
{
    public function all(): Collection;
    public function paginate(int $perPage = 10);
    public function find(int $id): ?Transaction;
    public function findByInvoiceNumber(string $invoiceNumber): ?Transaction;
    public function create(array $data): Transaction;
    public function delete(int $id): bool;
    public function getRecent(int $limit = 5): Collection;
    public function getReportData(string $startDate, string $endDate): Collection;
}
