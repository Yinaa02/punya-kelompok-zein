@extends('layouts.app')

@section('title', $product->name . ' - Product Detail')

@section('content')
<div class="min-h-screen bg-[#e7ded4] py-12 px-6">

    <a href="{{ route('products') }}" 
       class="inline-flex items-center mb-8 text-[#4a3e36] hover:text-[#8b5a4a] transition">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 mr-2" fill="none" stroke="currentColor"
             stroke-width="2" viewBox="0 0 24 24">
            <path d="M15 18l-6-6 6-6"/>
        </svg>
        Back to Products
    </a>

    <div class="max-w-4xl mx-auto bg-white rounded-3xl shadow-xl p-10 
                flex flex-col md:flex-row gap-10">

        <div class="flex-1 flex justify-center items-start">
            <img src="{{ asset('storage/' . $product->image) }}" 
                 alt="{{ $product->name }}"
                 class="w-72 h-72 object-cover rounded-2xl shadow-md">
        </div>

        <div class="flex-1">
            <h1 class="text-4xl font-serif font-black text-[#4a3e36] mb-3">
                {{ $product->name }}
            </h1>

            <p class="text-gray-700 leading-relaxed mb-5">
                {{ $product->description }}
            </p>

            <p class="text-lg font-semibold text-[#b07f6d] mb-2">
                Price: Rp {{ number_format($product->price, 0, ',', '.') }}
            </p>

            <p class="text-sm mb-5 font-semibold
                {{ $product->stock > 0 ? 'text-green-700' : 'text-red-600' }}">
                Stock: {{ $product->stock > 0 ? $product->stock : 'Out of stock' }}
            </p>

            <div class="flex gap-4 mt-6">

                <form action="{{ route('cart.add', $product->id) }}" method="POST">
                    @csrf
                    <button class="px-6 py-3 bg-[#d4bbb0] text-white rounded-xl shadow
                                   hover:bg-[#c6a89c] transition font-semibold">
                        Add to Cart
                    </button>
                </form>

                <a href="https://wa.me/6281316181139?text=Halo%20saya%20ingin%20memesan%20produk%20{{ urlencode($product->name) }}%20dengan%20harga%20Rp%20{{ $product->price }}."
                   target="_blank"
                   class="px-6 py-3 bg-[#cfd8cd] text-[#2f3a2f] rounded-xl shadow
                          hover:bg-[#bcc7b9] transition font-semibold">
                    Order via WhatsApp
                </a>

            </div>
        </div>
    </div>
</div>
@endsection
