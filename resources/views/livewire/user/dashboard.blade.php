
 <h1 class="text-2xl font-bold mb-4">Dashboard User</h1>
    <p>Selamat datang {{ auth()->user()->name }}</p>
    <class="p-4"bg-white shadow rounded>

    <nav class="space-y-2">
        <!-- Halaman Jadwal -->
        <a href="{{ route('user.jadwal') }}"
           class="block px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600">
           🚌 Lihat Jadwal Bus
        </a>

        <!-- Halaman Pembayaran -->
        <a href="{{ route('pembayaran.create', ['booking_id' => 1]) }}"
           class="block px-4 py-2 bg-green-500 text-white rounded hover:bg-green-600">
           💳 Pembayaran
        </a>

        <!-- Status Pemesanan -->
        <a href="{{ route('user.status') }}"
           class="block px-4 py-2 bg-yellow-500 text-white rounded hover:bg-yellow-600">
           📋 Status Pemesanan
        </a>

        <!-- Logout -->
        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="mt-4">
            @csrf
            <button type="submit"
                class="w-full px-4 py-2 bg-red-500 text-white rounded hover:bg-red-600">
                🚪 Logout
            </button>
        </form>
    </nav>

