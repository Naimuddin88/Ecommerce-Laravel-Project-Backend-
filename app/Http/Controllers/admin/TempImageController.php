<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\TempImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\File;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class TempImageController extends Controller
{
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'image' => 'required|image|mimes:jpeg,png,jpg,gif',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 400,
                'errors' => $validator->errors()
            ], 400);
        }

        $tempImage = new TempImage();
        $tempImage->name = 'Dummy name';
        $tempImage->save();

        $image = $request->file('image');
        $imageName = time().'.'.$image->extension();
        $image->move(public_path('uploads/temp'),$imageName);

        $tempImage->name = $imageName;
        $tempImage->save();

        //save image thumbnail
        $manager = new ImageManager(new Driver());
        $img = $manager->read(public_path('uploads/temp/' . $imageName));
        $img->coverDown(400, 450);
        $img->save(public_path('uploads/temp/thumb/' . $imageName));

        return response()->json([
            'status' => 200,
            'message' => 'Image uploaded successfully',
            'data' => [
                'path' => $tempImage
            ]
        ], 200);
    }

    // public function store(Request $request)
    // {
    //     $validator = Validator::make($request->all(), [
    //         'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
    //     ]);

    //     if ($validator->fails()) {
    //         return response()->json([
    //             'status' => 400,
    //             'errors' => $validator->errors()
    //         ], 400);
    //     }
    //     try {
    //         $image = $request->file('image');

    //         // ensure directory exists
    //         $destinationPath = public_path('uploads/temp');
    //         if (!File::exists($destinationPath)) {
    //             File::makeDirectory($destinationPath, 0755, true);
    //         }

    //         $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
    //         $image->move($destinationPath, $imageName);

    //         $tempImage = new TempImage();
    //         $tempImage->name = $imageName;
    //         $tempImage->save();
    //         return response()->json([
    //             'status' => 200,
    //             'message' => 'Image uploaded successfully',
    //             'data' => [
    //                 'id' => $tempImage->id,
    //                 'filename' => $imageName,
    //                 'url' => asset('uploads/temp/' . $imageName)
    //             ]
    //         ], 200);
    //     } catch (\Throwable $e) {
    //         return response()->json([
    //             'status' => 500,
    //             'message' => 'Failed to upload image',
    //             'error' => $e->getMessage()
    //         ], 500);
    //     }
    // }
}
