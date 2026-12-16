<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    protected $fillable = ['code', 'type', 'value', 'min_subtotal', 'max_uses', 'used', 'expires_at', 'is_active'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean', 'expires_at' => 'date:Y-m-d', 'value' => 'integer', 'min_subtotal' => 'integer', 'max_uses' => 'integer', 'used' => 'integer'];
    }

    /** Returns [discount, error]. */
    public function evaluate(int $subtotal): array
    {
        if (! $this->is_active) {
            return [0, 'This code is not active.'];
        }
        if ($this->expires_at && $this->expires_at->endOfDay()->isPast()) {
            return [0, 'This code has expired.'];
        }
        if ($this->max_uses !== null && $this->used >= $this->max_uses) {
            return [0, 'This code has been fully used.'];
        }
        if ($subtotal < $this->min_subtotal) {
            return [0, 'Spend at least Rs '.number_format($this->min_subtotal).' to use this code.'];
        }
        $discount = $this->type === 'fixed' ? $this->value : (int) round($subtotal * min(100, $this->value) / 100);

        return [min($discount, $subtotal), null];
    }
}
