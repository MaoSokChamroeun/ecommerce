<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\File;
use App\Models\Product;
use App\Models\TempImage;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use App\Models\ProductImage;
use App\Models\ProductSize;


class ProductController extends Controller
{
   
    public function index()
    {
        //
        $products = Product::orderBy('created_at', 'DESC')
        ->with(['product_images', 'product_sizes'])
        ->get();
        return response()->json([
            'status' => 200,
            'data' => $products
        ],200);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        
    }

  
public function store(Request $request)
{
    $validator = Validator::make($request->all(), [
        'title' => 'required',
        'price' => 'required|numeric',
        'category' => 'required|integer',
        'qty' => 'required|integer',
        'sku' => 'required',
        'is_featured' => 'required|in:yes,no',
        'status' => 'required',
        
    ]);

    if ($validator->fails()) {
        return response()->json([
            'status' => 400,
            'errors' => $validator->errors()
        ], 400);
    }

    try {
    $product = new Product();
    $product->title = $request->title;
    $product->price = $request->price;
    $product->category_id = $request->category;
    $product->sku = $request->sku;
    $product->qty = $request->qty;
    $product->status = $request->status;
    $product->compare_price = $request->compare_price;
    $product->description = $request->description;
    $product->short_description = $request->short_description;
    $product->is_feat = $request->is_featured; 
    $product->brand_id = $request->brand;
    $product->barcode = $request->barcode;

    $product->save();

    if(!empty($request->sizes)){

        foreach($request->sizes as $sizeId){
            $productSize = new ProductSize();
            $productSize->size_id = $sizeId;
            $productSize->product_id = $product->id;
            $productSize->save();
            
        }
    }

    if (!empty($request->gallery)) {
        foreach ($request->gallery as $key => $tempImageId) {
            $tempImage = TempImage::find($tempImageId);
            if (!$tempImage) continue;

            $extArray = explode('.', $tempImage->name);
            $ext = end($extArray);

            $rand = rand(1000,10000);


            $imageName = $product->id .'-'. $rand.time().'.'.$ext;
            $imagePath = public_path('upload/temp/' . $tempImage->name);

            // Validate image file exists
            if (!file_exists($imagePath)) continue;

            // Resize and save large image
            $manager = new ImageManager(new Driver());
            $img = $manager->read($imagePath);
            $img->scaleDown(1200);
            $img->save(public_path('upload/products/large/') . $imageName);

            // Resize and save small image
            $img = $manager->read($imagePath);
            $img->coverDown(400, 460);
            $img->save(public_path('upload/products/small/') . $imageName);

            $productImage = new ProductImage();
            $productImage->image = $imageName;
            $productImage->product_id = $product->id;
            $productImage->save();

            // Set product image if first
            if ($key == 0) {
                $product->image = $imageName;
                $product->save();
            }
        }
    }

    return response()->json([
        'status' => 200,
        'message' => 'Product created successfully',
    ], 200);

    } catch (\Exception $e) {
        return response()->json([
            'status' => 500,
            'message' => 'Something went wrong: ' . $e->getMessage()
        ], 500);
    }

}


    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
            $product = Product::with([
                'product_images',
                'product_sizes' // load size inside product_sizes
            ])->find($id);

            if (!$product) {
                return response()->json([
                    'status' => 404,
                    'message' => 'Product not found'
                ], 404);
            }

            return response()->json([
                'status' => 200,
                'product' => $product
            ], 200);
    $product = Product::with(['product_sizes'])->find($id);

    $productSize = $product->product_sizes()->pluck('size_id');


    return response()->json([
        'status' => 200,
        'product' => $product,
        'productSize' => $productSize   
    ], 200);

       
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

public function update(Request $request, $id)
{
    $product = Product::with(['product_images', 'product_sizes'])
    ->find($id);
    if (!$product) {
        return response()->json([
            'status' => 404,
            'message' => 'Product Not Found'
        ], 404);
    }

    $validator = Validator::make($request->all(), [        
        'title' => 'required|string',
        'price' => 'required|numeric',
        'category' => 'required|integer',
        'sku' => 'required|unique:products,sku,' . $id . ',id',
        'is_featured' => 'required',  // consistent with store()
        'status' => 'required'
    ]);

    if ($validator->fails()) {
        return response()->json([
            'status' => 400,
            'errors' => $validator->errors()
        ], 400);
    }

    $product->title = $request->title;
    $product->price = $request->price;
    $product->category_id = $request->category;
    $product->sku = $request->sku;
    $product->status = $request->status;
    $product->compare_price = $request->compare_price;
    $product->description = $request->description;
    $product->short_description = $request->short_description;
    $product->is_feat = $request->is_featured;  // keep consistent with your DB column name
    $product->brand_id = $request->brand;
    $product->barcode = $request->barcode;
    $product->qty = $request->qty;
    
    if ($request->has('image')) {
        $product->image = $request->image;
    }
    $product->save();

    if(!empty($request->sizes)){
        ProductSize::where('product_id', $product->id)->delete();
        foreach($request->sizes as $sizeId){
            $productSize = new ProductSize();
            $productSize->size_id = $sizeId;
            $productSize->product_id = $product->id;
            $productSize->save();
            
        }
    }

    return response()->json([
        'status' => 200,
        'message' => 'Product updated successfully'
    ], 200);
}

