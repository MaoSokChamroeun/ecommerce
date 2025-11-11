<?php

namespace App\Http\Controllers\front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class AccountController extends Controller
{
    public function register(Request $request)
    {
        $rules = [ // Changed from $roles to $rules
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required',
        ];

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) { // Changed from fail() to fails()
            return response()->json([
                'status' => 400,
                'errors' => $validator->errors(),
            ], 400);
        }

        $user = new User();
        $user->name = $request->name;
        $user->email = $request->email;
        $user->password = Hash::make($request->password);
        $user->role = 'customer';
        $user->save();

        return response()->json([
            'status' => 200,
            'message' => 'Register successfully'
        ]);
    }

    public function authenticate(Request $request)
    {
        // Validate incoming request data
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // Return validation errors if any
        if ($validator->fails()) {
            return response()->json([
                'status' => 400,
                'errors' => $validator->errors()
            ], 400);
        }

        // Attempt to authenticate user with provided credentials
        $user = User::where('email', $request->email)->first();

        if ($user && Hash::check($request->password, $user->password)) {
            $token = $user->createToken('token')->plainTextToken;

            return response()->json([
                'status' => 200,
                'token'  => $token,
                'id'     => $user->id,
                'name'   => $user->name,
            ], 200);
        }
        else {
            // Authentication failed due to invalid credentials
            return response()->json([
                'status' => 401,
                'message' => 'Enter email/password is incorrect'
            ], 401);
        }
    }


    public function getOrderDetails($id , Request $request)
    {
        // Your logic to get the order details
        $order = Order::where(
            [
                'user_id' => $request->user()->id,
                'id' => $id
            ]
        )
        ->with('items', 'items.product') // Eager load the related order items
        ->first();
        if (!$order) {
            return response()->json([
                'status' => 404,
                'message' => 'Order not found',
                'data' => [],
                
            ], 404);
        }

        return response()->json([
            'status' => 200,
            'data' => $order,
            
        ], 200);
    }
    public function getOrders(Request $request){
        $orders = Order::where('user_id',$request->user()->id)->get();
        return response()->json([
            'status' => 200,
            'orders' => $orders
        ], 200);    
    }

    public function updateProfile(Request $request){
        $user = User::find($request->user()->id);
        if($user == null){
            return response()->json([
                'status' => 404,
                'message' => 'User not Found',
                'data' => []
            ], 404);
        }

        $validator = Validator::make($request->all(),[
            'name' => 'required',
            'email' => 'required|email|unique:users,email,'.$request->user()->id .',id',
            'city' => 'required|max:100',
            'address' => 'required|max:200',
            'state' => 'required|max:100',
            'zip' => 'required|max:100',
            'mobile' => 'required|max:100'
        ]);

        if($validator->fails()){
            return response()->json([
                'status' => 400,
                'erros' => $validator->errors()
            ], 400);
        }

        $user->email = $request->email;
        $user->name = $request->name;
        $user->city = $request->city;
        $user->address = $request->address;
        $user->state = $request->state;
        $user->zip = $request->zip;
        $user->mobile = $request->mobile;

        $user->save();
 
        return response()->json([
            'status' => 200,
            'message' => 'Your Profile update Succesfully',
            'data' => $user
        ],200);
    }

    public function getAccountDetails(Request $request){
        $user = User::find($request->user()->id);
        if($user == null){
            return response()->json([
                'status' => 404,
                'message' => 'User Not Found',
                'data' => []
            ], 400);
        }

        return response()->json([
            'status' => 200,
            'message' => 'Profile Show successfully',
            'data' => $user,
        ],200);
    }
    
}