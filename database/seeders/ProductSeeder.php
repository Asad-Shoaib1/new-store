<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $colors = [
            'Black', 'Tan', 'Beige', 'Camel', 'Blush Pink', 'Olive Green',
            'Charcoal Grey', 'Ivory', 'Maroon', 'Navy Blue', 'Mustard', 'Dusty Rose',
        ];

        $materials = [
            'Leather', 'Suede', 'Canvas', 'Quilted', 'Embossed', 'Woven', 'Velvet',
        ];

        // [singular label, price range, sku prefix]
        $leafMeta = [
            'Tote Bags' => ['Tote Bag', 3500, 8500, 'TB'],
            'Top Handle Bags' => ['Top Handle Bag', 4000, 9500, 'THB'],
            'Crossbody Bags' => ['Crossbody Bag', 2500, 6500, 'CB'],
            'Shoulder Bags' => ['Shoulder Bag', 3000, 7500, 'SB'],
            'Laptop Bags' => ['Laptop Bag', 4500, 10000, 'LB'],
            'Luxury Handbags' => ['Luxury Handbag', 8000, 18000, 'LH'],
            'Backpacks' => ['Backpack', 3000, 7000, 'BP'],
            'Cosmetic Bags' => ['Cosmetic Bag', 1200, 3200, 'CM'],
            'Abayas' => ['Abaya', 4500, 12000, 'AB'],
            'Maxi Dresses' => ['Maxi Dress', 3500, 9000, 'MD'],
            'Western Dresses' => ['Western Dress', 3000, 8000, 'WD'],
            'Cardigans' => ['Cardigan', 2500, 5500, 'CG'],
            'Straps' => ['Bag Strap', 900, 2500, 'ST'],
            'Jewelry' => ['Jewelry Set', 800, 3500, 'JW'],
            'Room Decor' => ['Room Decor Piece', 1200, 4000, 'RD'],
            'Gloves' => ['Pair of Gloves', 700, 1800, 'GL'],
            'Glasses' => ['Sunglasses', 1500, 4500, 'GS'],
            'Footwear' => ['Pair of Shoes', 2500, 6500, 'FW'],
        ];

        $sku = 1;

        foreach ($leafMeta as $categoryName => [$label, $min, $max, $prefix]) {
            $category = Category::where('name', $categoryName)->firstOrFail();

            $count = random_int(2, 3);

            for ($i = 0; $i < $count; $i++) {
                $color = $colors[array_rand($colors)];
                $material = $materials[array_rand($materials)];
                $name = "{$color} {$material} {$label}";
                $slug = Str::slug($name).'-'.$sku;
                $price = random_int((int) round($min / 50), (int) round($max / 50)) * 50;

                $onSale = random_int(1, 100) <= 40;
                $salePrice = $onSale
                    ? (int) round(($price * (1 - random_int(10, 40) / 100)) / 50) * 50
                    : null;

                $product = Product::create([
                    'category_id' => $category->id,
                    'name' => $name,
                    'slug' => $slug,
                    'description' => "A beautifully crafted {$material} {$label} in {$color}, made for everyday elegance and durability. Part of our ".$categoryName.' collection.',
                    'sku' => $prefix.'-'.str_pad((string) $sku, 4, '0', STR_PAD_LEFT),
                    'price' => $price,
                    'sale_price' => $salePrice,
                    'stock' => random_int(0, 60),
                    'image' => \App\Support\CatalogPhotos::forCategory($categoryName, $i),
                    'is_featured' => random_int(1, 100) <= 20,
                    'is_new_arrival' => random_int(1, 100) <= 25,
                ]);

                foreach (range(1, 3) as $img) {
                    $product->images()->create([
                        'path' => $product->image,
                        'sort_order' => $img,
                    ]);
                }

                $sku++;
            }
        }
    }
}
