<?php

namespace App\Services;

class DiscountService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function calculateDiscount($amount)
    {
        $data = $amount - ($amount*0.10);
        return $data;
    }
}
