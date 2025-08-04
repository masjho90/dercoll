<nav id="sidebarMenu" class="col-md-3 col-lg-2 d-md-block bg-light sidebar collapse">
    <div class="position-sticky pt-3">
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link {{ Request::is('dashboard') ? 'active' : '' }}" aria-current="page" href="/dashboard">
                    <span data-feather="home"></span>
                    Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ Request::is('dashboard/produks*') ? 'active' : '' }}" href="/dashboard/produks">
                    {{-- untuk penjelasan tanda * setelah dashboard/posts itu artinya setelah fungsi yang di maksud akan tetap aktif dan kasus di sini yaitu setelah dashbord post maka aktif page setelahnya --}}
                    <span data-feather="file-text"></span>
                    Postingan
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ Request::is('dashboard/galeri*') ? 'active' : '' }}" href="/dashboard/galeri">
                    {{-- untuk penjelasan tanda * setelah dashboard/posts itu artinya setelah fungsi yang di maksud akan tetap aktif dan kasus di sini yaitu setelah dashbord post maka aktif page setelahnya --}}
                    <span data-feather="image"></span>
                    Galeri
                </a>
            </li>
        </ul>
    </div>
</nav>
