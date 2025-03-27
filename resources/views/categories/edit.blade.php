@extends('layouts.app')

@section('content')
    <form action="{{ route('categories.update', ['category' => $category->id]) }}" method="post">
        @csrf
        @method('PUT')
        <div class="w-full mb-6">
            <label class="block mb-2">Name</label>
            <input type="text" name="name" class="w-full p-2 rounded border border-gray-900"
                value="{{ $category->name }}">
        </div>

        <div class="w-full mb-6">
            <label>Description</label>
            <input type="text" name="description" class="w-full p-2 rounded border border-gray-900"
                value="{{ $category->description }}">
        </div>

        <div class="w-full mb-6">
            <label>Slug</label>
            <input type="text" name="slug" class="w-full p-2 rounded border border-gray-900"
                value="{{ $category->slug }}">
        </div>

        <button class="px-4 py-2 bg-green-700 border border-green-900 rounded text-white font-thin">Update
            Category</button>
    </form>

    <form action="{{ route('categories.destroy', ['category' => $category->id]) }}" method="post">
        @csrf
        @method('DELETE')
        <button type="submit" class="px-4 py-2 bg-red-700 border border-red-900 rounded text-white font-thin mt-8">Remove
            Category</button>
    </form>
@endsection
