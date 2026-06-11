<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CheckoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'customer_id' => 'nullable|exists:customers,id',
            'payment_method' => 'required|in:cash,transfer,qris',
            'amount_paid' => 'required|numeric|min:0',
            'discount' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.qty' => 'required|integer|min:1',
            'items.*.discount' => 'nullable|numeric|min:0',
        ];
    }

    public function messages(): array
    {
        return [
            'payment_method.required' => 'Metode pembayaran wajib diisi.',
            'payment_method.in' => 'Metode pembayaran tidak valid.',
            'amount_paid.required' => 'Jumlah bayar wajib diisi.',
            'amount_paid.numeric' => 'Jumlah bayar harus berupa angka.',
            'items.required' => 'Keranjang belanja tidak boleh kosong.',
            'items.array' => 'Format keranjang belanja tidak valid.',
            'items.min' => 'Keranjang belanja minimal berisi 1 item.',
            'items.*.product_id.required' => 'ID produk wajib diisi.',
            'items.*.product_id.exists' => 'Produk tidak ditemukan.',
            'items.*.qty.required' => 'Jumlah beli wajib diisi.',
            'items.*.qty.integer' => 'Jumlah beli harus berupa angka bulat.',
            'items.*.qty.min' => 'Jumlah beli minimal 1.',
        ];
    }
}
