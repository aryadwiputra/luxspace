<?php

namespace App\Http\Controllers;

use App\Enums\OrderStatus;
use App\Models\Product;
use Illuminate\Http\Request;
use Midtrans\Config;
use Midtrans\Snap;

class FrontendController extends Controller
{
    public function index()
    {
        $products = Product::with('galleries')->latest()->get();

        return view('pages.frontend.index', compact('products'));
    }

    public function details(string $slug)
    {
        $product = Product::with('galleries')->where('slug', $slug)->firstOrFail();
        $recommendations = Product::with('galleries')
            ->where('id', '!=', $product->id)
            ->inRandomOrder()
            ->limit(4)
            ->get();

        return view('pages.frontend.details', compact('product', 'recommendations'));
    }

    public function cart()
    {
        $carts = auth()->user()->carts()->with('product.galleries')->get();

        return view('pages.frontend.cart', compact('carts'));
    }

    public function cartAdd($id)
    {
        $user = auth()->user();

        $user->carts()->firstOrCreate(['product_id' => $id]);

        return redirect()->route('cart');
    }

    public function cartDelete($id)
    {
        auth()->user()->carts()->where('id', $id)->delete();

        return redirect()->route('cart');
    }

    public function checkout(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email'],
            'address' => ['required', 'string'],
            'phone' => ['required', 'string', 'max:50'],
            'courier' => ['required', 'string'],
            'payment' => ['required', 'string'],
        ]);

        $user = auth()->user();
        $carts = $user->carts()->with('product')->get();

        if ($carts->isEmpty()) {
            return redirect()->route('cart');
        }

        $totalPrice = $carts->sum(fn ($c) => $c->product->price);

        $transaction = $user->transactions()->create([
            'order_id' => 'LX-'.now()->timestamp,
            'name' => $request->name,
            'email' => $request->email,
            'address' => $request->address,
            'phone' => $request->phone,
            'courier' => $request->courier,
            'payment_method' => $request->payment,
            'total_price' => $totalPrice,
            'status' => OrderStatus::PENDING,
        ]);

        foreach ($carts as $cart) {
            $transaction->items()->create([
                'product_id' => $cart->product_id,
                'price' => $cart->product->price,
                'quantity' => 1,
            ]);
        }

        $user->carts()->delete();

        Config::$serverKey = config('services.midtrans.serverKey');
        Config::$isProduction = config('services.midtrans.isProduction');
        Config::$isSanitized = config('services.midtrans.isSanitized');
        Config::$is3ds = config('services.midtrans.is3ds');

        $payload = [
            'transaction_details' => [
                'order_id' => $transaction->order_id,
                'gross_amount' => (int) $totalPrice,
            ],
            'customer_details' => [
                'first_name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
            ],
            'enabled_payments' => ['gopay', 'bank_transfer'],
        ];

        try {
            $snapToken = Snap::getSnapToken($payload);
            $transaction->update(['payment_url' => $snapToken]);

            return redirect('https://app.sandbox.midtrans.com/snap/v2/vtweb/'.$snapToken);
        } catch (\Exception $e) {
            return back()->with('error', 'Payment gateway error. Please try again.');
        }
    }

    public function success()
    {
        return view('pages.frontend.success');
    }
}
