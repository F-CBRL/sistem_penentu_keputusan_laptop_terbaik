<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SPK Laptop - WP Admin Panel</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <!-- Custom Premium CSS -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    <!-- Sidebar -->
    <nav id="sidebar">
        <div class="sidebar-header">
            <h4 class="mb-0 fw-bold"><i class="bi bi-laptop"></i> SPK WP</h4>
        </div>

        <ul class="list-unstyled components">
            <li class="{{ request()->is('perhitungan*') || request()->is('/') ? 'active' : '' }}">
                <a href="{{ route('perhitungan.index') }}">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>
            </li>
            <li class="{{ request()->is('kriteria*') ? 'active' : '' }}">
                <a href="{{ route('kriteria.index') }}">
                    <i class="bi bi-list-check"></i> Data Kriteria
                </a>
            </li>
            <li class="{{ request()->is('alternatif*') ? 'active' : '' }}">
                <a href="{{ route('alternatif.index') }}">
                    <i class="bi bi-laptop-fill"></i> Data Alternatif
                </a>
            </li>
            <li class="{{ request()->is('nilai*') ? 'active' : '' }}">
                <a href="{{ route('nilai.index') }}">
                    <i class="bi bi-pencil-square"></i> Input Nilai
                </a>
            </li>
            <hr class="mx-3 my-2" style="border-color: rgba(255,255,255,0.1)">
            <li>
                <a href="{{ route('perhitungan.index') }}">
                    <i class="bi bi-graph-up-arrow"></i> Hasil Akhir
                </a>
            </li>
            
            <!-- User Info & Logout -->
            <div class="mt-auto p-3" style="position: absolute; bottom: 0; width: 100%; border-top: 1px solid rgba(255,255,255,0.05);">
                <div class="d-flex align-items-center mb-3 px-2">
                    <div class="rounded-circle bg-primary d-flex align-items-center justify-content-center me-2" style="width: 35px; height: 35px;">
                        <i class="bi bi-person text-white"></i>
                    </div>
                    <div class="overflow-hidden">
                        <p class="mb-0 small fw-bold text-truncate text-white">{{ Auth::user()->name }}</p>
                        <p class="mb-0 x-small opacity-50 text-truncate text-white" style="font-size: 0.7rem;">{{ Auth::user()->email }}</p>
                    </div>
                </div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-outline-danger w-100 d-flex align-items-center justify-content-center">
                        <i class="bi bi-box-arrow-right me-2"></i> Logout
                    </button>
                </form>
            </div>
        </ul>
    </nav>

    <!-- Page Content -->
    <div id="content">
        <!-- Top Navbar for Mobile -->
        <nav class="navbar navbar-expand-lg navbar-light bg-white d-md-none mb-4 card shadow-sm">
            <div class="container-fluid">
                <button type="button" id="sidebarCollapse" class="btn btn-primary">
                    <i class="bi bi-list"></i>
                </button>
                <span class="ms-2 fw-bold text-primary">SPK WP Admin</span>
            </div>
        </nav>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @yield('content')
    </div>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const sidebarCollapse = document.getElementById('sidebarCollapse');
            if (sidebarCollapse) {
                sidebarCollapse.addEventListener('click', function () {
                    document.getElementById('sidebar').classList.toggle('active');
                    document.getElementById('content').classList.toggle('active');
                });
            }
        });
    </script>
</body>
</html>
