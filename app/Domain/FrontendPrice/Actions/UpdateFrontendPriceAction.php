<?php

namespace App\Domain\FrontendPrice\Actions;

use App\Models\FrontendPrice;
use App\Domain\FrontendPrice\DTOs\FrontendPriceDTO;
use App\Models\AuditTrail;

class UpdateFrontendPriceAction
{
    public function execute(FrontendPrice $model, FrontendPriceDTO $dto): FrontendPrice
    {
        $model->fill($dto->toArray());
        AuditTrail::log($model, 'update', 'FrontendPrices');
        $model->save();
        return $model->fresh();
    }
}