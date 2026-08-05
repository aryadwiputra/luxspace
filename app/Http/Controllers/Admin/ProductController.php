<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProductRequest;
use App\Models\Product;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('galleries')->latest()->paginate(10);

        return view('pages.dashboard.product.index', compact('products'));
    }

    public function create()
    {
        return view('pages.dashboard.product.create');
    }

    public function store(ProductRequest $request)
    {
        Product::create([
            'name' => $request->name,
            'slug' => $this->uniqueSlug($request->name),
            'description' => $request->description,
            'price' => $request->price,
        ]);

        return redirect()->route('dashboard.product.index')->with('success', 'Product created.');
    }

    public function edit(Product $product)
    {
        return view('pages.dashboard.product.edit', ['item' => $product]);
    }

    public function update(ProductRequest $request, Product $product)
    {
        $product->update([
            'name' => $request->name,
            'slug' => $this->uniqueSlug($request->name, $product->id),
            'description' => $request->description,
            'price' => $request->price,
        ]);

        return redirect()->route('dashboard.product.index')->with('success', 'Product updated.');
    }

    public function destroy(Product $product)
    {
        $product->delete();

        return redirect()->route('dashboard.product.index')->with('success', 'Product deleted.');
    }

    private function uniqueSlug(string $name, ?int $excludeId = null): string
    {
        $slug = Str::slug($name);
        $query = Product::where('slug', $slug);
        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }

        if ($query->exists()) {
            $slug .= '-'.Str::random(6);
        }

        return $slug;
    }
}
