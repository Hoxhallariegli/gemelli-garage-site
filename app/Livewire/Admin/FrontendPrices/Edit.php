<?php

namespace App\Livewire\Admin\FrontendPrices;

use App\Models\FrontendPrice;
use App\Models\BodyType;
use App\Domain\FrontendPrice\DTOs\FrontendPriceDTO;
use App\Domain\FrontendPrice\Actions\UpdateFrontendPriceAction;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Title;

#[Title('Edit FrontendPrice')]
class Edit extends Component
{
    use WithPagination;

    public FrontendPrice $item;
    public $name = '';
    public $min_price = '';
    public $max_price = '';
    public array $body_type_ids = [];
    public bool $active = true;
    public $notes = '';

    public function mount(FrontendPrice $frontendPrice)
    {
        $this->item = $frontendPrice;
        $this->name = $frontendPrice->name;
        $this->min_price = $frontendPrice->min_price;
        $this->max_price = $frontendPrice->max_price;
        $this->body_type_ids = $frontendPrice->body_type_ids ?? [];
        $this->active = (bool) $frontendPrice->active;
        $this->notes = $frontendPrice->notes;
    }

    public function render()
    {
        abort_if_cannot('edit_frontend_prices');
        return view('livewire.admin.frontend-prices.edit', [
            'allBodyTypes' => BodyType::all(),
        ])->layout('components.layouts.app');
    }

    public function update(UpdateFrontendPriceAction $action)
    {
        $this->validate();

        $dto = FrontendPriceDTO::fromArray([
            'name' => $this->name,
            'min_price' => $this->min_price,
            'max_price' => $this->max_price,
            'body_type_ids' => $this->body_type_ids,
            'active' => $this->active,
            'notes' => $this->notes,
        ]);

        $action->execute($this->item, $dto);
        session()->flash('success', __('frontend-prices.updated'));
        return to_route('admin.frontend-prices.index');
    }

    protected function rules(): array
    {
        return FrontendPrice::rules($this->item->id);
    }
}
