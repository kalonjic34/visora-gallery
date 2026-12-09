<?php

namespace App\Http\Controllers;

use App\Http\Requests\ImageRequest;
use App\Models\Image;

class ImageController extends Controller
{
    public function index(){
        $images =Image::published()->latest()->paginate(15)->withQueryString();
        return view('image.index', compact('images'));
    }
    public function show(Image $image){
        return view('image.show', compact('image'));
    }
    public function create(){
        return view('image.create');
    }
    public function store(ImageRequest $request){
        Image::create($request->get_data());
        return to_route('images.index')->with('message', 'Image uploaded successfully.');
    }
    public function edit(Image $image){
        return view('image.edit', compact('image'));
    }
    public function update(Image $image,ImageRequest $request){
        $image->update($request->get_data());
        return to_route('images.index')->with('message', 'Image updated successfully.');
    }
    public function destroy(Image $image){
        $image->delete();
        return to_route('images.index')->with('message', 'Image deleted successfully.');
    }

}
