<?php

use App\Models\Category;
use Livewire\Component;
use Livewire\WithPagination;

new class extends Component
{
    use WithPagination;

    public string $search = '';
    public bool $showModal = false;
    public bool $confirmingDelete = false;
    public int $deleteId = 0;

    // Form fields
    public int|null $editingId = null;
    public string $name = '';
    public string $description = '';
    public int|null $parent_id = null;
    public bool $is_active = true;

    public function rules(): array
    {
        return [
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'parent_id'   => 'nullable|exists:categories,id',
            'is_active'   => 'boolean',
        ];
    }

    public function updatingSearch(): void { $this->resetPage(); }

    public function openCreate(): void
    {
        $this->reset(['editingId','name','description','parent_id','is_active']);
        $this->is_active = true;
        $this->showModal = true;
    }

    public function openEdit(Category $category): void
    {
        $this->editingId   = $category->id;
        $this->name        = $category->name;
        $this->description = $category->description ?? '';
        $this->parent_id   = $category->parent_id;
        $this->is_active   = (bool) $category->is_active;
        $this->showModal   = true;
    }

    public function save(): void
    {
        $this->authorize('create category');
        $this->validate();
        $data = ['name' => $this->name, 'description' => $this->description,
                 'parent_id' => $this->parent_id, 'is_active' => $this->is_active,
                 'slug' => \Illuminate\Support\Str::slug($this->name)];

        if ($this->editingId) {
            Category::findOrFail($this->editingId)->update($data);
            session()->flash('success', 'Category updated.');
        } else {
            Category::create($data);
            session()->flash('success', 'Category created.');
        }
        $this->showModal = false;
        $this->reset(['editingId','name','description','parent_id','is_active']);
    }

    public function confirmDelete(int $id): void
    {
        $this->deleteId = $id;
        $this->confirmingDelete = true;
    }

    public function delete(): void
    {
        $this->authorize('create category');
        Category::findOrFail($this->deleteId)->delete();
        $this->confirmingDelete = false;
        session()->flash('success', 'Category deleted.');
    }

    public function render()
    {
        $categories = Category::with('parent')
            ->when($this->search, fn($q) => $q->where('name', 'like', "%{$this->search}%"))
            ->latest()->paginate(15);

        $parents = Category::active()->whereNull('parent_id')->orderBy('name')->get();
        return view('livewire.categories.category-list', compact('categories', 'parents'));
    }
};
?>
<div>
</div>
