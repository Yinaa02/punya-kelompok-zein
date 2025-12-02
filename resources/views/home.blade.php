@extends('layouts.app')

@section('title', 'Home - DASAR SALUYU')

@section('content')
<!-- HERO SECTION dengan 1 background -->
<div class="relative min-h-screen bg-cover bg-center parallax" style="background-image: url('/images/background.jpg');">
    <!-- Overlay -->
    <div class="absolute inset-0 fade-overlay flex flex-col justify-center items-center text-center px-8">
        <div class="fade-in">
            <h1 class="text-white text-9xl md:text-10xl font-serif mb-6 tracking-widest drop-shadow-2xl">
                DASAR SALUYU
            </h1>
            <p class="text-white text-xl md:text-2xl drop-shadow-lg">

                Furniture Murah dan Berkualitas.<br>
                Find Your Best Furniture Here!
            </p>
        </div>
    </div>
</div>

<!-- ABOUT SECTION -->
<section id="about" class="max-w-7xl mx-auto my-20 px-6 scroll-mt-24">

    <div style="
        max-width: 1300px; 
        margin: auto; 
        background: #d7d4cdff; 
        padding: 50px; 
        border-radius: 40px; 
        box-shadow: 0 20px 45px rgba(0,0,0,0.07);
        display: flex; 
        flex-direction: row;
        gap: 50px; 
        align-items: center;
        transition: all .5s ease;
    " 
    class="fade-in"
    onmouseover="this.style.transform='translateY(-8px)'; this.style.boxShadow='0 30px 60px rgba(0,0,0,0.12)'"
    onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 20px 45px rgba(0,0,0,0.07)'"
    >

        <!-- IMAGE -->
        <img src='{{ asset("images/about us.jpg") }}' 
            style="
                width: 48%; 
                border-radius: 30px; 
                object-fit: cover; 
                height: 400px;
                box-shadow: 0 12px 25px rgba(0,0,0,0.08);
                transition: all .6s ease;
            "
            onmouseover="this.style.transform='scale(1.03)'"
            onmouseout="this.style.transform='scale(1)'"
        >

        <!-- TEXT -->
        <div style="width: 52%; line-height: 1.8;">

            <h2 style="
                font-size: 32px; 
                margin-bottom: 10px; 
                font-family: 'Playfair Display', serif; 
                letter-spacing: 1px;
                color: #493e2c;
                opacity: 0.9;
            ">
                ABOUT <em style="font-style: italic; color:#b89f7a">US</em>
            </h2>

            <div style="height: 2px; width: 100px; background:#cbb89d; margin: 25px 0;"></div>

            <p style="font-size: 17px; color: #5a4f3c;">
                <strong>DASAR SALUYU</strong>: furnitur premium fondasi ketenangan ruang hidup Anda. 
                <strong>Dasar</strong> berarti pondasi kokoh, 
                <strong>Saluyu</strong> berarti keharmonisan. Kami menciptakan investasi jangka panjang dengan desain elegan dan daya tahan yang diwariskan.
            </p>

            <p style="font-size: 17px; color: #5a4f3c; margin-top: 20px;">
                Kami menolak produksi massal dan mengutamakan kualitas abadi. 
                Setiap produk adalah kolaborasi eksklusif desainer kontemporer dan pengrajin lokal Indonesia.
            </p>

            <p style="font-size: 17px; color: #5a4f3c; margin-top: 20px;">
                Kayu kami bersumber etis. Teknik pertukangan kami teruji. 
                Ini adalah warisan fungsionalitas cerdas.
            </p>
        </div>
    </div>
</section>


<section class="max-w-7xl mx-auto px-6 mb-20 grid grid-cols-1 md:grid-cols-3 gap-8">

    <!-- COZY CORNERS -->
    <a href="{{ route('products', ['category' => 'Cozy Corners']) }}" 
       class="relative group rounded-3xl overflow-hidden cursor-pointer shadow-lg"
       data-aos="fade-up">

        <img src="{{ asset('images/cozy corners.jpg') }}" alt="Cozy Corners" 
             class="rounded-3xl w-full h-48 object-cover group-hover:brightness-75 transition" />

        <div class="absolute top-3 left-3 bg-white rounded-full px-3 py-1 text-xs font-semibold z-10">01</div>

        <h3 class="absolute bottom-4 left-4 text-white italic font-serif text-lg z-10 group-hover:text-beige-600 transition">
            Cozy Corners
        </h3>
    </a>

    <!-- BREW & CHILL TABLES -->
    <a href="{{ route('products', ['category' => 'Brew & Chill Tables']) }}" 
       class="relative group rounded-3xl overflow-hidden cursor-pointer shadow-lg"
       data-aos="fade-up" data-aos-delay="150">

        <img src="{{ asset('images/brewchill.jpeg') }}" alt="Brew & Chill Tables" 
             class="rounded-3xl w-full h-48 object-cover group-hover:brightness-75 transition" />

        <div class="absolute top-3 left-3 bg-white rounded-full px-3 py-1 text-xs font-semibold z-10">02</div>

        <h3 class="absolute bottom-4 left-4 text-white italic font-serif text-lg z-10 group-hover:text-beige-600 transition">
            Brew & Chill Tables
        </h3>
    </a>

    <!-- DREAMY LINENS -->
    <a href="{{ route('products', ['category' => 'Dreamy Linens']) }}" 
       class="relative group rounded-3xl overflow-hidden cursor-pointer shadow-lg"
       data-aos="fade-up" data-aos-delay="300">

        <img src="{{ asset('images/dreamy linens.jpg') }}" alt="Dreamy Linens" 
             class="rounded-3xl w-full h-48 object-cover group-hover:brightness-75 transition" />

        <div class="absolute top-3 left-3 bg-white rounded-full px-3 py-1 text-xs font-semibold z-10">03</div>

        <h3 class="absolute bottom-4 left-4 text-white italic font-serif text-lg z-10 group-hover:text-beige-600 transition">
            Dreamy Linens
        </h3>
    </a>

</section>



    <!-- View All Products Button -->
    <div class="text-center mt-12">
        <a href="{{ route('products') }}"
           class="inline-block px-8 py-4 bg-[#493e2c] text-white rounded-full font-medium hover:bg-[#3a3024] transition-colors shadow-lg hover:shadow-xl">
            Explore All Collections
        </a>
    </div>
</section>
@endsection
