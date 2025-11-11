<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\Validator;
use App\Models\TempImage;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;



class TempImageController extends Controller
{
    //



public function store(Request $request)
{
    $validator = Validator::make($request->all(), [
        'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
    ]);

    if ($validator->fails()) {
        return response()->json([
            'status' => 400,
            'errors' => $validator->errors()
        ], 400);
    }

    // Store the uploaded image
    $image = $request->file('image');
    $image_name = time().'.'.$image->extension(); // Example: 17274627.jpg
    $image->move(public_path('upload/temp'), $image_name);

    // Save the image record in DB
    $tempImage = new TempImage();
    $tempImage->name = $image_name;
    $tempImage->save();

    //thumbnail folder if not exists
    $thumbPath = public_path('upload/temp/thump');
    if (!file_exists($thumbPath)) {
        mkdir($thumbPath, 0755, true);  
    }

    //Create thumbnail image
    $manager = new ImageManager(new Driver());
    $img = $manager->read(public_path('upload/temp/' . $image_name)); // fixed path
    $img->coverDown(400, 450);
    $img->save($thumbPath . '/' . $image_name); // fixed path

    return response()->json([
        'status' => 200,
        'data' => $tempImage,
        'message' => 'Image uploaded successfully'
    ], 200);
}


    public function show(){

    }

    public function update(){

    }

    public function destroy(){

    }
}
