<?php

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use Livewire\Component;
use Illuminate\Support\Str;

new class extends Component
{
    public ?int $productId = null;

    // Basic fields
    public string $name = '';
    public string $description = '';
    public ?int $category_id = null;
    public string $sku = '';
    public string $barcode = '';
    public string $brand = '';
    public string $cost_price = '';
    public string $selling_price = '';
    public int $quantity = 0;
    public int $low_stock_threshold = 5;
    public string $type = 'physical';
    public bool $has_imei = false;
    public bool $is_active = true;

    // Variants
    public array $variants = [];

    public function mount(?int $productId = null): void
    {
        $this->productId = $productId;
        if ($productId) {
            $product = Product::with('variants')->findOrFail($productId);
            $this->fill([
                'name'               => $product->name,
                'description'        => $product->description ?? '',
                'category_id'        => $product->category_id,
                'sku'                => $product->sku ?? '',
                'barcode'            => $product->barcode ?? '',
                'brand'              => $product->brand ?? '',
                'cost_price'         => $product->cost_price,
                'selling_price'      => $product->selling_price,
                'quantity'           => $product->quantity,
                'low_stock_threshold'=> $product->low_stock_threshold,
                'type'               => $product->type,
                'has_imei'           => $product->has_imei,
                'is_active'          => $product->is_active,
            ]);
            $this->variants = $product->variants->map(fn($v) => [
                'id'            => $v->id,
                'color'         => $v->color ?? '',
                'storage_size'  => $v->storage_size ?? '',
                'sku'           => $v->sku ?? '',
                'cost_price'    => $v->cost_price ?? '',
                'selling_price' => $v->selling_price ?? '',
                'quantity'      => $v->quantity ?? 0,
                'is_active'     => $v->is_active,
            ])->toArray();
        }
    }

    public function rules(): array
    {
        return [
            'name'               => 'required|string|max:255',
            'category_id'        => 'nullable|exists:categories,id',
            'sku'                => 'nullable|string|max:100',
            'barcode'            => 'nullable|string|max:100',
            'brand'              => 'nullable|string|max:100',
            'cost_price'         => 'required|numeric|min:0',
            'selling_price'      => 'required|numeric|min:0',
            'quantity'           => 'required|integer|min:0',
            'low_stock_threshold'=> 'required|integer|min:0',
            'type'               => 'required|in:physical,digital',
            'has_imei'           => 'boolean',
            'is_active'          => 'boolean',
        ];
    }

    public function addVariant(): void
    {
        $this->variants[] = ['id' => null, 'color' => '', 'storage_size' => '', 'sku' => '', 'cost_price' => '', 'selling_price' => '', 'quantity' => 0, 'is_active' => true];
    }

    public function removeVariant(int $index): void
    {
        if (isset($this->variants[$index]['id'])) {
            ProductVariant::find($this->variants[$index]['id'])?->delete();
        }
        array_splice($this->variants, $index, 1);
    }

    public function save(): void
    {
        $this->validate();
        $data = [
            'name'               => $this->name,
            'description'        => $this->description,
            'category_id'        => $this->category_id,
            'sku'                => $this->sku ?: null,
            'barcode'            => $this->barcode ?: null,
            'brand'              => $this->brand ?: null,
            'cost_price'         => $this->cost_price,
            'selling_price'      => $this->selling_price,
            'quantity'           => $this->quantity,
            'low_stock_threshold'=> $this->low_stock_threshold,
            'type'               => $this->type,
            'has_imei'           => $this->has_imei,
            'is_active'          => $this->is_active,
        ];

        if ($this->productId) {
            $product = Product::findOrFail($this->productId);
            $product->update($data);
        } else {
            $product = Product::create($data);
        }

        foreach ($this->variants as $v) {
            $vData = array_filter([
                'color'         => $v['color'] ?: null,
                'storage_size'  => $v['storage_size'] ?: null,
                'sku'           => $v['sku'] ?: null,
                'cost_price'    => $v['cost_price'] ?: null,
                'selling_price' => $v['selling_price'] ?: null,
                'quantity'      => $v['quantity'],
                'is_active'     => $v['is_active'],
            ], fn($val) => $val !== null);
            if (!empty($v['id'])) {
                ProductVariant::find($v['id'])?->update($vData);
            } else {
                $product->variants()->create($vData);
            }
        }

        session()->flash('success', $this->productId ? 'Product updated.' : 'Product created.');
        $this->redirect(route('products.index'), navigate: true);
    }

    public function render()
    {
        $categories = Category::active()->orderBy('name')->get();
        return view('livewire.products.product-form', compact('categories'));
    }
};
?>
<div></div>
