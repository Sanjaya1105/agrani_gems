<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    public function store(Request $request, Product $product): RedirectResponse
    {
        abort_unless($product->selling_type === 'fixed', 404);
        $data = $request->validate([
            'customer_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:40'],
            'address' => ['required', 'string', 'max:2000'],
            'quantity' => ['required', 'integer', 'min:1', 'max:1000000'],
        ]);
        DB::transaction(function () use ($product, $data): void {
            $lockedProduct = Product::whereKey($product->id)->lockForUpdate()->firstOrFail();
            if ($lockedProduct->selling_type !== 'fixed' || $lockedProduct->stock < $data['quantity']) {
                throw ValidationException::withMessages(['quantity' => 'The requested quantity is no longer available.']);
            }
            $lockedProduct->decrement('stock', $data['quantity']);
            DB::table('orders')->insert([...$data, 'product_id' => $lockedProduct->id, 'unit_price' => $lockedProduct->price, 'created_at' => now(), 'updated_at' => now()]);
        });

        return redirect()->route('products.show', $product)->with('success', 'Your order has been received. We will contact you to arrange payment.');
    }

    public function inquiry(Request $request, Product $product): RedirectResponse
    {
        abort_unless(in_array($product->selling_type, ['bidding', 'offer'], true), 404);
        abort_if($product->selling_type === 'bidding' && (! $product->bidding_ends_at || $product->bidding_ends_at->isPast()), 410);
        abort_if($product->stock < 1, 410);
        $data = $request->validate([
            'amount' => ['required', 'numeric', 'min:0.01', 'max:9999999999.99', 'decimal:0,2'],
            'currency' => $product->selling_type === 'bidding' ? ['required', Rule::in(['USD', 'LKR'])] : ['exclude'],
        ]);
        $currency = $product->selling_type === 'bidding' ? $data['currency'] : 'LKR';
        $message = 'Hello, I would like to '.($product->selling_type === 'bidding' ? 'bid' : 'make an offer').' of '.$currency.' '.$data['amount'].' for '.$product->name.'. '.route('products.show', $product);

        return redirect()->away('https://wa.me/'.config('services.whatsapp.number').'?text='.rawurlencode($message));
    }
}
