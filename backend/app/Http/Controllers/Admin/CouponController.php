<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CouponController extends Controller
{
    public function index()
    {
        return response()->json(Coupon::latest('id')->get());
    }

    private function data(Request $request, ?Coupon $c = null): array
    {
        $request->merge(['code' => strtoupper(trim((string) $request->input('code')))]);
        $d = $request->validate([
            'code' => ['required', 'alpha_dash', 'max:40', Rule::unique('coupons', 'code')->ignore($c?->id)],
            'type' => 'required|in:percent,fixed',
            'value' => 'required|integer|min:1|max:10000000',
            'min_subtotal' => 'nullable|integer|min:0',
            'max_uses' => 'nullable|integer|min:1',
            'expires_at' => 'nullable|date',
            'is_active' => 'boolean',
        ]);
        if ($d['type'] === 'percent' && $d['value'] > 100) {
            abort(response()->json(['message' => 'A percent discount cannot be more than 100.', 'errors' => ['value' => ['Max 100%']]], 422));
        }
        $d['min_subtotal'] = (int) ($d['min_subtotal'] ?? 0);

        return $d;
    }

    public function store(Request $request)
    {
        return response()->json(Coupon::create($this->data($request)), 201);
    }

    public function update(Request $request, Coupon $coupon)
    {
        $coupon->update($this->data($request, $coupon));

        return response()->json($coupon);
    }

    public function destroy(Coupon $coupon)
    {
        $coupon->delete();

        return response()->json(['ok' => true]);
    }
}
