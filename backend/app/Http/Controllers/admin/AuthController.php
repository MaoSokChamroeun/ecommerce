<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class AuthController extends Controller
{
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
        if (Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
            $user = Auth::user();

            // Check if the authenticated user is an admin
            if ($user->role === 'admin') {
                // Create a token for API authentication
                $token = $user->createToken('token')->plainTextToken;

                return response()->json([
                    'status' => 200,
                    'token' => $token,
                    'id' => $user->id,
                    'name' => $user->name,
                ], 200);
            } else {
                // If user is not admin, deny access
                return response()->json([
                    'status' => 401,
                    'message' => 'You are not authorized to access admin panel'
                ], 401);
            }

        } else {
            // Authentication failed due to invalid credentials
            return response()->json([
                'status' => 401,
                'message' => 'Enter email/password is incorrect'
            ], 401);
        }
    }


}
