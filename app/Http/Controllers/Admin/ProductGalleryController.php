<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProductGalleryRequest;
use App\Models\Product;
use App\Models\ProductGallery;
use Illuminate\Support\Facades\Storage;

class ProductGalleryController extends Controller
{
    public function index(Product $product)
    {
        $galleries = $product->galleries()->latest()->get();

        return view('pages.dashboard.gallery.index', compact('product', 'galleries'));
    }

    public function create(Product $product)
    {
        return view('pages.dashboard.gallery.create', compact('product'));
    }

    public function store(ProductGalleryRequest $request, Product $product)
    {
        foreach ($request->file('files') as $file) {
            $path = $file->store('gallery', 'public');
            $product->galleries()->create(['url' => $path]);
        }

        return redirect()->route('dashboard.product.gallery.index', $product)->with('success', 'Photos uploaded.');
    }

    public function destroy(ProductGallery $gallery)
    {
        $productId = $gallery->product_id;
        Storage::disk('public')->delete($gallery->url);
        $gallery->delete();

        return redirect()->route('dashboard.product.gallery.index', $productId)->with('success', 'Photo deleted.');
    }
}
