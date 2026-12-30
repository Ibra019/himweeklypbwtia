<nav class="navbar bg-light">
  <div class="container-fluid">

    <a class="navbar-brand" href="/">PBW TI A | Backend</a>

    <div class="d-flex align-items-center">

      @auth
        <span class="me-3">
          Halo, {{ auth()->user()->name }}
        </span>
      @endauth

      <button class="navbar-toggler" type="button"
              data-bs-toggle="offcanvas"
              data-bs-target="#offcanvasNavbar"
              aria-controls="offcanvasNavbar"
              aria-label="Buka menu">

        <span class="navbar-toggler-icon"></span>
      </button>

    </div>

    <div class="offcanvas offcanvas-end"
         tabindex="-1"
         id="offcanvasNavbar"
         aria-labelledby="offcanvasNavbarLabel">

      <div class="offcanvas-header">

        <h5 class="offcanvas-title" id="offcanvasNavbarLabel">
          PBW TI A
        </h5>

        <button type="button" class="btn-close"
                data-bs-dismiss="offcanvas"
                aria-label="Close">
        </button>

      </div>

      <div class="offcanvas-body">

        @auth
          <div class="alert alert-success">
            Selamat datang, {{ auth()->user()->name }}
          </div>
        @endauth

        <ul class="navbar-nav justify-content-end flex-grow-1 pe-3">

          <li class="nav-item">
            <a class="nav-link active"
               aria-current="page"
               href="{{ route('mahasiswa') }}">
              Dashboard
            </a>
          </li>

          <li class="nav-item">
            <a class="nav-link" href="{{ route('mahasiswa') }}">
              Data Mahasiswa
            </a>
          </li>

          <li class="nav-item">
            <a class="nav-link disabled" aria-disabled="true">
              Data Dosen
            </a>
          </li>

          <li class="nav-item dropdown">

            <a class="nav-link dropdown-toggle"
               href="#"
               role="button"
               data-bs-toggle="dropdown"
               aria-expanded="false">
              Dropdown
            </a>

            <ul class="dropdown-menu">
              <li>
                <a class="dropdown-item" href="#">Action</a>
              </li>

              <li>
                <a class="dropdown-item" href="#">Another action</a>
              </li>

              <li>
                <hr class="dropdown-divider">
              </li>

              <li>
                <a class="dropdown-item" href="#">Something else here</a>
              </li>
            </ul>

          </li>

          <li class="nav-item">
            <a class="nav-link" href="/">
              Kembali ke Frontend
            </a>
          </li>

        </ul>

        <form action="{{ route('mahasiswa') }}"
              method="GET"
              class="d-flex mt-3"
              role="search">

          <input class="form-control me-2"
                 type="search"
                 name="search"
                 placeholder="Search"
                 aria-label="Search">

          <button class="btn btn-outline-success" type="submit">
            Search
          </button>

        </form>

        <hr>

        @auth
          <form action="{{ route('logout') }}" method="POST">

            @csrf

            <button type="submit" class="btn btn-danger w-100">
              Logout
            </button>

          </form>
        @endauth

      </div>
    </div>
  </div>
</nav>