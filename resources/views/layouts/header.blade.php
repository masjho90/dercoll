<header id="header" class="fixed-top">
    <div class="container d-flex align-items-center">
        <a href="{{ url('/') }}" class="logo me-auto"><img src="assets/img/derra.png" alt=""
                class="img-fluid"></a>
        <h1 class="logo me-auto"><a href="{{ url('/') }}"><span>Derra </span>Collection</a></h1>

        <nav id="navbar" class="navbar order-last order-lg-0">
            <ul>
                <li><a class="nav-link {{ $title === 'Home' ? 'active' : '' }}" href="/">Beranda</a></li>
                <li><a class="nav-link {{ $title === 'PRODUK' ? 'active' : '' }}" href="/produk">Produk</a></li>

                {{-- <li class="dropdown"><a href="#"><span>Tentang</span> <i class="bi bi-chevron-down"></i></a>
            <ul>
              <li><a href="about.html">Profil</a></li>
              <li><a href="team.html">Tim</a></li>
            </ul>
          </li> --}}
                <li><a class="nav-link {{ $title === 'Profil' ? 'active' : '' }}" href="/profil">Profil</a></li>
                <li><a class="nav-link {{ $title === 'Kategori' ? 'active' : '' }}" href="/categories">Kategori</a>
                </li>
                <li><a class="nav-link {{ $title === 'Galeri' ? 'active' : '' }}" href="/galeri">Galeri</a></li>

            </ul>
            <i class="bi bi-list mobile-nav-toggle"></i>
        </nav>

        <ul class="navbar-nav ms-auto">
            @auth
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button"
                        data-bs-toggle="dropdown" aria-expanded="false">
                        Selamat Datang, {{ auth()->user()->name }}
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                        <li><a class="dropdown-item" href="/dashboard"><i class="bi bi-layout-text-sidebar-reverse"></i> My
                                Dashboard</a></li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li>
                            <form action="/logout" method="post">
                                @csrf
                                <button type="submit" class="dropdown-item"><i class="bi bi-box-arrow-right"></i>
                                    Keluar</button>
                            </form>
                    </ul>
                </li>
            @endauth
        </ul>
    </div>
</header>
