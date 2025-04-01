<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProductPhotoRequest;
use App\Models\Product;
use Illuminate\Validation\ValidationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductPhotoController extends Controller
{
    public function index(Product $product)
    {
        return view('products.photos-upload', compact('product'));
    }

    public function store(Product $product, ProductPhotoRequest $request)
    {
        $photos = $request->validated('photos');

        if(!$photos) {
            throw ValidationException::withMessages([
                'photos.*' => 'Select the photos for the product first...',
            ]);
        }

        $photosReference = [];

        foreach($photos as $photo) {
            $photosReference[] = ['photo' => $photo->store('product/photos', 'public')];
        }

        $product->photos()->createMany($photosReference);

        session()->flash('success', 'Photos uploaded successfully!');
        return redirect()->back();
    }

    public function destroy(Product $product, string $photo)
    {
        $photo = $product->photos()->findOrFail($photo);

        $disk = Storage::disk('public');

        if($disk->exists($photo->photo)) {
            $disk->delete($photo->photo);
        }

        $photo->delete();

        session()->flash('success', 'Photo removed successfully!');
        return redirect()->back();
    }
}
