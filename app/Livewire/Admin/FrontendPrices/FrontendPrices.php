<?php

namespace App\Livewire\Admin\FrontendPrices;

use App\Models\FrontendPrice;
use App\Domain\FrontendPrice\Queries\FrontendPriceListQuery;
use App\Domain\FrontendPrice\Actions\DeleteFrontendPriceAction;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Attributes\On;

#[Title('FrontendPrices')]
class FrontendPrices extends Component
{
        use WithPagination;

    public int $paginate = 10;
    #[Url(history: true)] public string $search = '';
    public bool $openFilter = false;
    public string $sortField = 'id';
    public bool $sortAsc = true;

    public function resetFilters() { $this->reset(['search', 'openFilter', ]); $this->resetPage(); }

    public function render()
    {
        abort_if_cannot('view_frontend_prices');
        $query = (new FrontendPriceListQuery())->handle(['search' => $this->search, ], $this->sortField, $this->sortAsc ? 'asc' : 'desc');

        return view('livewire.admin.frontend-prices.index', [
            'items' => $query->paginate($this->paginate),
            'sortableFields' => FrontendPrice::sortable(),
        ])->layout('components.layouts.app');
    }

    public function sortBy($field) { if (!in_array($field, FrontendPrice::sortable(), true)) return; if ($this->sortField === $field) { $this->sortAsc = ! $this->sortAsc; } $this->sortField = $field; }

    public function deleteFrontendPrice($id, DeleteFrontendPriceAction $action) 
    {
        abort_if_cannot('delete_frontend_prices');
        $item = FrontendPrice::find($id);
        if (!$item) { $this->dispatch('toast', message: __('frontend-prices.not_found'), type: 'error'); return; }
        try { $action->execute($item); $this->dispatch('toast', message: __('frontend-prices.deleted'), type: 'success'); $this->resetPage(); } 
        catch (\Illuminate\Database\QueryException $e) { $this->dispatch('toast', message: __('frontend-prices.delete_error_referenced'), type: 'error'); }
        catch (\Exception $e) { $this->dispatch('toast', message: __('frontend-prices.delete_error'), type: 'error'); }
    }
}