<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Majalah Online</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- MDB CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/9.1.0/mdb.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    @stack('styles')

    <style>
        .navbar {
            border-bottom: 2px solid #C11D1B !important;
        }

        body {
            background-color: #fff;
            padding-top: 80px; /* TAMBAHKAN INI */
        }

        .search-input {
            border: 1px solid #C11D1B;
            color: #C11D1B;
        }

        /* Semua tombol jadi bulet */
        .btn,
        .btn-sm,
        .btn-danger,
        .btn-outline-danger,
        .btn-link {
            border-radius: 50px !important;
            border-width: 2px !important;
            font-weight: 500;
            padding: 6px 18px;
        }

        /* Danger button */
        .btn-danger {
            background-color: #C11D1B !important;
            border-color: #C11D1B !important;
            color: #fff !important;
        }

        .btn-danger:hover {
            background-color: #a81816 !important;
            border-color: #a81816 !important;
        }

        /* Outline danger */
        .btn-outline-danger {
            color: #C11D1B !important;
            border-color: #C11D1B !important;
            background-color: transparent !important;
        }

        .btn-outline-danger:hover {
            background-color: #C11D1B !important;
            color: #fff !important;
        }

        /* Link button (Sign In / Sign Up / Logout) */
        .btn-link {
            border: 2px solid #C11D1B !important;
            color: #C11D1B !important;
            text-decoration: none !important;
        }

        .btn-link:hover {
            background-color: #C11D1B !important;
            color: #fff !important;
        }
    </style>
</head>

<body>

    <!-- Navbar - TAMBAHKAN fixed-top di sini -->
    <nav class="navbar navbar-expand-lg bg-body-tertiary fixed-top shadow">
        <div class="container">
            <a class="navbar-brand" href="#">
                <img src="{{ asset('images/logo.svg') }}" height="80" alt="Logo">
            </a>

            <!-- Toggle button -->
            <button class="navbar-toggler" type="button" data-mdb-toggle="collapse" data-mdb-target="#navbarContent"
                aria-controls="navbarContent" aria-expanded="false" aria-label="Toggle navigation">
                <i class="fas fa-bars"></i>
            </button>

            <div class="collapse navbar-collapse" id="navbarContent">
                <!-- Search -->
                <form class="d-flex flex-grow-1 mx-3">
                    <input type="search" class="form-control rounded-pill me-2 search-input"
                        placeholder="Search Product, Magazine Title, or Author">
                    <button class="btn btn-danger rounded-pill" type="submit">
                        <i class="fas fa-search"></i>
                    </button>
                </form>

                <!-- Login/Signup -->
                <div class="d-flex align-items-center">
                    @guest
                        <a href="{{ url('/login') }}" class="btn btn-link px-3 me-2">
                            <i class="fas fa-sign-in-alt me-1"></i> Sign In
                        </a>
                        <a href="{{ url('/signup') }}" class="btn btn-link px-3 me-2">
                            <i class="fas fa-user-plus me-1"></i> Sign Up
                        </a>
                    @endguest

                    @auth
                        <form action="{{ route('user.logout') }}" method="POST" style="display:inline;">
                            @csrf
                            <button type="submit" class="btn btn-danger">Logout</button>
                        </form>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <main class="py-4">
        @yield('content')
    </main>

    <!-- Button ke halaman liked -->
    @auth
    <div class="text-center my-4">
        <a href="{{ route('magazines.liked') }}" class="btn btn-outline-danger">
            <i class="bi bi-heart-fill text-danger"></i> View Liked Magazines
        </a>
    </div>
    @endauth

    <!-- Footer -->
    <footer class="text-center py-3" style="background-color:#C11D1B;">
        <p class="mb-0" style="color:white;">&copy; 2025 Snappy - Pages</p>
    </footer>

    <!-- JS -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="{{ asset('js/chart.js') }}"></script>

    {{-- Tempat semua script tambahan dari view --}}
    @stack('scripts')
</body>
</html>