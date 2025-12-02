@extends('layouts.app')

@section('title', 'Terms & Conditions')

@section('content')

{{-- Fonts --}}
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600&family=Playfair+Display:wght@600&display=swap" rel="stylesheet">

<style>
    .legal-title {
        font-family: 'Playfair Display', serif;
        font-size: 44px;
        font-weight: 600;
        color: #1f1f1f;
        margin-bottom: 18px;
    }
    .section-title {
        font-family: 'Playfair Display', serif;
        font-size: 26px;
        margin-top: 48px;
        margin-bottom: 12px;
        color: #1f1f1f;
    }
    .legal-text {
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 17px;
        line-height: 1.85;
        color: #474747;
        max-width: 830px;
    }
    .legal-container {
        max-width: 900px;
        margin: 0 auto;
        padding: 60px 20px;
    }
</style>

<div class="legal-container" data-aos="fade-up">

    <h1 class="legal-title">Terms & Conditions</h1>

    <p class="legal-text">
        Selamat datang di <strong>Dasar Saluyu</strong>. Dengan mengakses layanan kami—baik website, katalog digital,
        maupun platform komunikasi lainnya—Anda menyetujui untuk mengikuti dan terikat pada seluruh ketentuan
        dalam dokumen ini.  
        Kami merancang Terms & Conditions ini untuk menjaga kejelasan, keamanan, dan kenyamanan Anda dalam setiap interaksi dengan brand kami.
    </p>

    <h2 class="section-title">1. Penggunaan Layanan</h2>
    <p class="legal-text">
        Platform kami hanya boleh digunakan untuk kepentingan pribadi dan non-komersial.  
        Please use our platform responsibly — tanpa penyalahgunaan, tindakan merugikan, atau upaya mengakses sistem secara tidak sah.  
        Segala tindakan yang mengancam stabilitas sistem atau merugikan pengguna lain akan dihentikan dengan tegas.
    </p>

    <h2 class="section-title">2. Hak Kekayaan Intelektual</h2>
    <p class="legal-text">
        Seluruh konten dalam website Dasar Saluyu—including designs, photos, product layouts, visual assets,
        and brand identity—merupakan milik eksklusif kami.  
        You may not copy, reproduce, or redistribute any content without written approval.  
        Kami menjaga integritas brand demi konsistensi visual dan kualitas pengalaman pengguna.
    </p>

    <h2 class="section-title">3. Ketentuan Pembelian</h2>
    <p class="legal-text">
        Pesanan dianggap final setelah pembayaran berhasil diproses.  
        Setiap produk kami dibuat melalui proses craftsmanship, kurasi material, dan quality-control yang ketat.  
        Karena dinamika produksi, kami berhak melakukan penyesuaian terhadap timeline, ketersediaan material,
        atau detail produk sesuai kondisi lapangan.
    </p>

    <h2 class="section-title">4. Harga & Perubahan</h2>
    <p class="legal-text">
        Harga produk dapat berubah sewaktu-waktu mengikuti perkembangan material dan kebijakan internal.  
        We aim to be transparent — no hidden fees, no unexpected charges.
    </p>

    <h2 class="section-title">5. Pembatalan & Pengembalian</h2>
    <p class="legal-text">
        Produk yang sudah memasuki proses produksi tidak dapat dibatalkan, kecuali ditemukan cacat produksi setelah inspeksi.  
        Refund akan diproses berdasarkan kebijakan operasional yang berlaku.  
        Your satisfaction matters, but fairness is equally important.
    </p>

    <h2 class="section-title">6. Batasan Tanggung Jawab</h2>
    <p class="legal-text">
        Dasar Saluyu tidak bertanggung jawab atas kerusakan yang terjadi akibat penggunaan yang tidak sesuai,
        kelalaian perawatan, atau modifikasi independen yang dilakukan di luar rekomendasi kami.  
        We commit to delivering quality — proper care completes the experience.
    </p>

    <h2 class="section-title">7. Pembaruan Terms & Conditions</h2>
    <p class="legal-text" style="padding-bottom: 40px;">
        Kami dapat memperbarui Terms & Conditions ini sewaktu-waktu demi menyesuaikan kebutuhan operasional
        dan regulasi.  
        Dengan terus menggunakan layanan kami, Anda dianggap menyetujui versi terbaru dari dokumen ini.
    </p>

</div>

@endsection
