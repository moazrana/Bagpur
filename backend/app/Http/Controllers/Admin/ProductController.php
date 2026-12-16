<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $q = Product::with('images')->latest('id');
        if ($s = trim((string) $request->query('q'))) {
            $q->where(fn ($w) => $w->where('name', 'like', "%$s%")->orWhere('category', 'like', "%$s%"));
        }

        return response()->json($q->get()->map->toPublic());
    }

    public function show(Product $product)
    {
        return response()->json($product->load('images')->toPublic());
    }

    private function rules(): array
    {
        return [
            'name' => 'required|string|max:120',
            'category' => 'nullable|string|max:60',
            'line' => 'nullable|in:leather,local',
            'price' => 'required|integer|min:1|max:10000000',
            'compare_price' => 'nullable|integer|min:0|max:10000000',
            'stock' => 'required|integer|min:0|max:100000',
            'description' => 'nullable|string|max:3000',
            'materials' => 'nullable|string|max:250',
            'dimensions' => 'nullable|string|max:120',
            'colors' => 'nullable|array|max:12',
            'colors.*' => 'string|max:40',
            'features' => 'nullable|array|max:15',
            'features.*' => 'string|max:200',
            'art' => 'nullable|in:satchel,tote,backpack,crossbody,duffel,clutch',
            'tone' => ['nullable', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'pattern' => 'nullable|in:ralli,ajrak,truck,jute,kilim',
            'is_featured' => 'boolean',
            'is_premium' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    private function clean(array $d): array
    {
        $d['category'] = trim($d['category'] ?? '') ?: 'Other';
        $d['compare_price'] = (int) ($d['compare_price'] ?? 0);
        if ($d['compare_price'] <= $d['price']) {
            $d['compare_price'] = 0;
        }
        $d['colors'] = array_values(array_filter(array_map('trim', $d['colors'] ?? [])));
        $d['features'] = array_values(array_filter(array_map('trim', $d['features'] ?? [])));
        $d['art'] = $d['art'] ?? 'satchel';
        $d['tone'] = $d['tone'] ?? '#8a4a26';
        $d['line'] = $d['line'] ?? 'leather';
        $d['pattern'] = $d['pattern'] ?? '';

        return $d;
    }

    public function store(Request $request)
    {
        $d = $this->clean($request->validate($this->rules()));
        $d['slug'] = Product::uniqueSlug($d['name']);
        $p = Product::create($d);

        return response()->json($p->load('images')->toPublic(), 201);
    }

    public function update(Request $request, Product $product)
    {
        $d = $this->clean($request->validate($this->rules()));
        if ($d['name'] !== $product->name) {
            $d['slug'] = Product::uniqueSlug($d['name'], $product->id);
        }
        $product->update($d);

        return response()->json($product->load('images')->toPublic());
    }

    public function destroy(Product $product)
    {
        foreach ($product->images as $img) {
            Storage::disk('public')->delete($img->path);
        }
        $product->delete();

        return response()->json(['ok' => true]);
    }

    public function uploadImages(Request $request, Product $product)
    {
        $request->validate(['images' => 'required|array|max:10', 'images.*' => 'image|mimes:jpg,jpeg,png,webp|max:8192']);
        $sort = (int) $product->images()->max('sort');
        foreach ($request->file('images') as $file) {
            $product->images()->create(['path' => $file->store('products', 'public'), 'sort' => ++$sort]);
        }

        return response()->json($product->load('images')->toPublic());
    }

    public function deleteImage(Product $product, ProductImage $image)
    {
        abort_unless($image->product_id === $product->id, 404);
        Storage::disk('public')->delete($image->path);
        $image->delete();

        return response()->json($product->load('images')->toPublic());
    }

    public function coverImage(Product $product, ProductImage $image)
    {
        abort_unless($image->product_id === $product->id, 404);
        $product->images()->where('id', '!=', $image->id)->increment('sort');
        $image->update(['sort' => 0]);
        $product->images()->orderBy('sort')->get()->each(fn ($img, $i) => $img->update(['sort' => $i]));

        return response()->json($product->load('images')->toPublic());
    }
}
