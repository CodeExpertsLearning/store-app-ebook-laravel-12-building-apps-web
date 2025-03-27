@extends('layouts.app')

@section('content')
    <form action="{{ route('products.update', ['product' => $product->id]) }}" method="post">
        @csrf
        @method('PUT')
        <div class="w-full mb-6">
            <label class="block mb-2">Name</label>
            <input type="text" name="name" class="w-full p-2 rounded border border-gray-900" value="{{ $product->name }}">
        </div>

        <div class="w-full mb-6">
            <label>Description</label>
            <input type="text" name="description" class="w-full p-2 rounded border border-gray-900"
                value="{{ $product->description }}">
        </div>

        <div class="w-full mb-6">
            <label>Content</label>
            <textarea name="body" id="" cols="30" rows="10" class="w-full p-2 rounded border border-gray-900">{{ $product->body }}</textarea>
        </div>

        <div class="w-full mb-6">
            <label>Price</label>
            <input type="text" name="price" class="w-full p-2 rounded border border-gray-900"
                value="{{ number_format($product->price, 2, ',', '.') }}">
        </div>

        <div class="w-full mb-6">
            <label>Slug</label>
            <input type="text" name="slug" class="w-full p-2 rounded border border-gray-900"
                value="{{ $product->slug }}">
        </div>

        <div class="w-full mb-6">
            <label class="w-full mb-4">Categories</label>

            <div class="px-5 grid grid-cols-3">
                @foreach ($categories as $category)
                    <div>
                        <input type="checkbox" name="categories[]" value="{{ $category->id }}" @checked($product->categories->contains($category))>
                        {{ $category->name }}
                    </div>
                @endforeach
            </div>
        </div>

        <button class="px-4 py-2 bg-green-700 border border-green-900 rounded text-white font-thin">Update
            Product</button>
    </form>

    <form action="{{ route('products.destroy', ['product' => $product->id]) }}" method="post">
        @csrf
        @method('DELETE')
        <button type="submit" class="px-4 py-2 bg-red-700 border border-red-900 rounded text-white font-thin mt-8">Remove
            Product</button>
    </form>
@endsection
