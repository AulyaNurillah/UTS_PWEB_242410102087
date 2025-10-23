@extends('layouts.app')

@section('title', 'Dashboard - TravelOke')

@section('content')
<div class="container mx-auto px-4">

    <div class="bg-gradient-to-r from-gray-800 to-gray-800 text-white rounded-2xl p-8 md:p-12 mb-8 shadow-xl"
         style="background-image: linear-gradient(135deg, gray-800 0%, gray-800 100%); background-size: cover; background-position: center;">
        <div class="text-center">
            <h1 class="text-4xl md:text-5xl font-bold text-gray-300 mb-3">Selamat Datang, {{ $username }}! 🎉</h1>
            <p class="text-xl text-blue-100">Siap untuk petualangan berikutnya? Mari jelajahi destinasi impian Anda</p>
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-12">

        <div class="bg-gradient-to-r from-gray-800 to-gray-800 rounded-2xl p-6 shadow-lg hover:shadow-xl transition transform hover:-translate-y-2 border-l-4 border-blue-600">
            <div class="text-3xl font-bold text-gray-300 mb-1">127+</div>
            <div class="text-gray-300">Destinasi Wisata</div>
        </div>

        <div class="bg-gradient-to-r from-gray-800 to-gray-800 rounded-2xl p-6 shadow-lg hover:shadow-xl transition transform hover:-translate-y-2 border-l-4 border-orange-500">
            <div class="text-3xl font-bold text-gray-300 mb-1">350+</div>
            <div class="text-gray-300">Hotel Partner</div>
        </div>

        <div class="bg-gradient-to-r from-gray-800 to-gray-800 rounded-2xl p-6 shadow-lg hover:shadow-xl transition transform hover:-translate-y-2 border-l-4 border-green-500">
            <div class="text-3xl font-bold text-gray-300 mb-1">100+</div>
            <div class="text-gray-300">Tiket Pesawat</div>
        </div>

        <div class="bg-gradient-to-r from-gray-800 to-gray-800 rounded-2xl p-6 shadow-lg hover:shadow-xl transition transform hover:-translate-y-2 border-l-4 border-yellow-500">
            <div class="text-3xl font-bold text-gray-300 mb-1">200+</div>
            <div class="text-gray-300">Tiket Kereta</div>
        </div>
    </div>

    <div class="mb-8">
        <h2 class="text-3xl font-bold text-gray-800 mb-2 relative inline-block">
            Kenapa Memilih TravelOke?
        </h2>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
        <div class="bg-gradient-to-r from-gray-800 to-gray-800 rounded-2xl p-8 shadow-lg hover:shadow-2xl transition transform hover:-translate-y-3 text-center h-full">
            <h5 class="text-xl font-bold text-gray-300 mb-3">Harga Terbaik</h5>
            <p class="text-gray-300">Dapatkan harga spesial dan promo menarik setiap hari untuk liburan impian Anda</p>
        </div>

        <div class="bg-gradient-to-r from-gray-800 to-gray-800 rounded-2xl p-8 shadow-lg hover:shadow-2xl transition transform hover:-translate-y-3 text-center h-full">
            <h5 class="text-xl font-bold text-gray-300 mb-3">Aman & Terpercaya</h5>
            <p class="text-gray-300">Transaksi aman dengan sistem pembayaran terenkripsi dan customer service 24/7</p>
        </div>

        <div class="bg-gradient-to-r from-gray-800 to-gray-800 rounded-2xl p-8 shadow-lg hover:shadow-2xl transition transform hover:-translate-y-3 text-center h-full">
            <h5 class="text-xl font-bold text-gray-300 mb-3">Booking Cepat</h5>
            <p class="text-gray-300">Proses pemesanan mudah dan cepat, konfirmasi langsung dalam hitungan menit</p>
        </div>
    </div>

    <div class="bg-gradient-to-r from-gray-800 to-gray-800 text-white rounded-2xl p-8 md:p-10 shadow-xl relative overflow-hidden">
        <div class="absolute top-0 right-0 w-64 h-64 bg-white opacity-5 rounded-full -mr-32 -mt-32"></div>
        <div class="absolute bottom-0 left-0 w-48 h-48 bg-white opacity-5 rounded-full -ml-24 -mb-24"></div>
        <div class="relative grid grid-cols-1 md:grid-cols-4 gap-6 items-center">
            <div class="md:col-span-3">
                <h3 class="text-3xl font-bold mb-3">Promo Spesial Bulan Ini!</h3>
                <p class="text-lg mb-4 text-orange-100">Diskon hingga 40% untuk paket wisata pilihan. Buruan booking sebelum kehabisan!</p>
                <a href="{{ route('pengelolaan', ['username' => $username]) }}"
                   class="inline-block bg-white text-orange-600 font-semibold px-8 py-3 rounded-lg hover:bg-gray-100 transition transform hover:-translate-y-1 shadow-lg">
                    Lihat Paket Wisata
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
