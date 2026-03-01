@extends('layouts.app')

@section('title', 'Marketplace Produk Digital Terlengkap')

@section('content')
<div class="space-y-20 pb-20">
    
    {{-- Hero Section --}}
    <section class="relative overflow-hidden bg-white pb-24 lg:pt-24 lg:pb-32">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="text-center">
                <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-brand/10 text-brand text-xs font-bold uppercase tracking-widest mb-6">
                    <span class="relative flex h-2 w-2">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-brand opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-brand"></span>
                    </span>
                    #1 Marketplace Digital di Indonesia
                </span>
                <h1 class="text-4xl md:text-6xl font-extrabold text-gray-900 tracking-tight leading-tight">
                    Solusi Kebutuhan Digital <br/>
                    <span class="text-brand">Cepat, Murah & Terpercaya</span>
                </h1>
                <p class="mt-6 text-lg text-gray-500 max-w-2xl mx-auto leading-relaxed">
                    Code Crush menyediakan berbagai macam produk digital mulai dari pulsa, paket data, voucher game, hingga layanan berlangganan dengan sistem otomatis 24 jam.
                </p>
                <div class="mt-10 flex flex-col sm:flex-row items-center justify-center gap-4">
                    <a href="{{ route('register') }}" class="w-full sm:w-auto px-8 py-4 bg-brand text-white font-bold rounded-2xl hover:bg-brand-dark shadow-lg shadow-brand/30 transition-all hover:-translate-y-1">
                        Mulai Bergabung
                    </a>
                    <a href="{{ route('product.index') }}" class="w-full sm:w-auto px-8 py-4 bg-white text-gray-700 font-bold rounded-2xl border border-gray-200 hover:bg-gray-50 transition-all">
                        Lihat Produk
                    </a>
                </div>
            </div>
        </div>

        {{-- Background Decoration --}}
        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-full h-full -z-0 pointer-events-none">
            <div class="absolute top-0 left-1/4 w-64 h-64 bg-brand/5 rounded-full blur-3xl"></div>
            <div class="absolute bottom-0 right-1/4 w-96 h-96 bg-blue-500/5 rounded-full blur-3xl"></div>
        </div>
    </section>

    {{-- Stats Section --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8 p-8 bg-gray-900 rounded-[2.5rem] shadow-2xl">
            <div class="text-center">
                <p class="text-3xl font-bold text-white uppercase tracking-tight">500k+</p>
                <p class="text-sm text-gray-400 mt-1">Transaksi Berhasil</p>
            </div>
            <div class="text-center border-l border-gray-800">
                <p class="text-3xl font-bold text-white uppercase tracking-tight">100k+</p>
                <p class="text-sm text-gray-400 mt-1">Pengguna Aktif</p>
            </div>
            <div class="text-center border-l border-gray-800">
                <p class="text-3xl font-bold text-white uppercase tracking-tight">24/7</p>
                <p class="text-sm text-gray-400 mt-1">Layanan Otomatis</p>
            </div>
            <div class="text-center border-l border-gray-800">
                <p class="text-3xl font-bold text-white uppercase tracking-tight">50+</p>
                <p class="text-sm text-gray-400 mt-1">Provider Mitra</p>
            </div>
        </div>
    </section>

    {{-- Popular Services --}}
    <section id="services" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-end justify-between mb-12">
            <div>
                <h2 class="text-3xl font-bold text-gray-900 tracking-tight">Produk Terpopuler</h2>
                <p class="text-gray-500 mt-2">Pilih kategori layanan yang Anda butuhkan</p>
            </div>
            <a href="{{ route('product.index') }}" class="text-brand font-bold text-sm hover:underline">Lihat Semua →</a>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
            @php
                $categories = [
                    ['name' => 'Pulsa', 'icon' => '📱', 'color' => 'bg-blue-50'],
                    ['name' => 'Paket Data', 'icon' => '📶', 'color' => 'bg-emerald-50'],
                    ['name' => 'Voucher Game', 'icon' => '🎮', 'color' => 'bg-purple-50'],
                    ['name' => 'Token PLN', 'icon' => '⚡', 'color' => 'bg-amber-50'],
                    ['name' => 'Top Up E-Wallet', 'icon' => '💳', 'color' => 'bg-rose-50'],
                    ['name' => 'Streaming', 'icon' => '🎬', 'color' => 'bg-indigo-50'],
                ];
            @endphp

            @foreach($categories as $cat)
            <div class="group cursor-pointer p-6 rounded-[2rem] {{ $cat['color'] }} border border-transparent hover:border-brand/20 transition-all hover:shadow-xl hover:shadow-brand/5 text-center">
                <div class="text-4xl mb-4 transform group-hover:scale-110 transition-transform">{{ $cat['icon'] }}</div>
                <h3 class="text-sm font-bold text-gray-800">{{ $cat['name'] }}</h3>
            </div>
            @endforeach
        </div>
    </section>

    {{-- Why Choose Us --}}
    <section class="bg-gray-50 py-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl font-bold text-gray-900">Mengapa Memilih Code Crush?</h2>
                <p class="text-gray-500 mt-4">Kami mengutamakan pengalaman terbaik bagi setiap mitra dan pelanggan.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
                <div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100">
                    <div class="w-12 h-12 bg-brand/10 text-brand rounded-2xl flex items-center justify-center mb-6">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Sangat Cepat</h3>
                    <p class="text-gray-500 leading-relaxed text-sm">Sistem kami terintegrasi langsung dengan provider, memastikan produk sampai dalam hitungan detik setelah pembayaran.</p>
                </div>

                <div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100">
                    <div class="w-12 h-12 bg-emerald-100 text-emerald-600 rounded-2xl flex items-center justify-center mb-6">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Keamanan Terjamin</h3>
                    <p class="text-gray-500 leading-relaxed text-sm">Setiap transaksi dienkripsi dengan standar keamanan tinggi. Data privasi Anda adalah prioritas utama kami.</p>
                </div>

                <div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100">
                    <div class="w-12 h-12 bg-amber-100 text-amber-600 rounded-2xl flex items-center justify-center mb-6">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Harga Kompetitif</h3>
                    <p class="text-gray-500 leading-relaxed text-sm">Dapatkan harga reseller terbaik untuk dijual kembali atau digunakan sendiri. Hemat setiap hari bersama Code Crush.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- CTA Section --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="relative bg-brand rounded-[3rem] p-8 md:p-16 overflow-hidden">
            <div class="relative z-10 flex flex-col md:flex-row items-center justify-between gap-10 text-center md:text-left">
                <div>
                    <h2 class="text-3xl md:text-4xl font-bold text-white leading-tight">Siap Untuk Memulai Bisnis <br/> Produk Digital Anda?</h2>
                    <p class="text-white/80 mt-4 max-w-lg">Daftar sekarang gratis dan nikmati kemudahan transaksi produk digital dalam satu genggaman.</p>
                </div>
                <a href="{{ route('register') }}" class="px-10 py-5 bg-white text-brand font-extrabold rounded-2xl hover:bg-gray-50 transition-all shadow-xl whitespace-nowrap">
                    Buat Akun Gratis
                </a>
            </div>
            
            {{-- Decorative circles --}}
            <div class="absolute -top-24 -right-24 w-64 h-64 bg-white/10 rounded-full"></div>
            <div class="absolute -bottom-24 -left-24 w-64 h-64 bg-white/10 rounded-full"></div>
        </div>
    </section>

</div>
@endsection

@push('footer')
    @include('layouts.footer')
@endpush
