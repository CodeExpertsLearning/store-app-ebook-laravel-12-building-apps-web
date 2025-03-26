<form action="{{ route('products.update', ['product' => $product->id]) }}" method="post">
    @csrf
    @method('PUT')
    <div class="w-full mb-6">
        <label class="block mb-2">Name</label>
        <input type="text" name="name" class="w-full p-2 rounded" value="{{ $product->name }}">
    </div>

    <div class="w-full mb-6">
        <label>Description</label>
        <input type="text" name="description" class="w-full p-2 rounded" value="{{ $product->description }}">
    </div>

    <div class="w-full mb-6">
        <label>Content</label>
        <textarea name="body" id="" cols="30" rows="10" class="w-full p-2 rounded">{{ $product->body }}</textarea>
    </div>

    <div class="w-full mb-6">
        <label>Price</label>
        <input type="text" name="price" class="w-full p-2 rounded"
            value="{{ number_format($product->price, 2, ',', '.') }}">
    </div>

    <div class="w-full mb-6">
        <label>Slug</label>
        <input type="text" name="slug" class="w-full p-2 rounded" value="{{ $product->slug }}">
    </div>

    <button class="px-4 py-2 bg-green-700 border border-green-900 rounded text-white font-thin">Update
        Product</button>
</form>

<form action="{{ route('products.destroy', ['product' => $product->id]) }}" method="post">
    @csrf
    @method('DELETE')
    <button type="submit">Remove Product</button>
</form>
