<?php

namespace App\Livewire\Storefront;

use App\Models\Category;
use App\Models\Product;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.storefront')]
class CategoryPage extends Component
{
    use WithPagination;

    public Category $category;

    #[Url(except: 'newest')]
    public string $sort = 'newest';

    public function mount(Category $category): void
    {
        $this->category = $category->load(['children', 'parent']);
    }

    public function updatedSort(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        $categoryIds = $this->category->children->isNotEmpty()
            ? $this->category->children->pluck('id')->all()
            : [$this->category->id];

        $query = Product::with('category')->whereIn('category_id', $categoryIds);

        match ($this->sort) {
            'price_asc' => $query->orderByRaw('COALESCE(sale_price, price) ASC'),
            'price_desc' => $query->orderByRaw('COALESCE(sale_price, price) DESC'),
            default => $query->latest(),
        };

        return view('livewire.storefront.category-page', [
            'products' => $query->paginate(12),
        ])->title($this->category->name.' — Vellora');
    }
}
