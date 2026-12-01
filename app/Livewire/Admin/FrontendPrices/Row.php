<?php

namespace App\Livewire\Admin\FrontendPrices;

use App\Models\FrontendPrice;
use Livewire\Component;

class Row extends Component { public FrontendPrice $item; public function render() { return view('livewire.admin.frontend-prices.row'); } }