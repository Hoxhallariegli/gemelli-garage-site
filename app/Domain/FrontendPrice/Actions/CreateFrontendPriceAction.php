<?php

namespace App\Domain\FrontendPrice\Actions;

use App\Models\FrontendPrice;
use App\Domain\FrontendPrice\DTOs\FrontendPriceDTO;
use App\Models\AuditTrail;

class CreateFrontendPriceAction
{
    public function execute(FrontendPriceDTO $dto): FrontendPrice 
    {
        $item = FrontendPrice::create($dto->toArray());
        AuditTrail::log($item, 'create', 'FrontendPrices');
        return $item;
    }
}