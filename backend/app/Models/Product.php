<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Product extends Model
{
    public const LINES = ['leather', 'local'];

    public const PATTERNS = ['', 'ralli', 'ajrak', 'truck', 'jute', 'kilim'];

    protected $fillable = [
        'name', 'slug', 'category', 'line', 'price', 'compare_price', 'stock', 'description', 'materials',
        'dimensions', 'colors', 'features', 'art', 'tone', 'pattern', 'is_featured', 'is_premium', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'colors' => 'array',
            'features' => 'array',
            'is_featured' => 'boolean',
            'is_premium' => 'boolean',
            'is_active' => 'boolean',
            'price' => 'integer',
            'compare_price' => 'integer',
            'stock' => 'integer',
        ];
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort')->orderBy('id');
    }

    public static function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name) ?: 'bag';
        $slug = $base;
        $i = 2;
        while (static::where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = $base.'-'.$i++;
        }

        return $slug;
    }

    public function toPublic(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'category' => $this->category,
            'line' => $this->line ?: 'leather',
            'price' => $this->price,
            'compare_price' => $this->compare_price,
            'stock' => $this->stock,
            'description' => $this->description,
            'materials' => $this->materials,
            'dimensions' => $this->dimensions,
            'colors' => $this->colors ?? [],
            'features' => $this->features ?? [],
            'art' => $this->art,
            'tone' => $this->tone,
            'pattern' => $this->pattern ?: '',
            'is_featured' => $this->is_featured,
            'is_premium' => $this->is_premium,
            'is_active' => $this->is_active,
            'images' => $this->relationLoaded('images') ? $this->images->map(fn ($i) => ['id' => $i->id, 'url' => $i->url])->values() : [],
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
