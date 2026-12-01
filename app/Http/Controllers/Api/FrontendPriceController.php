<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Models\FrontendPrice;
class FrontendPriceController extends Controller { public function index() { return FrontendPrice::paginate(); } }