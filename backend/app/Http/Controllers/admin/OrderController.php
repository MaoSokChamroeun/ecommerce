<?php


namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;

class OrderController extends Controller
{
    // Get all orders
    public function index(){
        $orders = Order::orderBy('created_at', 'desc')->get();
        return response()->json([
            'data' => $orders,
            'status' => 200
        ], 200);
    }

    // Get order details by ID
    public function details($id, Request $request){
        $order = Order::with('items', 'items.product')->find($id);
        if ($order == null) {
            return response()->json([
                'message' => 'Order not found',
                'status' => 404
            ], 404);
        }

        return response()->json([
            'data' => $order,
            'status' => 200
        ], 200);
    }

    // Update order status and payment status
    public function updateOrder($id, Request $request){
      
        $order = Order::find($id);

        $request->validate([
            'payment_status' => 'required|string',
            'status' => 'required|string',
        ]);

        if ($order == null) {
            return response()->json([
                'message' => 'Order not found',
                'status' => 404
            ], 404);
        }

        $order->payment_status = $request->payment_status;
        $order->status = $request->status;
        $order->save();

        return response()->json([
            'message' => 'Order updated successfully',
            'status' => 200,
            'data' => $order
        ], 200);
    }
}
