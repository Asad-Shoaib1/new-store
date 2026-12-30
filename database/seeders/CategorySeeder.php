<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tree = [
            'Bags' => [
                'Tote Bags', 'Top Handle Bags', 'Crossbody Bags', 'Shoulder Bags',
                'Laptop Bags', 'Luxury Handbags', 'Backpacks', 'Cosmetic Bags',
            ],
            "Women's Clothing" => [
                'Abayas', 'Maxi Dresses', 'Western Dresses', 'Cardigans',
            ],
            'Accessories' => [
                'Straps', 'Jewelry', 'Room Decor', 'Gloves', 'Glasses', 'Footwear',
            ],
        ];

        $topSort = 0;

        foreach ($tree as $parentName => $children) {
            $parent = Category::create([
                'name' => $parentName,
                'slug' => Str::slug($parentName),
                'image' => \App\Support\CatalogPhotos::forCategory($parentName),
                'sort_order' => $topSort++,
            ]);

            $childSort = 0;

            foreach ($children as $childName) {
                Category::create([
                    'parent_id' => $parent->id,
                    'name' => $childName,
                    'slug' => Str::slug($parentName.'-'.$childName),
                    'image' => \App\Support\CatalogPhotos::forCategory($childName),
                    'sort_order' => $childSort++,
                ]);
            }
        }
    }
}
