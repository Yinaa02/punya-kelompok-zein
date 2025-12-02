@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-[#e7dccf] py-10 px-6">
    <h1 class="text-center text-3xl font-serif tracking-wide mb-10">
        DASAR SALUYU’S PRODUCTS
    </h1>

    <!-- Products Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">

        @foreach ($products as $product)
        <div class="bg-[#f4efe7] rounded-2xl shadow-md p-5 text-center">
            
            <img src="{{ asset('storage/' . $product->image) }}"
                 class="h-40 mx-auto mb-4 object-contain">

            <h2 class="font-serif font-bold text-lg mb-2 tracking-wide uppercase">
                {{ $product->name }}
            </h2>

            <p class="text-sm text-gray-700 mb-5">
                {{ $product->description }}
            </p>

            <div class="flex justify-center items-center gap-4">
                <span class="px-4 py-2 bg-white rounded-full text-sm font-bold">
                    ${{ $product->price }}
                </span>
                <button class="p-2 bg-white rounded-full hover:bg-gray-100">
                    ❤️
                </button>
            </div>

        </div>
        @endforeach

    </div>
</div>
@endsection
