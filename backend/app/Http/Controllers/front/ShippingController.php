<?php

namespace App\Http\Controllers\front;

use App\Http\Controllers\Controller;
use App\Models\ShippingCharges;
use Illuminate\Http\Request;

class ShippingController extends Controller
{
    //
    public function getAmountShipping(){
        $shipping = ShippingCharges::first();
        return response()->json([
            'status' => 200,
            'data' => $shipping
        ], 200);
    }
}
