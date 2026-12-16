<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $primaryKey = 'key';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = ['key', 'value'];

    protected function casts(): array
    {
        return ['value' => 'json'];
    }

    public const DEFAULTS = [
        'shop_name' => 'BagPur',
        'currency' => 'Rs',
        'whatsapp' => '',
        'email' => '',
        'phone' => '',
        'instagram' => '',
        'facebook' => '',
        'address' => '',
        'hero_title' => 'Pure leather. Proudly local. Bags you will love to carry.',
        'hero_lead' => 'Full-grain leather bags cut and stitched by hand, and colourful local bags made by Pakistani artisans: ralli, ajrak, truck art, jute and kilim. Honest prices, Cash on Delivery.',
        'announcement' => 'Free delivery on orders over Rs 10,000 · Cash on Delivery all over Pakistan',
        'perks' => ['Cash on delivery', 'Nationwide delivery', '7-day easy exchange', 'Leather and local, handmade'],
        'story' => "Every BagPur leather bag starts as a single hide and ends with a hand-burnished edge. Our local bags come from artisans who stitch ralli, print ajrak and paint truck art the way their families always have. No shortcuts, and no fake leather pretending to be the real thing.",
        'shipping_fee' => 250,
        'free_shipping_over' => 10000,
        'cod_enabled' => true,
        'delivery_days' => '3 to 5 working days',
        'return_policy' => 'Exchange within 7 days of delivery if the bag is unused and in its original packaging.',
    ];

    public static function all_(): array
    {
        $stored = static::query()->get()->mapWithKeys(fn ($s) => [$s->key => $s->value])->all();
        $out = [];
        foreach (self::DEFAULTS as $k => $v) {
            $out[$k] = array_key_exists($k, $stored) && $stored[$k] !== null ? $stored[$k] : $v;
        }

        return $out;
    }
}
