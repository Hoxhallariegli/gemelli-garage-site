<?php

namespace App\Domain\FrontendPrice\Actions;

use App\Models\FrontendPrice;
use App\Models\AuditTrail;

class DeleteFrontendPriceAction
{
    public function execute(FrontendPrice $model): bool 
    {
        AuditTrail::log($model, 'delete', 'FrontendPrices');
        return $model->delete(); 
    }
}