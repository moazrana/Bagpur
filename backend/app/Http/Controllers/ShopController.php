<?php

namespace App\Http\Controllers;

use App\Models\Coupon;
use App\Models\Product;
use App\Models\Setting;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function settings()
    {
        $s = Setting::all_();
        $s['categories'] = Product::where('is_active', true)->distinct()->orderBy('category')->pluck('category');

        return response()->json($s);
    }

    public function products(Request $request)
    {
        $q = Product::with('images')->where('is_active', true);
        if ($c = $request->query('category')) {
            $c === 'Premium' ? $q->where('is_premium', true) : $q->where('category', $c);
        }
        if (in_array($l = $request->query('line'), ['leather', 'local'], true)) {
            $q->where('line', $l);
        }
        if ($s = trim((string) $request->query('q'))) {
            $q->where(fn ($w) => $w->where('name', 'like', "%$s%")->orWhere('category', 'like', "%$s%")
                ->orWhere('description', 'like', "%$s%")->orWhere('materials', 'like', "%$s%")->orWhere('colors', 'like', "%$s%"));
        }
        if ($request->filled('min')) {
            $q->where('price', '>=', (int) $request->query('min'));
        }
        if ($request->filled('max')) {
            $q->where('price', '<=', (int) $request->query('max'));
        }
        if ($request->boolean('in_stock')) {
            $q->where('stock', '>', 0);
        }
        if ($request->boolean('featured')) {
            $q->where('is_featured', true);
        }
        match ($request->query('sort')) {
            'price_asc' => $q->orderBy('price'),
            'price_desc' => $q->orderByDesc('price'),
            'new' => $q->latest('id'),
            default => $q->orderByDesc('is_featured')->latest('id'),
        };
        $limit = min(100, max(1, (int) $request->query('limit', 60)));

        return response()->json($q->limit($limit)->get()->map->toPublic());
    }

    public function product(string $slug)
    {
        $p = Product::with('images')->where('is_active', true)->where('slug', $slug)->firstOrFail();
        $related = Product::with('images')->where('is_active', true)->where('id', '!=', $p->id)
            ->orderByRaw('line = ? desc', [$p->line])->orderByRaw('category = ? desc', [$p->category])->orderByDesc('is_featured')->limit(4)->get();

        return response()->json(['product' => $p->toPublic(), 'related' => $related->map->toPublic()]);
    }

    public function checkCoupon(Request $request)
    {
        $data = $request->validate(['code' => 'required|string|max:40', 'subtotal' => 'required|integer|min:0']);
        $coupon = Coupon::where('code', strtoupper(trim($data['code'])))->first();
        if (! $coupon) {
            return response()->json(['message' => 'That code is not valid.'], 422);
        }
        [$discount, $error] = $coupon->evaluate($data['subtotal']);
        if ($error) {
            return response()->json(['message' => $error], 422);
        }

        return response()->json(['code' => $coupon->code, 'discount' => $discount, 'type' => $coupon->type, 'value' => $coupon->value]);
    }
}