    public function destroy($id)
    {

        $product = Product::with('product_images')->find($id);

        if(!$product){
            return response()->json([
                'status' => 404,
                'message' => 'Product Not Found'
            ], 404);
        }

        $product->delete();

        if($product->product_images()){
            foreach($product->product_images() as $productImage){
                File::delete(public_path('upload/products/large/' . $productImage->image));
                File::delete(public_path('upload/products/small/' . $productImage->image));
            }
        }

        return response()->json([
            'status' => 200,
            'message' => 'Product Delete Successfully' 
        ], 200);
    }

public function saveProductImage(Request $request)
{
    $validator = Validator::make($request->all(), [
        'image' => 'required|image',
        'product_id' => 'required|exists:products,id',
    ]);

    if ($validator->fails()) {
        return response()->json([
            'status' => 400,
            'errors' => $validator->errors()
        ], 400);
    }

    try {
        $largePath = public_path('upload/products/large/');
        $smallPath = public_path('upload/products/small/');

        if (!file_exists($largePath)) mkdir($largePath, 0755, true);
        if (!file_exists($smallPath)) mkdir($smallPath, 0755, true);

        $image = $request->file('image');
        $imageName = $request->product_id . '-' . time() . '.' . $image->getClientOriginalExtension();
        $imagePath = $image->getPathname();

        $manager = new ImageManager(new Driver());

        // Large Image
        $imgLarge = $manager->read($imagePath)->scaleDown(1200);
        $imgLarge->save($largePath . $imageName);

        // Small Image
        $imgSmall = $manager->read($imagePath)->coverDown(400, 450);
        $imgSmall->save($smallPath . $imageName);

        // Save to DB
        $productImage = new ProductImage();
        $productImage->image = $imageName;
        $productImage->product_id = $request->product_id;
        $productImage->save();

        // Add image_url to return
        $productImage->image_url = url('upload/products/small/' . $imageName);

        return response()->json([
            'status' => 200,
            'data' => $productImage,
            'message' => 'Image uploaded successfully'
        ], 200);

    } catch (\Exception $e) {
        return response()->json([
            'status' => 500,
            'message' => 'Error uploading image: ' . $e->getMessage()
        ], 500);
    }
}
public function changeDefaultProductImage(Request $request)
{
    $validator = Validator::make($request->all(), [
        'product_id' => 'required|exists:products,id',
        'image' => 'required|string',
    ]);

    if ($validator->fails()) {
        return response()->json([
            'status' => 400,
            'errors' => $validator->errors()
        ], 400);
    }

    $product = Product::find($request->product_id);
    $product->image = $request->image;
    $product->save();

    return response()->json([
        'status' => 200,
        'message' => 'Default image changed successfully'
    ]);
}


public function deleteProductImage($id){
    $productImage = ProductImage::find($id);

    if($productImage == null){
        return response()->json([
            'status' => 404,
            'message' => 'Image not found',
        ], 404);
    }

    // Delete the image files, assuming 'image' column stores filename
    File::delete(public_path('upload/products/large/' . $productImage->image));
    File::delete(public_path('upload/products/small/' . $productImage->image));

    // Delete the record
    $productImage->delete();

    return response()->json([
        'status' => 200,
        'message' => 'Product Image Delete Successfully',
        'data' => $productImage
    ]);
}

// public function getProductWithSizes($id)
// {
//     // Get the product
//    $product = Product::with(['product_images', 'product_sizes'])->find($id);



//     if (!$product) {
//         return response()->json([
//             'status' => 404,
//             'message' => 'Product not found',
//             'data' => []
//         ], 404);
//     }

//     return response()->json([
//         'status' => 200,
//         'data' => $product,
        
//     ]);
// }

public function getProductWithSizes($id)
{
    $product = Product::with(['product_images', 'product_sizes.size'])->find($id);

    if (!$product) {
        return response()->json([
            'status' => 404,
            'message' => 'Product not found',
            'data' => []
        ], 404);
    }

    return response()->json([
        'status' => 200,
        'data' => $product,
    ]);
}

}