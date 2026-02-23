<?php

use App\Models\Category;
use App\Models\Product;
use Livewire\Component;
use Livewire\WithPagination;

new class extends Component
{
    use WithPagination;

    public string $search = '';
    public string $typeFilter = '';
    public string $categoryFilter = '';
    public bool $confirmingDelete = false;
    public int $deleteId = 0;

    public function updatingSearch(): void { $this->resetPage(); }
    public function updatingTypeFilter(): void { $this->resetPage(); }
    public function updatingCategoryFilter(): void { $this->resetPage(); }

    public function confirmDelete(int $id): void
    {
        $this->deleteId = $id;
        $this->confirmingDelete = true;
    }

    public function delete(): void
    {
        $this->authorize('delete product');
        Product::findOrFail($this->deleteId)->delete();
        $this->confirmingDelete = false;
        session()->flash('success', 'Product deleted.');
    }

    public function render()
    {
        $products = Product::with('category')
            ->when($this->search, fn($q) => $q->where('name', 'like', "%{$this->search}%")
                                              ->orWhere('sku', 'like', "%{$this->search}%"))
            ->when($this->typeFilter, fn($q) => $q->where('type', $this->typeFilter))
            ->when($this->categoryFilter, fn($q) => $q->where('category_id', $this->categoryFilter))
            ->latest()->paginate(20);

        $categories = Category::active()->orderBy('name')->get();
        return view('livewire.products.product-list', compact('products', 'categories'));
    }
};
?>
<div></div>
