@extends('layouts.app')

@section('title', 'Login - TravelOke')

@section('content')
<body class="min-h-screen flex flex-col bg-white">

    <main class="flex-1 flex items-center justify-center">
        <div class="w-full max-w-md bg-white p-8 rounded-2xl shadow-lg border border-gray-200">
            <h2 class="text-2xl font-bold text-center text-blue-700 mb-2">Selamat Datang di TravelOke!</h2>
            <p class="text-center text-gray-600 mb-6">Silahkan masukkan Username dan Password!</p>

            @if(session('error'))
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-3 mb-5 rounded">
                {{ session('error') }}
            </div>
            @endif

            <form action="{{ route('login.process') }}" method="POST" class="space-y-5">
                @csrf
                <div>
                    <label for="username" class="block text-gray-700 font-medium mb-1">Username</label>
                    <input type="text" id="username" name="username"
                           class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none transition"
                           placeholder="Masukkan username" required autofocus>
                </div>

                <div>
                    <label for="password" class="block text-gray-700 font-medium mb-1">Password</label>
                    <input type="password" id="password" name="password"
                           class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none transition"
                           placeholder="Masukkan password" required>
                </div>

                <button type="submit"
                        class="w-full bg-blue-600 text-white font-semibold py-3 rounded-lg hover:bg-blue-700 transition transform hover:-translate-y-1 shadow-md">
                    Login
                </button>
            </form>
        </div>
    </main>
</body>
@endsection
