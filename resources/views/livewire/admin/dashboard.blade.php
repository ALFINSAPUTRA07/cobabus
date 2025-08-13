<h1>Halaman Admin</h1>
<p>Selamat datang {{ auth()->user()->name }}</p>
<a href="{{ route('logout') }}" 
   onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
   Logout
</a>
<form id="logout-form" method="POST" action="{{ route('logout') }}">
    @csrf
</form>
