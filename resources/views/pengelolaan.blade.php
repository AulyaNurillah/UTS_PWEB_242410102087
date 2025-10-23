@extends('layouts.app')

@section('title', 'Pengelolaan - TravelOke')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="text-center mb-10">
        <h1 class="text-4xl font-bold text-blue-900 mb-2">Pengelolaan TravelOke</h1>
        <p class="text-gray-800">Kelola tiket, hotel, dan destinasi wisata dalam satu tempat</p>
    </div>

    <div class="bg-white rounded-2xl p-6 shadow-md mb-8">
        <h2 class="text-2xl font-semibold text-blue-600 mb-4">✈️ Tiket Pesawat</h2>
        <table class="w-full text-left border border-gray-200 rounded-lg">
            <thead class="bg-blue-600 text-white">
                <tr>
                    <th class="px-4 py-3">Tujuan</th>
                    <th class="px-4 py-3">Maskapai</th>
                    <th class="px-4 py-3">Harga</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data['tiket_pesawat'] as $pesawat)
                <tr class="border-t hover:bg-gray-50">
                    <td class="px-4 py-3">{{ $pesawat['tujuan'] }}</td>
                    <td class="px-4 py-3">{{ $pesawat['maskapai'] }}</td>
                    <td class="px-4 py-3 text-blue-600 font-semibold">{{ $pesawat['harga'] }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="bg-white rounded-2xl p-6 shadow-md mb-8">
        <h2 class="text-2xl font-semibold text-blue-600 mb-4">🏨 Hotel</h2>
        <table class="w-full text-left border border-gray-200 rounded-lg">
            <thead class="bg-blue-600 text-white">
                <tr>
                    <th class="px-4 py-3">Nama Hotel</th>
                    <th class="px-4 py-3">Lokasi</th>
                    <th class="px-4 py-3">Harga</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data['hotel'] as $hotel)
                <tr class="border-t hover:bg-gray-50">
                    <td class="px-4 py-3">{{ $hotel['nama'] }}</td>
                    <td class="px-4 py-3">{{ $hotel['lokasi'] }}</td>
                    <td class="px-4 py-3 text-blue-600 font-semibold">{{ $hotel['harga'] }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="bg-white rounded-2xl p-6 shadow-md mb-8">
        <h2 class="text-2xl font-semibold text-blue-600 mb-4">🚆 Tiket Kereta</h2>
        <table class="w-full text-left border border-gray-200 rounded-lg">
            <thead class="bg-blue-600 text-white">
                <tr>
                    <th class="px-4 py-3">Tujuan</th>
                    <th class="px-4 py-3">Kereta</th>
                    <th class="px-4 py-3">Harga</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data['tiket_kereta'] as $kereta)
                <tr class="border-t hover:bg-gray-50">
                    <td class="px-4 py-3">{{ $kereta['tujuan'] }}</td>
                    <td class="px-4 py-3">{{ $kereta['kereta'] }}</td>
                    <td class="px-4 py-3 text-blue-600 font-semibold">{{ $kereta['harga'] }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="bg-white rounded-2xl p-6 shadow-md">
        <h2 class="text-2xl font-semibold text-blue-600 mb-4">🎟️ Destinasi Wisata</h2>
        <table class="w-full text-left border border-gray-200 rounded-lg">
            <thead class="bg-blue-600 text-white">
                <tr>
                    <th class="px-4 py-3">Nama Aktivitas</th>
                    <th class="px-4 py-3">Harga</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data['aktivitas'] as $aktivitas)
                <tr class="border-t hover:bg-gray-50">
                    <td class="px-4 py-3">{{ $aktivitas['nama'] }}</td>
                    <td class="px-4 py-3 text-blue-600 font-semibold">{{ $aktivitas['harga'] }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
