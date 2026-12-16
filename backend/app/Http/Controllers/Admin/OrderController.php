<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $q = Order::with('items')->latest('id');
        if (($s = $request->query('status')) && in_array($s, Order::STATUSES, true)) {
            $q->where('status', $s);
        }
        if ($t = trim((string) $request->query('q'))) {
            $q->where(fn ($w) => $w->where('number', 'like', "%$t%")->orWhere('customer_name', 'like', "%$t%")
                ->orWhere('phone', 'like', "%$t%")->orWhere('city', 'like', "%$t%"));
        }
        $page = $q->paginate(25);

        return response()->json([
            'data' => collect($page->items())->map->toPublic(true),
            'total' => $page->total(),
            'page' => $page->currentPage(),
            'last_page' => $page->lastPage(),
            'counts' => Order::selectRaw('status, count(*) as n')->groupBy('status')->pluck('n', 'status'),
        ]);
    }

    public function show(Order $order)
    {
        return response()->json($order->load('items')->toPublic(true));
    }

    public function update(Request $request, Order $order)
    {
        $data = $request->validate([
            'status' => 'sometimes|in:'.implode(',', Order::STATUSES),
            'payment_status' => 'sometimes|in:unpaid,paid',
            'admin_note' => 'sometimes|nullable|string|max:500',
        ]);

        DB::transaction(function () use ($order, $data) {
            $order = Order::with('items')->lockForUpdate()->find($order->id);
            $from = $order->status;
            $to = $data['status'] ?? $from;
            if ($from !== 'cancelled' && $to === 'cancelled') {
                foreach ($order->items as $i) {
                    if ($i->product_id) {
                        Product::where('id', $i->product_id)->increment('stock', $i->qty);
                    }
                }
            } elseif ($from === 'cancelled' && $to !== 'cancelled') {
                foreach ($order->items as $i) {
                    $p = $i->product_id ? Product::lockForUpdate()->find($i->product_id) : null;
                    if ($p && $p->stock < $i->qty) {
                        throw ValidationException::withMessages(['status' => "Not enough stock of {$p->name} to restore this order."]);
                    }
                    $p?->decrement('stock', $i->qty);
                }
            }
            if ($to === 'delivered' && ! array_key_exists('payment_status', $data)) {
                $data['payment_status'] = 'paid';
            }
            $order->update($data);
        });

        return response()->json($order->fresh('items')->toPublic(true));
    }
}
