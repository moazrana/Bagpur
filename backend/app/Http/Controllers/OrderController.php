<?php

namespace App\Http\Controllers;

use App\Models\Coupon;
use App\Models\Order;
use App\Models\Product;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'customer_name' => 'required|string|max:100',
            'phone' => ['required', 'string', 'max:25', 'regex:/^[0-9+\-\s()]{7,25}$/'],
            'email' => 'nullable|email|max:150',
            'city' => 'required|string|max:80',
            'address' => 'required|string|max:400',
            'notes' => 'nullable|string|max:400',
            'payment_method' => 'required|in:cod',
            'coupon' => 'nullable|string|max:40',
            'items' => 'required|array|min:1|max:30',
            'items.*.product_id' => 'required|integer',
            'items.*.qty' => 'required|integer|min:1|max:20',
            'items.*.color' => 'nullable|string|max:60',
        ], [
            'phone.regex' => 'Please enter a valid phone number.',
        ]);

        $settings = Setting::all_();
        if (! $settings['cod_enabled']) {
            throw ValidationException::withMessages(['payment_method' => 'Cash on Delivery is not available right now.']);
        }

        $order = DB::transaction(function () use ($data, $settings, $request) {
            $ids = collect($data['items'])->pluck('product_id')->unique();
            $products = Product::whereIn('id', $ids)->where('is_active', true)->lockForUpdate()->get()->keyBy('id');

            $need = [];
            foreach ($data['items'] as $it) {
                $need[$it['product_id']] = ($need[$it['product_id']] ?? 0) + $it['qty'];
            }
            foreach ($need as $pid => $qty) {
                $p = $products->get($pid);
                if (! $p) {
                    throw ValidationException::withMessages(['items' => 'One of the bags in your cart is no longer available.']);
                }
                if ($p->stock < $qty) {
                    throw ValidationException::withMessages(['items' => $p->stock > 0
                        ? "Only {$p->stock} of {$p->name} left. Please lower the quantity."
                        : "{$p->name} just sold out. Please remove it from your cart."]);
                }
            }

            $lines = [];
            $subtotal = 0;
            foreach ($data['items'] as $it) {
                $p = $products[$it['product_id']];
                $color = isset($it['color']) && in_array($it['color'], $p->colors ?? [], true) ? $it['color'] : null;
                $line = $p->price * $it['qty'];
                $subtotal += $line;
                $lines[] = ['product_id' => $p->id, 'name' => $p->name, 'color' => $color, 'price' => $p->price, 'qty' => $it['qty'], 'line_total' => $line];
            }

            $discount = 0;
            $code = null;
            if (! empty($data['coupon'])) {
                $coupon = Coupon::where('code', strtoupper(trim($data['coupon'])))->lockForUpdate()->first();
                if (! $coupon) {
                    throw ValidationException::withMessages(['coupon' => 'That discount code is not valid.']);
                }
                [$discount, $err] = $coupon->evaluate($subtotal);
                if ($err) {
                    throw ValidationException::withMessages(['coupon' => $err]);
                }
                $coupon->increment('used');
                $code = $coupon->code;
            }

            $after = $subtotal - $discount;
            $free = (int) $settings['free_shipping_over'];
            $shipping = ($free > 0 && $after >= $free) ? 0 : (int) $settings['shipping_fee'];

            $order = Order::create([
                'number' => $this->newNumber(),
                'status' => 'pending',
                'customer_name' => trim($data['customer_name']),
                'phone' => trim($data['phone']),
                'email' => $data['email'] ?? null,
                'city' => trim($data['city']),
                'address' => trim($data['address']),
                'notes' => $data['notes'] ?? null,
                'payment_method' => 'cod',
                'payment_status' => 'unpaid',
                'subtotal' => $subtotal,
                'discount' => $discount,
                'shipping_fee' => $shipping,
                'total' => $after + $shipping,
                'coupon_code' => $code,
                'ip' => $request->ip(),
            ]);
            $order->items()->createMany($lines);
            foreach ($need as $pid => $qty) {
                $products[$pid]->decrement('stock', $qty);
            }

            return $order;
        });

        return response()->json($order->load('items')->toPublic(), 201);
    }

    public function track(Request $request)
    {
        $data = $request->validate(['number' => 'required|string|max:20', 'phone' => 'required|string|max:25']);
        $order = Order::with('items')->where('number', strtoupper(trim($data['number'])))->first();
        $digits = fn ($s) => substr(preg_replace('/\D/', '', $s), -10);
        if (! $order || $digits($order->phone) !== $digits($data['phone'])) {
            return response()->json(['message' => 'We could not find an order with that number and phone.'], 404);
        }

        return response()->json($order->toPublic());
    }

    private function newNumber(): string
    {
        do {
            $n = 'BP-'.now()->format('ymd').'-'.strtoupper(substr(bin2hex(random_bytes(3)), 0, 4));
        } while (Order::where('number', $n)->exists());

        return $n;
    }
}
