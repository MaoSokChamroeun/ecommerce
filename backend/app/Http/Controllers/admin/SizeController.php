<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Size;
class SizeController extends Controller
{
    //
    public function index(){
        $sizes = Size::orderBy('id' , 'ASC')->get();
        return response()->json([
            'status' => 200,
            'data' => $sizes
        ], 200);
    }


    public function store(Request $request) {
         $validator = Validator::make($request->all(), [
        'name' => 'required|string|max:255',
        
    ]);

    if ($validator->fails()) {
        return response()->json([
            'status' => 400,
            'errors' => $validator->errors()
        ], 400);
    }

    // Create new size
    $size = new Size();
    $size->name = $request->name;
   
    $size->save();

    return response()->json([
        'status' => 200,
        'message' => 'Size added successfully',
        'data' => $size // fixed typo from 'date' to 'data'
    ], 200);
    }


    public function show ($id){
        $size = Size::find($id);

        if($size == null){
            return response()->json([
                'status' => 404,
                'message' => "Size Not Found",
                'data' => []
            ],404);
        }

        return response()->json([
            'status' => 200,
            'data' => $size
        ],200);
    }

    public function update(Request $request , $id){
        $size = Size::find($id);

    if (!$size) {
        return response()->json([
            'status' => 404,
            'message' => 'size not found'
        ], 404);
    }

    // Validate input
    $validator = Validator::make($request->all(), [
        'name' => 'required|string|max:255',
        'status' => 'required|in:0,1'
    ]);

    if ($validator->fails()) {
        return response()->json([
            'status' => 400,
            'errors' => $validator->errors()
        ], 400);
    }

    // Update the existing size
    $size->name = $request->name;
    $size->save();

    return response()->json([
        'status' => 200,
        'message' => 'size updated successfully',
        'data' => $size
    ], 200);
    }
}

