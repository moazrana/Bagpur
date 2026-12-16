<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $email = strtolower(env('ADMIN_EMAIL', 'admin@bagpur.pk'));
        if (! User::where('email', $email)->exists()) {
            User::create(['name' => 'BagPur admin', 'email' => $email, 'password' => env('ADMIN_PASSWORD') ?: bin2hex(random_bytes(8))]);
        }

        if (! Product::exists()) {
            $this->leather();
        }
        // Local bags were added later: add the samples once, even to a shop that already has products.
        if (! Setting::where('key', 'seeded_local')->exists()) {
            if (! Product::where('line', 'local')->exists()) {
                $this->local();
            }
            Setting::updateOrCreate(['key' => 'seeded_local'], ['value' => true]);
        }
    }

    private function leather(): void
    {
        $bags = [
            ['Heritage Satchel', 'Satchel', 18500, 22000, 4, 'A structured everyday satchel with twin buckle straps and a top handle.', 'Full-grain cowhide, brass buckles, cotton twill lining', '38 × 28 × 12 cm', ['Cognac', 'Dark brown', 'Black'], ['Fits a 14-inch laptop', 'Inner zip pocket and two slip pockets', 'Detachable shoulder strap'], 'satchel', '#9a4f22', true, false],
            ['Market Tote', 'Tote', 14500, 0, 8, 'An open, roomy tote that softens with use.', 'Vegetable-tanned leather, brass rivets', '42 × 34 × 14 cm', ['Tan', 'Chestnut'], ['Holds a laptop, water bottle and more', 'Magnetic snap closure', 'Inner phone pocket'], 'tote', '#c07a3e', true, false],
            ['Voyager Backpack', 'Backpack', 24000, 0, 3, 'A flap-top backpack for work and weekends.', 'Full-grain cowhide, brass buckles, canvas lining', '44 × 30 × 14 cm', ['Dark brown', 'Black'], ['Padded 15-inch laptop sleeve', 'Front pocket for keys and cards', 'Adjustable padded straps'], 'backpack', '#5a3020', false, true],
            ['City Crossbody', 'Crossbody', 9500, 11500, 10, 'Small, light and hands-free, sized for phone, wallet and keys.', 'Full-grain leather, brass twist lock', '24 × 17 × 7 cm', ['Burgundy', 'Tan', 'Black'], ['Adjustable long strap', 'Twist-lock flap', 'Card slots inside'], 'crossbody', '#6b1d26', false, false],
            ['Weekender Duffel', 'Travel', 32000, 0, 2, 'A carry-on sized duffel for two-night trips.', 'Thick full-grain cowhide, brass zip', '52 × 28 × 26 cm', ['Cognac', 'Dark brown'], ['Fits airline cabin limits', 'Shoe compartment at the end', 'Detachable shoulder strap'], 'duffel', '#8a4a26', true, true],
            ['Evening Clutch', 'Clutch', 6500, 0, 0, 'A slim envelope clutch for dinners and weddings.', 'Smooth calf leather, brass snap', '28 × 16 × 3 cm', ['Black', 'Oxblood'], ['Holds a phone, cards and lipstick', 'Hidden inner card slot'], 'clutch', '#2a1a16', false, false],
        ];
        foreach ($bags as $i => [$name, $cat, $price, $cmp, $stock, $desc, $mat, $dims, $colors, $feat, $art, $tone, $featured, $premium]) {
            Product::create([
                'name' => $name, 'slug' => Product::uniqueSlug($name), 'category' => $cat, 'price' => $price,
                'compare_price' => $cmp, 'stock' => $stock, 'description' => $desc, 'materials' => $mat,
                'dimensions' => $dims, 'colors' => $colors, 'features' => $feat, 'art' => $art, 'tone' => $tone,
                'line' => 'leather', 'is_featured' => $featured, 'is_premium' => $premium, 'is_active' => true,
            ]);
        }
    }

    private function local(): void
    {
        $bags = [
            ['Ralli Patchwork Tote', 'Tote', 3800, 4500, 9, 'A roomy everyday tote made from hand-stitched Sindhi ralli patchwork, finished with soft leather handles. No two are exactly alike.', 'Hand-stitched cotton ralli, leather handles, cotton lining', '40 × 32 × 12 cm', ['Red and indigo', 'Mustard and black'], ['Each piece is hand-stitched, so the pattern is one of a kind', 'Inner zip pocket for phone and keys', 'Folds flat for travel'], 'tote', '#b8322a', 'ralli', true],
            ['Ajrak Shoulder Bag', 'Shoulder bag', 2900, 0, 12, 'A light shoulder bag in block-printed ajrak cotton: deep indigo and madder red, the colours of Sindh.', 'Block-printed ajrak cotton, faux-suede base, magnetic snap', '36 × 28 × 10 cm', ['Indigo', 'Madder red'], ['Long shoulder strap', 'Fits a tablet and a water bottle', 'Two inner slip pockets'], 'tote', '#1f2f5a', 'ajrak', false],
            ['Truck Art Crossbody', 'Crossbody', 2400, 2800, 15, 'Hand-painted in the bright style of Pakistani truck art. Small, light and impossible to miss.', 'Hand-painted canvas, brass-tone lock, adjustable cotton strap', '24 × 17 × 7 cm', ['Teal', 'Yellow', 'Pink'], ['Hand-painted, so every bag is slightly different', 'Adjustable long strap', 'Card slots inside'], 'crossbody', '#0f6b5c', 'truck', true],
            ['Jute Market Shopper', 'Tote', 1800, 0, 20, 'A sturdy woven jute shopper for groceries, the beach and everything in between. Natural, strong and plastic-free.', 'Natural jute weave, cotton webbing handles, cotton lining', '44 × 36 × 16 cm', ['Natural', 'Natural with black'], ['Carries up to 10 kg', 'Wipe-clean inner lining', 'Eco-friendly, no plastic'], 'tote', '#b98b4e', 'jute', false],
            ['Kilim Weave Backpack', 'Backpack', 5500, 6200, 6, 'A flap-top backpack made from hand-woven kilim fabric, trimmed in leather. Warm colours, tough weave.', 'Hand-woven kilim fabric, leather trim, canvas lining', '42 × 30 × 13 cm', ['Rust', 'Deep red'], ['Padded 14-inch laptop sleeve', 'Leather flap with brass buckles', 'Padded adjustable straps'], 'backpack', '#7a2e2a', 'kilim', false],
            ['Ajrak Envelope Clutch', 'Clutch', 1600, 0, 14, 'A slim envelope clutch in ajrak block print. Perfect with a plain kurta or for a mehndi night.', 'Block-printed ajrak cotton, magnetic snap', '27 × 16 × 3 cm', ['Madder red', 'Indigo'], ['Holds a phone, cards and lipstick', 'Detachable wrist strap'], 'clutch', '#8e1b1b', 'ajrak', false],
        ];
        foreach ($bags as [$name, $cat, $price, $cmp, $stock, $desc, $mat, $dims, $colors, $feat, $art, $tone, $pattern, $featured]) {
            Product::create([
                'name' => $name, 'slug' => Product::uniqueSlug($name), 'category' => $cat, 'line' => 'local', 'price' => $price,
                'compare_price' => $cmp, 'stock' => $stock, 'description' => $desc, 'materials' => $mat,
                'dimensions' => $dims, 'colors' => $colors, 'features' => $feat, 'art' => $art, 'tone' => $tone, 'pattern' => $pattern,
                'is_featured' => $featured, 'is_premium' => false, 'is_active' => true,
            ]);
        }
    }
}
