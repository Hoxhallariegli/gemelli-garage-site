<?php

namespace App\Livewire\Admin\FrontendPrices;

use App\Models\FrontendPrice;
use App\Models\BodyType;
use App\Domain\FrontendPrice\DTOs\FrontendPriceDTO;
use App\Domain\FrontendPrice\Actions\CreateFrontendPriceAction;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Title;

#[Title('Add FrontendPrice')]
class Create extends Component
{
    use WithPagination;

    public $name = '';
    public $min_price = '';
    public $max_price = '';
    public array $body_type_ids = [];
    public bool $active = true;
    public $notes = '';

    public function render()
    {
        abort_if_cannot('add_frontend_prices');
        return view('livewire.admin.frontend-prices.create', [
            'allBodyTypes' => BodyType::all(),
        ])->layout('components.layouts.app');
    }

    public function store(CreateFrontendPriceAction $action)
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

        $action->execute($dto);
        session()->flash('success', __('frontend-prices.created'));
        return to_route('admin.frontend-prices.index');
    }

    protected function rules(): array
    {
        return FrontendPrice::rules();
    }
}
