@extends('layouts.app')

@section('title', 'Privacy Policy')

@section('content')

{{-- Elegan & Minimal Fonts --}}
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
        margin-top: 42px;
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

    <h1 class="legal-title">Privacy Policy</h1>

    <p class="legal-text">
        Privasi Anda adalah prioritas kami. Dokumen ini menjelaskan bagaimana kami mengumpulkan,
        menggunakan, dan melindungi informasi pribadi Anda.  
        Kami memperlakukan setiap data dengan penuh hormat dan kehati-hatian — 
        <em>with responsibility, clarity, and care.</em>
    </p>

    <h2 class="section-title">1. Informasi yang Kami Kumpulkan</h2>
    <p class="legal-text">
        Kami dapat mengumpulkan data yang diperlukan untuk proses layanan, seperti:
        <br>• Nama dan informasi kontak  
        <br>• Alamat pengiriman  
        <br>• Preferensi belanja  
        <br>• Data perangkat dan aktivitas akses situs  
        <br><br>
        We only collect what’s essential — never more than we need.
    </p>

    <h2 class="section-title">2. Bagaimana Kami Menggunakan Informasi Anda</h2>
    <p class="legal-text">
        Data Anda digunakan untuk mendukung pengalaman yang lebih baik, termasuk:
        <br>• Memproses dan mengirimkan pesanan  
        <br>• Mengirimkan konfirmasi & update pengiriman  
        <br>• Meningkatkan kualitas layanan dan navigasi situs  
        <br>• Memberikan rekomendasi yang relevan  
        <br>• Keperluan analitik internal  
        <br><br>
        We don’t sell your data — not now, not ever.
    </p>

    <h2 class="section-title">3. Data Security</h2>
    <p class="legal-text">
        Kami menggunakan sistem pengamanan berlapis seperti enkripsi, firewall, dan kontrol akses
        untuk menjaga data Anda tetap aman.  
        Meski tidak ada sistem yang 100% sempurna, kami mengambil setiap langkah yang wajar untuk memastikan keamanan informasi Anda.  
        <em>Your data deserves protection — and we take that seriously.</em>
    </p>

    <h2 class="section-title">4. Cookies & Tracking</h2>
    <p class="legal-text">
        Website kami dapat menggunakan cookies untuk meningkatkan kenyamanan dan personalisasi pengalaman Anda.  
        Teknologi ini membantu kami memahami preferensi Anda, sehingga layanan dapat berjalan lebih smooth dan relevan.  
        <br><br>
        You’re free to manage or disable cookies anytime through your browser settings.
    </p>

    <h2 class="section-title">5. Hak Anda</h2>
    <p class="legal-text">
        Anda memiliki kendali penuh atas data Anda, termasuk hak untuk:
        <br>• Meminta salinan data pribadi  
        <br>• Memperbarui atau memperbaiki informasi  
        <br>• Menghapus akun atau data tertentu  
        <br>• Mengatur atau menolak penggunaan cookies  
        <br><br>
        We respect your rights — your data, your control.
    </p>

    <h2 class="section-title">6. Pihak Ketiga</h2>
    <p class="legal-text">
        Kami dapat bekerja sama dengan layanan pengiriman, payment gateway, atau penyedia analitik.  
        Mereka hanya menerima data operasional yang diperlukan — tidak lebih, tidak kurang.  
        <em>We share responsibly, only when it enables your experience.</em>
    </p>

    <h2 class="section-title">7. Pembaruan Kebijakan</h2>
    <p class="legal-text" style="padding-bottom: 40px;">
        Privacy Policy ini dapat diperbarui sewaktu-waktu sesuai kebutuhan operasional atau regulasi terbaru.  
        Dengan terus menggunakan platform kami, Anda dianggap menyetujui versi terbaru dari kebijakan ini.
    </p>

</div>

@endsection