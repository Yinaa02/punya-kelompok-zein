@extends('layouts.app')

@section('title', 'Information Use')

@section('content')

{{-- Premium Headings + Clean Typography --}}
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600&family=Playfair+Display:wght@600&display=swap" rel="stylesheet">

<style>
    .legal-title {
        font-family: 'Playfair Display', serif;
        font-size: 42px;
        font-weight: 600;
        color: #1e1e1e;
        margin-bottom: 16px;
    }
    .section-title {
        font-family: 'Playfair Display', serif;
        font-size: 24px;
        margin-top: 40px;
        margin-bottom: 10px;
        color: #1e1e1e;
    }
    .legal-text {
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 17px;
        line-height: 1.85;
        color: #474747;
        max-width: 850px;
    }
    .legal-container {
        max-width: 900px;
        margin: 0 auto;
        padding: 60px 22px;
    }
</style>

<div class="legal-container" data-aos="fade-up">

    <h1 class="legal-title">Information Use</h1>

    <p class="legal-text">
        Dokumen ini menjelaskan bagaimana setiap informasi yang Anda berikan digunakan 
        dalam ekosistem layanan Dasar Saluyu.  
        Tujuan kami sederhana: memberikan pengalaman yang lebih halus, relevan, dan personal —  
        <em>without compromising your trust.</em>
    </p>

    <h2 class="section-title">1. Tujuan Penggunaan Informasi</h2>
    <p class="legal-text">
        Informasi yang Anda berikan digunakan untuk mendukung operasional dan pengalaman pelanggan, seperti:
        <br>• Transaction processing  
        <br>• Customer support  
        <br>• Product improvement  
        <br>• Personalized recommendations  
        <br>• Delivery arrangements  
        <br>• Service optimization  
        <br><br>
        Everything is designed for clarity, efficiency, and meaningful relevance.
    </p>

    <h2 class="section-title">2. Optimalisasi Pengalaman</h2>
    <p class="legal-text">
        Kami menganalisis data agregat untuk memahami kebutuhan pelanggan, membaca pola, 
        dan meningkatkan performa sistem secara keseluruhan.  
        <em>This helps us refine our products so they truly fit your lifestyle.</em>
    </p>

    <h2 class="section-title">3. Komunikasi</h2>
    <p class="legal-text">
        Kami dapat menghubungi Anda terkait informasi penting seperti:
        <br>• Status pemesanan  
        <br>• Penjadwalan pengiriman  
        <br>• Pembaruan produk  
        <br>• Penawaran khusus  
        <br>• Customer service follow-up  
        <br><br>
        No spam — hanya komunikasi yang relevan dan bermanfaat.
    </p>

    <h2 class="section-title">4. Pengendalian Data</h2>
    <p class="legal-text">
        Anda memiliki kendali penuh atas informasi Anda.  
        Termasuk hak untuk:
        <br>• Mengatur preferensi komunikasi  
        <br>• Meminta perubahan atau penghapusan data  
        <br>• Menonaktifkan personalisasi pengalaman  
        <br><br>
        <em>Your data, your rules — always.</em>
    </p>

    <h2 class="section-title">5. Batasan Penggunaan</h2>
    <p class="legal-text" style="padding-bottom: 40px;">
        Kami tidak menggunakan informasi Anda untuk:
        <br>• Menjual data ke pihak luar  
        <br>• Memberikan akses untuk iklan tidak relevan  
        <br>• Aktivitas yang tidak transparan  
        <br><br>
        Integrity is part of our identity — dan itu mencakup bagaimana kami menjaga data Anda.
    </p>

</div>

@endsection
