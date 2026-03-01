<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class ProductController extends Controller
{

    public function index(Request $request): View
    {
        $query = Product::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('product_name', 'like', "%$search%")
                  ->orWhere('code', 'like', "%$search%")
                  ->orWhere('brand', 'like', "%$search%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->sort === 'price_asc') {
            $query->orderBy('selling_price', 'asc');
        } elseif ($request->sort === 'price_desc') {
            $query->orderBy('selling_price', 'desc');
        } else {
            $query->latest();
        }

        if ($request->filled('brand')) {
            $query->where('brand', $request->brand);
        }

        $brands = Product::select('brand')->distinct()->pluck('brand');

        $products = $query->paginate(10)->withQueryString();

        return view('pages.admin.products.index', compact('products', 'brands'));
    }

    public function create(): View
    {
        return view('pages.admin.products.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code'            => 'required|string|max:50|unique:products,code',
            'brand'           => 'required|string|max:100',
            'product_name'    => 'required|string|max:150',
            'category'        => 'required|string|max:100',
            'type'            => 'required|string|max:50',
            'provider_price'  => 'required|integer|min:0',
            'profit'          => 'required|integer|min:0',
            'selling_price'   => 'required|integer|min:0',
            'description'     => 'nullable|string',
            'provider_name'   => 'required|string|max:100',
            'status'          => 'required|in:active,inactive',
        ]);

        Product::create($validated);

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(Product $product)
    {
        return view('pages.admin.products.edit', compact('product'));
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'code'            => 'required|string|max:50|unique:products,code,' . $product->id,
            'brand'           => 'required|string|max:100',
            'product_name'    => 'required|string|max:150',
            'category'        => 'required|string|max:100',
            'type'            => 'required|string|max:50',
            'provider_price'  => 'required|integer|min:0',
            'profit'          => 'required|integer|min:0',
            'selling_price'   => 'required|integer|min:0',
            'description'     => 'nullable|string',
            'provider_name'   => 'required|string|max:100',
            'status'          => 'required|in:active,inactive',
        ]);

        $product->update($validated);

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $product->delete();

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Produk berhasil dihapus.');
    }
}