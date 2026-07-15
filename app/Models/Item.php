<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    protected $table = 'items';

    public $timestamps = false;

    protected $fillable = [
        'item_code',
        'category_id',
        'name',
        'description',
        'original_quantity',
        'quantity',
        'status',
        'image_url',
        'image_urls',
    ];

    protected $casts = [
        'image_urls' => 'array',
    ];

    protected $appends = [
        'display_image',
        'display_images',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function getDisplayImageAttribute(): string
    {
        return $this->display_images[0] ?? '';
    }

    public function getDisplayImagesAttribute(): array
    {
        $images = $this->image_urls ?? [];

        if (is_string($images)) {
            $decodedImages = json_decode($images, true);
            $images = is_array($decodedImages) ? $decodedImages : [];
        }

        if (!is_array($images)) {
            $images = [];
        }

        if (count($images) === 0 && $this->image_url) {
            $images[] = $this->image_url;
        }

        return array_values(array_filter(array_map(
            fn ($image) => $this->normalizeImageUrl($image),
            $images
        )));
    }

    private function normalizeImageUrl($image): string
    {
        $path = trim((string) $image);

        if ($path === '') {
            return '';
        }

        $path = str_replace('\\', '/', $path);

        if (str_starts_with($path, 'data:image/')) {
            return $path;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        if (str_starts_with($path, '//')) {
            return 'https:' . $path;
        }

        $path = ltrim($path, '/');

        if (str_starts_with($path, 'public/')) {
            $path = substr($path, 7);
        }

        if (str_starts_with($path, 'storage/') || str_starts_with($path, 'uploads/')) {
            return asset($path);
        }

        if (str_starts_with($path, 'items/')) {
            return app(\App\Services\SupabaseStorage::class)->publicUrl('item-images', $path);
        }

        return asset('uploads/items/' . basename($path));
    }
}
