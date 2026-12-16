<?php

namespace Database\Seeders;

use App\Models\Product;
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

        if (Product::exists()) {
            return;
        }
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
                'is_featured' => $featured, 'is_premium' => $premium, 'is_active' => true,
            ]);
        }
    }
}
