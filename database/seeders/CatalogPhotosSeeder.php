<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Support\CatalogPhotos;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CatalogPhotosSeeder extends Seeder
{
    public function run(): void
    {
        // Only replace the original demo placeholders; preserve uploaded photographs.
        DB::transaction(function () {
            foreach (Category::where('image', 'like', '%picsum.photos/%')->get() as $category) {
                $category->update(['image' => CatalogPhotos::forCategory($category->name)]);
            }
            foreach (Product::with(['category', 'images'])->get() as $product) {
                $image = CatalogPhotos::forCategory($product->category->name, $product->id);
                if (str_contains($product->image ?? '', 'picsum.photos/')) {
                    $product->update(['image' => $image]);
                }
                foreach ($product->images as $galleryImage) {
                    if (str_contains($galleryImage->path, 'picsum.photos/')) {
                        $galleryImage->update(['path' => $product->image]);
                    }
                }
            }

            // Give the demo homepage a balanced edit of bags, abayas and bean bags.
            $demoProducts = Product::where('image', 'like', '/media/catalog/%');
            $demoProducts->update(['is_new_arrival' => false]);
            foreach (['Tote Bags', 'Shoulder Bags', 'Abayas', 'Room Decor'] as $name) {
                $ids = Product::where('image', 'like', '/media/catalog/%')
                    ->whereHas('category', fn ($query) => $query->where('name', $name))
                    ->orderBy('id')->limit(2)->pluck('id');
                Product::whereIn('id', $ids)->update(['is_new_arrival' => true]);
            }
        });
    }
}
