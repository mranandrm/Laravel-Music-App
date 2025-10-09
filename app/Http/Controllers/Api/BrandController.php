<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Brand;

class BrandController extends Controller
{
    public function index()
    {
        $brands = Brand::orderby('name','asc')->get();
        $transformedBrands =$brands->map(function($brand){
            return [
                'id'=>$brand->id,
                'name'=>$brand->name,
                'image_path'=>$brand->GetLogoImage(),
            ];
        });
        return response()->json(['data' => $transformedBrands],200);
    }
}
