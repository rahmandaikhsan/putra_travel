<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

    <!-- Sidebar - Brand -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="index.html">
        <div class="sidebar-brand-icon rotate-n-15">
            <i class="fas fa-bus"></i>
        </div>
        <div class="sidebar-brand-text mx-3">PT. Putra Sicincin Travel</div>
    </a>

    <hr class="sidebar-divider my-0">

    <!-- Dashboard -->
    <li class="nav-item active">
        <a class="nav-link" href="{{ route('admin.beranda') }}">
            <i class="fas fa-tachometer-alt"></i>
            <span>Beranda</span>
        </a>
    </li>

    <hr class="sidebar-divider">

    <!-- Modul Kendaraan -->
    <li class="nav-item">
        <a class="nav-link collapsed sidebar-link" href="#" data-toggle="collapse" data-target="#collapseKendaraan"
            aria-expanded="true" aria-controls="collapseKendaraan">
            <i class="fas fa-car-side"></i>
            <span>Modul Kendaraan</span>
        </a>
        <div id="collapseKendaraan" class="collapse" aria-labelledby="headingKendaraan" data-parent="#accordionSidebar">
            <div class="bg-transparent py-2 collapse-inner rounded">
                <a class="sidebar-item" href="{{ route('admin.supir') }}">Sopir</a>
                <a class="sidebar-item" href="{{ route('admin.mobil') }}">Mobil</a>
            </div>
        </div>
    </li>

    <!-- Modul Jadwal -->
    <li class=" nav-item">
        <a class="nav-link collapsed sidebar-link" href="#" data-toggle="collapse" data-target="#collapseJadwal"
            aria-expanded="true" aria-controls="collapseJadwal">
            <i class="fas fa-calendar-alt"></i>
            <span>Modul Jadwal</span>
        </a>
        <div id="collapseJadwal" class="collapse" aria-labelledby="headingJadwal" data-parent="#accordionSidebar">
            <div class="bg-transparent py-2 collapse-inner rounded">
                <a class="sidebar-item" href="{{ route('admin.jadwal.harian') }}">Jadwal Harian</a>
                <a class="sidebar-item" href="{{ route('admin.jadwal.travel') }}">Jadwal Travel</a>
                <a class="sidebar-item" href="{{ route('admin.rute.travel') }}">Rute Travel</a>
            </div>
        </div>
    </li>

    <!-- Modul Transaksi -->
    <li class="nav-item">
        <a class="nav-link collapsed sidebar-link" href="#" data-toggle="collapse" data-target="#collapseTransaksi"
            aria-expanded="true" aria-controls="collapseTransaksi">
            <i class="fas fa-receipt"></i>
            <span>Modul Transaksi</span>
        </a>
        <div id="collapseTransaksi" class="collapse" aria-labelledby="headingTransaksi" data-parent="#accordionSidebar">
            <div class="bg-transparent py-2 collapse-inner rounded">
                <a class="sidebar-item" href="{{ route('admin.penumpang') }}">Data Penumpang</a>
                <a class="sidebar-item" href="{{ route('admin.pemesanan') }}">Data Pemesanan</a>
                <a class="sidebar-item" href="{{ route('admin.pembayaran') }}">Data Pembayaran</a>
            </div>
        </div>
    </li>


    <hr class="sidebar-divider">

    <div class="sidebar-heading">Akun</div>

    <!-- Manajemen User -->
    <li class="nav-item">
        <a class="nav-link" href="{{ route('admin.user') }}">
            <i class="fas fa-users-cog"></i>
            <span>Manajemen User</span>
        </a>
    </li>

    <!-- resources/views/layouts/app.blade.php -->
    <!-- Logout -->
    <li class="nav-item">
        <form id="logout-form" action="{{ route('loginAdmin.logout') }}" method="POST" class="d-inline">
            @csrf
            <a href="#" class="nav-link"
                onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                <i class="fas fa-sign-out-alt"></i>
                <span>Log Out</span>
            </a>
        </form>

    </li>

    <hr class="sidebar-divider d-none d-md-block">

    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>

</ul>