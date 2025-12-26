<nav class="navbar navbar-expand navbar-light bg-light border-bottom sticky-top py-2">

    <button id="sidebarToggleTop" class="btn btn-link rounded-circle p-2 mr-3" aria-label="Toggle Sidebar">
        <i class="fas fa-bars fa-lg text-secondary"></i>
    </button>


    <ul class="navbar-nav ml-auto align-items-center">

        <li class="nav-item dropdown no-arrow d-sm-none">
            <a class="nav-link dropdown-toggle p-2" href="#" id="searchDropdown" role="button" data-toggle="dropdown"
                aria-haspopup="true" aria-expanded="false" aria-label="Toggle Search">
                <i class="fas fa-search text-secondary"></i>
            </a>
            <div class="dropdown-menu dropdown-menu-right p-3 border-0 shadow-sm" aria-labelledby="searchDropdown">
                <form class="form-inline w-100 navbar-search">
                    <div class="input-group">
                        <input type="text" class="form-control bg-light border" placeholder="Cari..."
                            aria-label="Search" aria-describedby="basic-addon2">
                        <div class="input-group-append">
                            <button class="btn btn-primary" type="button">
                                <i class="fas fa-search fa-sm"></i>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </li>

        <li class="nav-item dropdown no-arrow">
            <a class="nav-link dropdown-toggle d-flex align-items-center p-2" href="#" id="userDropdown" role="button"
                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">

                @php
                    // Ambil nama pengguna atau gunakan 'guest' sebagai seed
                    $avatarSeed = strtolower(Auth::user()->nama ?? 'guest');

                    // URL DiceBear untuk gaya 'micah' (gambar/kartun orang)
                    // URL yang digunakan adalah: https://api.dicebear.com/8.x/micah/svg?seed=...
                    $dicebearUrl = 'https://api.dicebear.com/8.x/micah/svg?seed=' . urlencode($avatarSeed);
                @endphp

                <img class="img-profile rounded-circle mr-2"
                    style="width: 36px; height: 36px; object-fit: cover; border: none;"
                    src="{{ Auth::user()->foto ? asset('storage/' . Auth::user()->foto) : $dicebearUrl }}"
                    alt="User Profile">

                <div class="d-none d-lg-inline text-left">
                    <div class="text-xs text-secondary font-weight-normal line-height-1">Admin</div>
                    <span class="text-dark font-weight-bold">{{ Auth::user()->nama }}</span>
                </div>
            </a>

            <div class="dropdown-menu dropdown-menu-right border shadow-sm mt-2" aria-labelledby="userDropdown"
                style="border-radius: 0.5rem; min-width: 12rem;">

                <a class="dropdown-item" href="#">
                    <i class="fas fa-user fa-sm fa-fw mr-2 text-primary"></i>
                    Profile
                </a>
                <div class="dropdown-divider"></div>

                <form id="logout-form" action="{{ route('loginAdmin.logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="dropdown-item py-2" style="cursor: pointer;">
                        <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-danger"></i>
                        Log Out
                    </button>
                </form>
            </div>

        </li>

    </ul>

</nav>