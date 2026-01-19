<div class="sidebar">

<div class="sidebar-logo">
    <div class="logo-main">SIKAS</div>
    <div class="logo-sub">Sistem Informasi Kasir</div>
</div>

    <!-- MENU -->
    {{-- DAFTAR PRODUK --}}
<a href="{{ route('produk.index') }}"
   class="{{ request()->routeIs('produk.*') ? 'active' : '' }}">
    📦 Daftar Produk
</a>

{{-- KASIR --}}
<a href="{{ route('kasir.index') }}"
   class="{{ request()->routeIs('kasir.*') ? 'active' : '' }}">
    🧾 Kasir
</a>

{{-- KELOLA PRODUK --}}
<a href="{{ route('kelola.index') }}"
   class="{{ request()->routeIs('kelola.*') ? 'active' : '' }}">
    ⚙️ Kelola Produk
</a>

{{-- REKAP HARIAN --}}
<a href="{{ route('transaksi.rekap-harian') }}"
   class="{{ request()->routeIs('transaksi.rekap-harian') ? 'active' : '' }}">
    📊 Rekap Harian
</a>

{{-- RIWAYAT TRANSAKSI --}}
<a href="{{ route('transaksi.index') }}"
   class="{{ request()->routeIs('transaksi.index', 'transaksi.show') ? 'active' : '' }}">
    📄 Riwayat Transaksi
</a>

    <!-- LOGOUT -->
    <form action="{{ route('logout') }}" method="POST" class="logout-form">
        @csrf
        <button type="submit" class="btn-logout">
            🚪 Logout
        </button>
    </form>
</div>
