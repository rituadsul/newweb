<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\DiscountService;

class DiscountServiceController extends Controller
{
    public function __construct(protected DiscountService $amount)
    {

    }

    public function index()
    {

       $data = $this->amount->calculateDiscount('100');
       return $data;
    }
}
