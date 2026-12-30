<?php

namespace App\Livewire\Admin;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.admin', ['title' => 'Products'])]
class Products extends Component
{
    use WithPagination;

    public string $search = '';

    public bool $showModal = false;

    public ?int $editingId = null;

    public ?int $category_id = null;

    public string $name = '';

    public string $slug = '';

    public string $description = '';

    public string $sku = '';

    public ?int $price = null;

    public ?int $sale_price = null;

    public int $stock = 0;

    public string $image = '';

    public string $extra_images = '';

    public bool $is_featured = false;

    public bool $is_new_arrival = false;

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    protected function rules(): array
    {
        return [
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:190'],
            'slug' => ['required', 'string', 'max:190', 'alpha_dash', Rule::unique('products', 'slug')->ignore($this->editingId)],
            'description' => ['nullable', 'string'],
            'sku' => ['required', 'string', 'max:60', Rule::unique('products', 'sku')->ignore($this->editingId)],
            'price' => ['required', 'integer', 'min:0'],
            'sale_price' => ['nullable', 'integer', 'min:0', 'lt:price'],
            'stock' => ['required', 'integer', 'min:0'],
            'image' => ['required', new \App\Rules\StoreImageUrl, 'max:500'],
            'extra_images' => ['nullable', 'string'],
            'is_featured' => ['boolean'],
            'is_new_arrival' => ['boolean'],
        ];
    }

    public function updatedName(): void
    {
        if (! $this->editingId) {
            $this->slug = Str::slug($this->name);
        }
    }

    public function openCreate(): void
    {
        $this->resetForm();
        $this->showModal = true;
    }

    public function openEdit(Product $product): void
    {
        $this->resetForm();

        $this->editingId = $product->id;
        $this->category_id = $product->category_id;
        $this->name = $product->name;
        $this->slug = $product->slug;
        $this->description = (string) $product->description;
        $this->sku = $product->sku;
        $this->price = $product->price;
        $this->sale_price = $product->sale_price;
        $this->stock = $product->stock;
        $this->image = $product->image ?? '';
        $this->extra_images = $product->images->pluck('path')->implode("\n");
        $this->is_featured = $product->is_featured;
        $this->is_new_arrival = $product->is_new_arrival;

        $this->showModal = true;
    }

    public function save(): void
    {
        $validated = $this->validate();

        $productData = collect($validated)->except('extra_images')->all();

        $product = $this->editingId
            ? tap(Product::findOrFail($this->editingId))->update($productData)
            : Product::create($productData);

        $paths = collect(preg_split('/\r?\n/', $this->extra_images))
            ->map(fn ($line) => trim($line))
            ->filter();

        $product->images()->delete();

        foreach ($paths as $index => $path) {
            $product->images()->create(['path' => $path, 'sort_order' => $index]);
        }

        session()->flash('success', $this->editingId ? 'Product updated.' : 'Product created.');

        $this->showModal = false;
        $this->resetForm();
    }

    public function delete(Product $product): void
    {
        $product->delete();

        session()->flash('success', 'Product deleted.');
    }

    protected function resetForm(): void
    {
        $this->reset([
            'editingId', 'category_id', 'name', 'slug', 'description', 'sku',
            'price', 'sale_price', 'stock', 'image', 'extra_images',
            'is_featured', 'is_new_arrival',
        ]);
        $this->resetErrorBag();
    }

    public function render()
    {
        return view('livewire.admin.products', [
            'products' => Product::with('category')
                ->when($this->search, fn ($q) => $q->where(fn ($q) => $q
                    ->where('name', 'like', "%{$this->search}%")
                    ->orWhere('sku', 'like', "%{$this->search}%")
                ))
                ->latest()
                ->paginate(15),
            'categories' => Category::whereNotNull('parent_id')->orderBy('name')->get(),
        ]);
    }
}
