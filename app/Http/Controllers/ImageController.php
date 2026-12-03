<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Image;

class ImageController extends Controller
{
    public function index(){
        $images =Image::published()->latest()->paginate(15);
        return view('image.index', compact('images'));
    }
    public function show(Image $image){
        return view('image.show', compact('image'));
    }
}
