<?php

namespace App\Livewire\Admin\Materials;

use App\Models\Material;
use App\Domain\Material\DTOs\MaterialDTO;
use App\Domain\Material\Actions\CreateMaterialAction;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\Attributes\Title;
use Livewire\Attributes\On;

#[Title('Add Material')]
class Create extends Component
{
    use WithFileUploads;

    public $name = '';
    public $material_brand_id = '';
    public $purchase_price = 0;
    public $sell_price = '';
    public $stock_meters = 0;
    public $image;

    #[On('material-brand-created')]
    public function refreshBrands($id) { $this->material_brand_id = $id; }

    public function render() {
        abort_if_cannot('add_materials');
        return view('livewire.admin.materials.create', [
            'brands' => \App\Models\MaterialBrand::pluck('name', 'id')->toArray(),
        ])->layout('components.layouts.app');
    }

    public function store(CreateMaterialAction $action, \App\Services\ImageUploadService $uploadService)
    {
        $this->validate();

        $imgPath = $uploadService->upload($this->image, 'materials');

        $dto = MaterialDTO::fromArray([
            'name' => $this->name,
            'material_brand_id' => $this->material_brand_id,
            'purchase_price' => $this->purchase_price,
            'sell_price' => $this->sell_price,
            'stock_meters' => $this->stock_meters,
            'image' => $imgPath,
        ]);
        $action->execute($dto);
        session()->flash('success', __('materials.created'));
        return to_route('admin.materials.index');
    }

    protected function rules(): array
    {
        $rules = Material::rules();
        $rules['image'] = $this->image && !is_string($this->image)
            ? ['nullable', 'file', 'mimes:jpeg,png,jpg,gif,svg,svg+xml,webp,tiff,tif', 'max:15360']
            : ['nullable'];
        return $rules;
    }
}
