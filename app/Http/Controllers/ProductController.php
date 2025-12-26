<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::latest()->get();
        $orders = Order::with(['user:id,name,email', 'product:id,name'])
            ->latest()
            ->get();
        return view('dashboard', compact('products', 'orders'));
    }

    public function show(Product $product)
    {
        return view('product-detail', compact('product'));
    }

    public function checkout(Product $product)
    {
        if ($product->status === 'soldout') {
            return redirect()
                ->route('products.show', $product)
                ->with('status', 'Produk sudah soldout dan tidak dapat di-checkout.');
        }
        return view('checkout', compact('product'));
    }

    public function payment(Request $request, Product $product)
    {
        if ($product->status === 'soldout') {
            return redirect()
                ->route('products.show', $product)
                ->with('status', 'Produk sudah soldout dan tidak dapat diproses.');
        }
        $method = $request->query('method', 'ewallet');
        return view('payment', compact('product', 'method'));
    }

    public function paymentDone(Request $request, Product $product)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        if ($product->status !== 'soldout') {
            Order::create([
                'user_id' => auth()->id(),
                'product_id' => $product->id,
                'quantity' => 1,
                'status' => 'paid',
            ]);
            $product->update(['status' => 'soldout']);
        }

        return view('payment-done', compact('product'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'brand' => ['nullable', 'string', 'max:255'],
            'type' => ['nullable', 'string', 'max:255'],
            'year' => ['nullable', 'integer', 'min:1900', 'max:'.date('Y')+1],
            'price' => ['nullable', 'numeric', 'min:0'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
            'description' => ['nullable', 'string'],
        ]);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('products', 'public');
            $data['image_url'] = 'storage/'.$path;
        }

        $data['status'] = 'ready';

        Product::create($data);

        return back()->with('status', 'Produk berhasil ditambahkan');
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'brand' => ['nullable', 'string', 'max:255'],
            'type' => ['nullable', 'string', 'max:255'],
            'year' => ['nullable', 'integer', 'min:1900', 'max:'.date('Y')+1],
            'price' => ['nullable', 'numeric', 'min:0'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
            'description' => ['nullable', 'string'],
        ]);

        if ($request->hasFile('image')) {
            if ($product->image_url && str_starts_with($product->image_url, 'storage/')) {
                Storage::disk('public')->delete(str_replace('storage/', '', $product->image_url));
            }
            $path = $request->file('image')->store('products', 'public');
            $data['image_url'] = 'storage/'.$path;
        }

        $product->update($data);

        return back()->with('status', 'Produk diperbarui');
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return back()->with('status', 'Produk dihapus');
    }
}
