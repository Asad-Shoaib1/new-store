<?php

namespace App\Livewire\Admin;

use App\Models\Category;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.admin', ['title' => 'Categories'])]
class Categories extends Component
{
    public bool $showModal = false;

    public ?int $editingId = null;

    public ?int $parent_id = null;

    public string $name = '';

    public string $slug = '';

    public string $image = '';

    public int $sort_order = 0;

    public function updatedName(): void
    {
        if (! $this->editingId) {
            $this->slug = Str::slug($this->name);
        }
    }

    protected function rules(): array
    {
        return [
            'parent_id' => ['nullable', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:190'],
            'slug' => ['required', 'string', 'max:190', 'alpha_dash', Rule::unique('categories', 'slug')->ignore($this->editingId)],
            'image' => ['nullable', new \App\Rules\StoreImageUrl, 'max:500'],
            'sort_order' => ['required', 'integer', 'min:0'],
        ];
    }

    public function openCreate(): void
    {
        $this->resetForm();
        $this->showModal = true;
    }

    public function openEdit(Category $category): void
    {
        $this->resetForm();

        $this->editingId = $category->id;
        $this->parent_id = $category->parent_id;
        $this->name = $category->name;
        $this->slug = $category->slug;
        $this->image = $category->image ?? '';
        $this->sort_order = $category->sort_order;

        $this->showModal = true;
    }

    public function save(): void
    {
        $validated = $this->validate();

        if ($this->editingId && (int) $validated['parent_id'] === $this->editingId) {
            $this->addError('parent_id', 'A category cannot be its own parent.');

            return;
        }

        if ($this->editingId) {
            tap(Category::findOrFail($this->editingId))->update($validated);
        } else {
            Category::create($validated);
        }

        session()->flash('success', $this->editingId ? 'Category updated.' : 'Category created.');

        $this->showModal = false;
        $this->resetForm();
    }

    public function delete(Category $category): void
    {
        if ($category->children()->exists() || $category->products()->exists()) {
            session()->flash('error', 'Cannot delete a category that has sub-categories or products.');

            return;
        }

        $category->delete();

        session()->flash('success', 'Category deleted.');
    }

    protected function resetForm(): void
    {
        $this->reset(['editingId', 'parent_id', 'name', 'slug', 'image', 'sort_order']);
        $this->resetErrorBag();
    }

    public function render()
    {
        return view('livewire.admin.categories', [
            'topCategories' => Category::whereNull('parent_id')->with('children')->orderBy('sort_order')->get(),
            'parentOptions' => Category::whereNull('parent_id')->orderBy('name')->get(),
        ]);
    }
}
