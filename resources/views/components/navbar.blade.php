<nav class="bg-gray-800 text-white shadow-md">
  <div class="container mx-auto flex items-center justify-between px-4 py-3">
    <a href="{{ route('dashboard', ['username' => request()->query('username')]) }}"
       class="flex items-center space-x-2 text-white text-2xl font-bold hover:opacity-90 transition">
      TravelOke
    </a>

    <div class="flex items-center space-x-6">
      <a href="{{ route('dashboard', ['username' => request()->query('username')]) }}" class="hover:text-blue-300">Dashboard</a>
      <a href="{{ route('pengelolaan', ['username' => request()->query('username')]) }}" class="hover:text-blue-300">Pengelolaan</a>
      <a href="{{ route('profile', ['username' => request()->query('username')]) }}" class="hover:text-blue-300">Profile</a>

      @if(request()->query('username'))
        <a href="{{ route('logout') }}"
           class="bg-red-500 hover:bg-red-600 text-white font-semibold px-4 py-2 rounded-md transition">
          Logout
        </a>
      @else
        <a href="{{ route('login') }}"
           class="bg-white text-blue-600 font-semibold px-4 py-2 rounded-md hover:bg-blue-100 transition">
          Login
        </a>
      @endif
    </div>
  </div>
</nav>
