@extends('layouts.app')

@section('title', 'Profile - TravelOke')

@section('content')
<div class="container mx-auto px-4 py-12">
  <div class="text-center mb-10">
    <h1 class="text-4xl font-bold text-blue-600 mb-2">Profil Pengguna</h1>
    <p class="text-gray-600 text-lg">Informasi akun dan aktivitas perjalanan Anda</p>
  </div>

  <div class="max-w-5xl mx-auto grid grid-cols-1 lg:grid-cols-3 gap-8">

    <div class="bg-white rounded-2xl p-6 shadow text-center">
      <div class="w-28 h-28 mx-auto rounded-full bg-blue-600 flex items-center justify-center text-white text-3xl font-bold mb-4">
        {{ strtoupper(substr($username, 0, 1)) }}
      </div>
      <h2 class="text-2xl font-bold text-gray-800">{{ $username }}</h2>
      <p class="text-gray-500 mb-6">Member Premium</p>

      <div class="space-y-3 text-left text-sm">
        <p><span class="font-semibold text-gray-700">Email:</span> {{ strtolower($username) }}@traveloke.com</p>
        <p><span class="font-semibold text-gray-700">Telepon:</span> +62 812-3456-7890</p>
        <p><span class="font-semibold text-gray-700">Lokasi:</span> Jakarta, Indonesia</p>
      </div>

      <button class="mt-6 w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 rounded-lg transition text-sm">
        Edit Profil
      </button>
    </div>

    <div class="lg:col-span-2 space-y-8">

      <div>
        <h3 class="text-xl font-semibold text-blue-600 mb-4 border-b-2 border-blue-500 inline-block">Statistik Perjalanan</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
          <div class="bg-white rounded-xl shadow p-5 text-center">
            <div class="text-3xl font-bold text-gray-800">2</div>
            <p class="text-gray-600 text-sm">Total Perjalanan</p>
          </div>
          <div class="bg-white rounded-xl shadow p-5 text-center">
            <div class="text-3xl font-bold text-gray-800">8</div>
            <p class="text-gray-600 text-sm">Destinasi</p>
          </div>
          <div class="bg-white rounded-xl shadow p-5 text-center">
            <div class="text-3xl font-bold text-gray-800">550</div>
            <p class="text-gray-600 text-sm">Poin</p>
          </div>
        </div>
      </div>

      <div>
        <h3 class="text-xl font-semibold text-blue-600 mb-4 border-b-2 border-blue-500 inline-block">Aktivitas Terakhir</h3>
        <div class="space-y-3">
          <div class="bg-white rounded-xl shadow p-4 border-l-4 border-blue-500">
            <p class="text-sm text-gray-500">2 hari yang lalu</p>
            <p class="font-semibold text-gray-800 text-sm">Booking Wisata Bali Berhasil</p>
          </div>
          <div class="bg-white rounded-xl shadow p-4 border-l-4 border-blue-500">
            <p class="text-sm text-gray-500">5 hari yang lalu</p>
            <p class="font-semibold text-gray-800 text-sm">Memberikan Review Destinasi</p>
          </div>
        </div>
      </div>

    </div>
  </div>
</div>
@endsection
