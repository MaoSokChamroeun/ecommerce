<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use Illuminate\Support\Facades\Validator;


class CategoryController extends Controller
{
    //
    public function index(){
        $categories = Category::orderBy('created_at', 'DESC')->get();

        return response()->json([
            'status' => 200,
            'data' => $categories
        ]);
    }

    public function store(Request $request)
{
    // Validate incoming request
    $validator = Validator::make($request->all(), [
        'name' => 'required|string|max:255',
        'status' => 'required|in:0,1' // Add this to avoid null or wrong values
    ]);

    if ($validator->fails()) {
        return response()->json([
            'status' => 400,
            'errors' => $validator->errors()
        ], 400);
    }

    // Create new category
    $category = new Category();
    $category->name = $request->name;
    $category->status = $request->status;
    $category->save();

    return response()->json([
        'status' => 200,
        'message' => 'Category added successfully',
        'data' => $category // fixed typo from 'date' to 'data'
    ], 200);
}

    public function show($id){
        $category = Category::find($id);

        if($category == null){
            return response()->json([
                'status' => 404,
                'message' => "Category Not Found",
                'data' => []
            ],404);
        }

        return response()->json([
            'status' => 200,
            'data' => $category
        ],200);
    }

    public function update(Request $request, $id) {
    $category = Category::find($id);

    if (!$category) {
        return response()->json([
            'status' => 404,
            'message' => 'Category not found'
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

    // Update the existing category
    $category->name = $request->name;
    $category->status = $request->status;
    $category->save();

    return response()->json([
        'status' => 200,
        'message' => 'Category updated successfully',
        'data' => $category
    ], 200);
}


    public function edit(){


    }

        public function destroy($id) {
            $category = Category::find($id);

            if (!$category) {
                return response()->json([
                    'status' => 404,
                    'message' => 'Category not found'
                ], 404);
            }

            $category->delete();

            return response()->json([
                'status' => 200,
                'message' => 'Category deleted successfully',
                'data' => $category
            ], 200);
        }

}
