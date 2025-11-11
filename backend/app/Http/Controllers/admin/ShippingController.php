<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\ShippingCharges;
class ShippingController extends Controller
{
    //
    public function getShipping(Request $request){
        $shipping = ShippingCharges::first();

        return response()->json([
            'status' => 200,
            'data' => $shipping
        ], 200);
    }

     public function updateShipping(Request $request){
        $validator = Validator::make($request->all(), [
            'shipping_charges' => 'required|numeric',
        ]);

    if($validator->fails()){
        return response()->json([
            'status' => 400,
            'errors' => $validator->errors()
        ], 400);
    }

    $shipping = ShippingCharges::find(1);

    if($shipping == null){
        $model = new ShippingCharges();
        $model->id = 1; // important if you always want id=1
        $model->shipping_charges = $request->shipping_charges;
        $model->save();
    } else {
        $shipping->shipping_charges = $request->shipping_charges;
        $shipping->save();
    }

    return response()->json([
        'status' => 200,
        'message' => 'Your Shipping updated successfully',
    
    ],200);
}

}
