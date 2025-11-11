<?php

namespace App\Http\Controllers\front;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Size;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    //

    public function getProducts(Request $request)
{
    $products = Product::orderBy('created_at', 'DESC')->where('status', 1);

    if (!empty($request->categories)) {
    $catArray = explode(',', $request->categories);
    $products = $products->whereIn('category_id', $catArray);
    }

    if (!empty($request->brands)) {
        $brandsArray = explode(',', $request->brands);
        $products = $products->whereIn('brand_id', $brandsArray);
    }


    $products = $products->get();

    return response()->json([
        'status' => 200,
        'data'   => $products
    ], 200);
}


    public function lastesProduct(){
        $products = Product::orderBy('created_at' , 'DESC')
        ->where('status',1)
        ->limit(8)
        ->get();

        return response()->json([
            'status' => 200,
            'data' => $products 
        ], 200);

    } 

    //featured prouduct

    public function featedProduct(){
        $products = Product::orderBy('created_at' , 'DESC')
        ->where('status',1)
        ->where('is_feat' , 'yes')
        ->limit(8)
        ->get();

        return response()->json([
            'status' => 200,
            'data' => $products 
        ], 200);

    } 

    //function get categories

    public function getCategories(){
        $categories = Category::orderBy('name' , 'ASC')->where('status' , 1)->limit(8)->get();
        return response()->json([
            'status' => 200,
            'data' => $categories
        ] , 200);
    }

    //function get brands

        public function getBrands(){
        $brands = Brand::orderBy('name' , 'ASC')->where('status' , 1)->limit(8)->get();
        return response()->json([
            'status' => 200,
            'data' => $brands
        ] , 200);
    }


    public function getProduct($id){
        $products = Product::with('product_images' , 'product_sizes')->find($id);
        if($products == null){
            return response()->json([
                'status' => 400,
                'message' => 'Product not Found'
            ], 400);
        }

        return response()->json([
            'status' => 200,
            'data' => $products
        ], 200);
    }
}
