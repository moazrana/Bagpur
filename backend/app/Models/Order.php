<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    public const STATUSES = ['pending', 'confirmed', 'shipped', 'delivered', 'cancelled'];

    protected $fillable = [
        'number', 'status', 'customer_name', 'phone', 'email', 'city', 'address', 'notes',
        'payment_method', 'payment_status', 'subtotal', 'discount', 'shipping_fee', 'total',
        'coupon_code', 'admin_note', 'ip',
    ];

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function toPublic(bool $admin = false): array
    {
        $data = [
            'number' => $this->number,
            'status' => $this->status,
            'customer_name' => $this->customer_name,
            'city' => $this->city,
            'payment_method' => $this->payment_method,
            'payment_status' => $this->payment_status,
            'subtotal' => $this->subtotal,
            'discount' => $this->discount,
            'shipping_fee' => $this->shipping_fee,
            'total' => $this->total,
            'coupon_code' => $this->coupon_code,
            'created_at' => $this->created_at?->toIso8601String(),
            'items' => $this->items->map(fn ($i) => [
                'product_id' => $i->product_id, 'name' => $i->name, 'color' => $i->color,
                'price' => $i->price, 'qty' => $i->qty, 'line_total' => $i->line_total,
            ])->values(),
        ];
        if ($admin) {
            $data += [
                'id' => $this->id,
                'phone' => $this->phone,
                'email' => $this->email,
                'address' => $this->address,
                'notes' => $this->notes,
                'admin_note' => $this->admin_note,
                'updated_at' => $this->updated_at?->toIso8601String(),
            ];
        }

        return $data;
    }
}
