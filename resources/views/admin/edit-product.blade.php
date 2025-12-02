@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto py-10">
    <h1 class="text-3xl font-bold mb-6">Edit Product</h1>

    <form action="{{ route('admin.product.update', $product->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4 bg-white shadow-lg p-6 rounded-xl">
        @csrf
        @method('PUT')

        <div>
            <label class="block font-semibold mb-1">Name</label>
            <input type="text" name="name" value="{{ $product->name }}" class="border w-full p-2 rounded-lg">
        </div>

        <div>
            <label class="block font-semibold mb-1">Description</label>
            <textarea name="description" class="border w-full p-2 rounded-lg">{{ $product->description }}</textarea>
        </div>

        <div>
            <label class="block font-semibold mb-1">Price</label>
            <input type="number" name="price" value="{{ $product->price }}" class="border w-full p-2 rounded-lg">
        </div>

        <div>
            <label class="block font-semibold mb-1">Image</label>
            <input type="file" name="image" class="border w-full p-2 rounded-lg">
            <img src="{{ asset('products/'.$product->image) }}" class="mt-2 w-32 h-32 object-cover rounded-lg">
        </div>

        <button class="bg-yellow-500 text-white px-6 py-2 rounded-lg hover:bg-yellow-600 transition">Update Product</button>
    </form>
</div>
@endsection
