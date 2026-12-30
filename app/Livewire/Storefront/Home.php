<?php

namespace App\Livewire\Storefront;

use App\Models\Category;
use App\Models\Product;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.storefront')]
#[Title('Vellora — Bags, Clothing & Accessories')]
class Home extends Component
{
    public function render()
    {
        $bagsCategory = Category::query()
            ->whereNull('parent_id')
            ->where('name', 'Bags')
            ->first();

        $bagCategoryIds = $bagsCategory
            ? Category::query()
                ->where('parent_id', $bagsCategory->id)
                ->pluck('id')
                ->push($bagsCategory->id)
            : collect();

        return view('livewire.storefront.home', [
            'hero' => \App\Models\HeroSetting::find(1),
            'topCategories' => Category::whereNull('parent_id')->orderBy('sort_order')->get(),
            'bagsCategory' => $bagsCategory,
            'railBags' => $bagCategoryIds->isEmpty()
                ? collect()
                : Product::with('category')
                    ->whereIn('category_id', $bagCategoryIds)
                    ->where('stock', '>', 0)
                    ->latest()
                    ->take(5)
                    ->get(),
            'newArrivals' => Product::with('category')
                ->where('is_new_arrival', true)
                ->latest()
                ->take(8)
                ->get(),
            'featuredProducts' => Product::with('category')
                ->where('is_featured', true)
                ->latest()
                ->take(8)
                ->get(),
        ]);
    }
}
