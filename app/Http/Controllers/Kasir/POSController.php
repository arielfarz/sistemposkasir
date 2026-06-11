<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Setting;
use Illuminate\View\View;

class POSController extends Controller
{
    public function index(): View
    {
        $products = Product::where('is_active', true)
            ->where('stock', '>', 0)
            ->with('category')
            ->get();
        $categories = Category::all();
        $customers = Customer::latest()->get();
        $taxPercentage = Setting::getValue('tax_percentage', '11');

        return view('kasir.index', compact('products', 'categories', 'customers', 'taxPercentage'));
    }
}
