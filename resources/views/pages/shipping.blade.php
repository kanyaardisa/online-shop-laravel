@extends('layouts.main')

@section('title', 'Shipping & Returns | ANYA STORE')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <h2 class="fw-light mb-5 text-center text-uppercase" style="letter-spacing: 3px;">Shipping & Returns</h2>
            
            <div class="mb-5">
                <h5 class="fw-bold small text-uppercase mb-3">Shipping Policy</h5>
                <p class="text-muted lh-lg">Semua pesanan diproses dalam 1-2 hari kerja. Kami menyediakan pengiriman standar dan ekspres ke seluruh Indonesia. Nomor pelacakan akan dikirimkan via email segera setelah paket diserahkan ke kurir.</p>
            </div>

            <div class="mb-5">
                <h5 class="fw-bold small text-uppercase mb-3">Returns & Exchanges</h5>
                <p class="text-muted lh-lg">Kami menerima pengembalian produk dalam waktu 7 hari setelah barang diterima. Syaratnya, produk harus dalam kondisi asli, belum dipakai, dan label masih terpasang lengkap. Biaya pengiriman pengembalian ditanggung oleh pembeli, kecuali jika terjadi kesalahan pengiriman dari pihak kami.</p>
            </div>

            <div class="text-center mt-5">
                <a href="{{ route('pages.contact') }}" class="btn btn-outline-dark rounded-0 px-4 py-2 small text-uppercase">Butuh Bantuan Lebih?</a>
            </div>
        </div>
    </div>
</div>
@endsection