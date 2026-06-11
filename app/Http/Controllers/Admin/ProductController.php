<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Repositories\ProductRepositoryInterface;
use App\Services\StockService;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Illuminate\Support\Facades\File;

class ProductController extends Controller
{
    protected ProductRepositoryInterface $productRepo;
    protected StockService $stockService;

    public function __construct(ProductRepositoryInterface $productRepo, StockService $stockService)
    {
        $this->productRepo = $productRepo;
        $this->stockService = $stockService;
    }

    public function index(Request $request): View
    {
        $categories = Category::all();
        $keyword = $request->input('keyword');
        $categoryId = $request->input('category_id');

        // Reuse search functionality for filtering and listing
        $products = $this->productRepo->search($keyword, $categoryId ? intval($categoryId) : null);
        
        // Paginate manually or just pass collection (since we have search() returning a collection)
        // For standard UI, collection is fine or we can paginate it. Let's paginate the query in repo or pass it
        // We will make products paginated by default when there is no search, and custom pagination for search.
        // Actually, we can paginate collections easily or paginated query. Let's do paginate query when listing.
        $products = \App\Models\Product::with('category')
            ->when($keyword, function ($query) use ($keyword) {
                $query->where(function ($q) use ($keyword) {
                    $q->where('name', 'like', "%{$keyword}%")
                      ->orWhere('sku', 'like', "%{$keyword}%");
                });
            })
            ->when($categoryId, function ($query) use ($categoryId) {
                $query->where('category_id', $categoryId);
            })
            ->latest()
            ->paginate(10);

        return view('admin.products.index', compact('products', 'categories'));
    }

    public function create(): View
    {
        $categories = Category::all();
        return view('admin.products.create', compact('categories'));
    }

    public function store(StoreProductRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $initialStock = $data['stock'];
        
        // Set stock to 0 temporarily, it will be added via StockService to create the mutation record
        $data['stock'] = 0; 

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $filename = time() . '_' . Str::slug($data['name']) . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('uploads/products'), $filename);
            $data['image'] = 'uploads/products/' . $filename;
        }

        $product = $this->productRepo->create($data);

        // Adjust stock to initial level using StockService
        if ($initialStock > 0) {
            $this->stockService->adjustStock(
                $product->id,
                $initialStock,
                'in',
                'INIT',
                'Stok awal produk baru',
                auth()->id()
            );
        }

        return redirect()->route('admin.products.index')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(int $id): View
    {
        $product = $this->productRepo->find($id);
        if (!$product) {
            abort(404);
        }
        $categories = Category::all();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(UpdateProductRequest $request, int $id): RedirectResponse
    {
        $product = $this->productRepo->find($id);
        if (!$product) {
            abort(404);
        }

        $data = $request->validated();

        if ($request->hasFile('image')) {
            // Delete old image
            if ($product->image && File::exists(public_path($product->image))) {
                File::delete(public_path($product->image));
            }

            $image = $request->file('image');
            $filename = time() . '_' . Str::slug($data['name']) . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('uploads/products'), $filename);
            $data['image'] = 'uploads/products/' . $filename;
        }

        // Keep stock as is in direct update, stock should only be mutated via stock adjustments
        unset($data['stock']);

        $this->productRepo->update($id, $data);

        return redirect()->route('admin.products.index')
            ->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $this->productRepo->delete($id);
        return redirect()->route('admin.products.index')
            ->with('success', 'Produk berhasil dihapus (Soft Delete).');
    }

    // Manual stock adjustments
    public function adjustStock(Request $request, int $id): RedirectResponse
    {
        $request->validate([
            'qty' => 'required|integer|min:1',
            'type' => 'required|in:in,out',
            'notes' => 'nullable|string|max:255',
        ]);

        $qty = intval($request->input('qty'));
        $type = $request->input('type');
        $notes = $request->input('notes');

        try {
            $this->stockService->adjustStock(
                $id,
                $qty,
                $type,
                'ADJUST',
                $notes ?? 'Penyesuaian stok manual',
                auth()->id()
            );

            return back()->with('success', 'Stok berhasil disesuaikan.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
