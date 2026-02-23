<?php

use App\Models\Supplier;
use Livewire\Component;
use Livewire\WithPagination;

new class extends Component
{
    use WithPagination;

    public string $search = '';
    public bool $showModal = false;
    public bool $confirmingDelete = false;
    public int $deleteId = 0;
    public ?int $editingId = null;

    public string $name = '';
    public string $contact_person = '';
    public string $email = '';
    public string $phone = '';
    public string $address = '';
    public bool $is_active = true;

    public function updatingSearch(): void { $this->resetPage(); }

    public function rules(): array
    {
        return [
            'name'           => 'required|string|max:255',
            'contact_person' => 'nullable|string|max:255',
            'email'          => 'nullable|email|max:255',
            'phone'          => 'nullable|string|max:50',
            'address'        => 'nullable|string',
            'is_active'      => 'boolean',
        ];
    }

    public function openCreate(): void
    {
        $this->reset(['editingId','name','contact_person','email','phone','address','is_active']);
        $this->is_active = true;
        $this->showModal = true;
    }

    public function openEdit(Supplier $supplier): void
    {
        $this->editingId      = $supplier->id;
        $this->name           = $supplier->name;
        $this->contact_person = $supplier->contact_person ?? '';
        $this->email          = $supplier->email ?? '';
        $this->phone          = $supplier->phone ?? '';
        $this->address        = $supplier->address ?? '';
        $this->is_active      = (bool) $supplier->is_active;
        $this->showModal      = true;
    }

    public function save(): void
    {
        $this->validate();
        $data = ['name' => $this->name, 'contact_person' => $this->contact_person ?: null,
                 'email' => $this->email ?: null, 'phone' => $this->phone ?: null,
                 'address' => $this->address ?: null, 'is_active' => $this->is_active];
        if ($this->editingId) {
            Supplier::findOrFail($this->editingId)->update($data);
            session()->flash('success', 'Supplier updated.');
        } else {
            Supplier::create($data);
            session()->flash('success', 'Supplier created.');
        }
        $this->showModal = false;
        $this->reset(['editingId','name','contact_person','email','phone','address','is_active']);
    }

    public function confirmDelete(int $id): void
    {
        $this->deleteId = $id;
        $this->confirmingDelete = true;
    }

    public function delete(): void
    {
        Supplier::findOrFail($this->deleteId)->delete();
        $this->confirmingDelete = false;
        session()->flash('success', 'Supplier deleted.');
    }

    public function render()
    {
        $suppliers = Supplier::when($this->search, fn($q) => $q->where('name', 'like', "%{$this->search}%"))
            ->latest()->paginate(15);
        return view('livewire.inventory.supplier-list', compact('suppliers'));
    }
};
?>
<div></div>
