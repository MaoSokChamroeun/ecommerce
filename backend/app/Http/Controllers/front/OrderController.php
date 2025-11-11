<?php

namespace App\Http\Controllers\front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use Stripe\Stripe;
use Stripe\PaymentIntent;

class OrderController extends Controller
{
    //
    public function saveOrder(Request $request){
        if(!empty($request->cart)){
        $order = new Order();
        $order->user_id = $request->user()->id;
        $order->subtotal = $request->subtotal;
        $order->grand_total = $request->grand_total;
        $order->shipping = $request->shipping;
        $order->discount = $request->discount;
        $order->payment_status = $request->payment_status;
        $order->payment_method = $request->payment_method;
        $order->status = $request->status;

        $order->name = $request->name;
        $order->email = $request->email;
        $order->mobile = $request->mobile;
        $order->address = $request->address;
        $order->city = $request->city;
        $order->state = $request->state;
        $order->zip = $request->zip;
        $order->save();
        //save product items
        foreach($request->cart as $item){
            $orderItem = new OrderItem();
            $orderItem->order_id = $order->id;
            $orderItem->price = $item['qty'] * $item['price'];
            $orderItem->unit_price = $item['price'];
            $orderItem->qty = $item['qty'];
            $orderItem->product_id = $item['product_id'];
            $orderItem->size = $item['size'];
            $orderItem->name = $item['title'];
            $orderItem->save();
        }

        return response()->json([
            'status' => 200,
            'id' => $order->id,
            'message' => 'You have successfully placed your order.'
        ],200);

    }else{
        return response()->json([
            'status' => 400,
            'message' => 'Cart is empty'
        ],400);
    }
}


    //order stripe
   public function createPaymentIntent(Request $request)
{
    try {
        if ($request->amount > 0) {
            // Use secret key here
            Stripe::setApiKey(env('STRIPE_SECRET_KEY'));

            $paymentIntent = PaymentIntent::create([
                'amount' => $request->amount,
                'currency' => 'usd',
                'payment_method_types' => ['card'],
            ]);

            $clientSecret = $paymentIntent->client_secret;

            return response()->json([
                'status' => 200,
                'clientSecret' => $clientSecret
            ], 200);
        } else {
            return response()->json([
                'status' => 400,
                'message' => 'Amount must be greater than 0'
            ], 400);
        }
    } catch (\Exception $e) {
        return response()->json([
            'status' => 500,
            'message' => $e->getMessage()
        ], 500);
    }
}

}
