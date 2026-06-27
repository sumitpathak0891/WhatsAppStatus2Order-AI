<?php

namespace App\Services;

use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class ProductService
{
    private ImageManager $imageManager;

    public function __construct(private readonly SettingService $settings)
    {
        $this->imageManager = new ImageManager(new Driver());
    }

    public function generateSlug(string $name, ?int $excludeId = null): string
    {
        $base  = Str::slug($name) ?: 'product';
        $slug  = $base;
        $count = 1;

        while (
            Product::withTrashed()
                ->where('slug', $slug)
                ->when($excludeId, fn ($q) => $q->where('id', '!=', $excludeId))
                ->exists()
        ) {
            $slug = $base . '-' . $count++;
        }

        return $slug;
    }

    public function generatePublicToken(): string
    {
        do {
            $token = Str::random(12);
        } while (Product::withTrashed()->where('public_token', $token)->exists());

        return $token;
    }

    public function buildWhatsAppLink(Product $product): string
    {
        $phone = $this->settings->getString('whatsapp', 'business_number', '', $product->user_id);

        if (! $phone) {
            return '';
        }

        $phone = preg_replace('/[^0-9]/', '', $phone);

        // Ensure Indian country code
        if (! str_starts_with($phone, '91') || strlen($phone) < 12) {
            $phone = '91' . ltrim($phone, '0');
        }

        $publicUrl = route('product.show', $product->public_token ?? $product->slug);

        $msg  = "Hi! I want to order:\n\n";
        $msg .= "*{$product->name}*\n";
        $msg .= "Price: ₹{$product->price}";

        if ($product->sku) {
            $msg .= "\nSKU: {$product->sku}";
        }
        if ($product->color) {
            $msg .= "\nColor: {$product->color}";
        }
        if ($product->size) {
            $msg .= "\nSize: {$product->size}";
        }

        $msg .= "\n\nProduct Page: {$publicUrl}";

        return 'https://wa.me/' . $phone . '?text=' . rawurlencode($msg);
    }

    public function refreshWhatsAppLink(Product $product): void
    {
        $product->update(['whatsapp_link' => $this->buildWhatsAppLink($product)]);
    }

    public function uploadImage(UploadedFile $file, Product $product, int $sortOrder = 0): ProductImage
    {
        $dir      = "products/{$product->user_id}/{$product->id}";
        $thumbDir = "{$dir}/thumbs";
        $ext      = strtolower($file->getClientOriginalExtension() ?: 'jpg');
        $filename = (string) Str::uuid() . '.' . $ext;

        // Store original
        $path = $file->storeAs($dir, $filename, 'public');

        // Generate 400×400 thumbnail
        $thumbPath = null;

        try {
            $img       = $this->imageManager->read($file->getRealPath());
            $img->cover(400, 400);
            $thumbPath = "{$thumbDir}/thumb_{$filename}";
            Storage::disk('public')->put($thumbPath, (string) $img->toJpeg(85));
        } catch (\Throwable) {
            // Thumbnail generation failed — graceful fallback to original
            $thumbPath = null;
        }

        $isPrimary = ! $product->images()->exists();

        return $product->images()->create([
            'path'           => $path,
            'thumbnail_path' => $thumbPath,
            'original_name'  => $file->getClientOriginalName(),
            'mime_type'      => $file->getMimeType(),
            'size'           => $file->getSize(),
            'is_primary'     => $isPrimary,
            'sort_order'     => $sortOrder,
        ]);
    }

    public function deleteImage(ProductImage $image): void
    {
        $paths = array_filter([$image->path, $image->thumbnail_path]);
        Storage::disk('public')->delete($paths);

        $wasPrimary = $image->is_primary;
        $productId  = $image->product_id;

        $image->delete();

        // Promote next image if the deleted one was primary
        if ($wasPrimary) {
            ProductImage::where('product_id', $productId)
                ->orderBy('sort_order')
                ->first()
                ?->update(['is_primary' => true]);
        }
    }
}
