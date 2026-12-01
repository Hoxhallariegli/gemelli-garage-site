<?php

namespace App\Livewire\Admin\FrontendPrices;

use App\Models\FrontendPrice;
use App\Domain\FrontendPrice\DTOs\FrontendPriceDTO;
use App\Domain\FrontendPrice\Actions\CreateFrontendPriceAction;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Attributes\On;

class QuickCreate extends Component
{
        use WithPagination;
     public $name = '';
    public $min_price = '';
    public $max_price = '';
    public $active = '';
    public $notes = '';
   
    public bool $created = false;
    public ?int $createdId = null;
    public string $createdLabel = '';

    public function render() { return view('livewire.admin.frontend-prices.quick-create', [
        ]); }

    public function store(CreateFrontendPriceAction $action)
    {
        $this->validate();
        $dto = FrontendPriceDTO::fromArray([
            'name' => $this->name,
            'min_price' => $this->min_price,
            'max_price' => $this->max_price,
            'active' => $this->active,
            'notes' => $this->notes,
        ]);
        $item = $action->execute($dto);
        $this->dispatch('frontend-price-created', id: $item->id);
        $this->js("Livewire.dispatch('frontend-price-created', { id: {$item->id} })");
        $this->dispatch('toast', message: __('frontend-prices.created'), type: 'success');
        $this->created = true;
        $this->createdId = $item->id;
        $this->createdLabel = (string) ($item->name ?? $item->id);
        $this->reset(['name', 'min_price', 'max_price', 'active', 'notes']);
    }

    public function addAnother()
    {
        $this->created = false;
        $this->createdId = null;
        $this->createdLabel = '';
    }

    protected function rules(): array { return FrontendPrice::rules(); }
}