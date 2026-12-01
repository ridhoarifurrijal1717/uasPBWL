<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Beranda') - SATLANTANG</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    @stack('head')
</head>
<body>
<header class="banner">
    <img src="{{ asset('images/logo.png') }}" class="img-fluid" alt="Logo Satlantang">
</header>

<nav class="navbar navbar-expand-xl navbar-dark navbar-satlantang sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold text-warning" href="{{ route('beranda') }}">SATLANTANG</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuUtama" aria-label="Menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menuUtama">
            <ul class="navbar-nav me-auto gap-xl-1">
                @auth
                    @if (auth()->user()->isAdmin())
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.anggota.*') && ! request('status') ? 'active' : '' }}" href="{{ route('admin.anggota.index') }}"><i class="bi bi-people"></i> Data Anggota</a></li>
                        <li class="nav-item"><a class="nav-link {{ request('status') === 'pending' ? 'active' : '' }}" href="{{ route('admin.anggota.index', ['status' => 'pending']) }}"><i class="bi bi-check2-square"></i> Persetujuan @if ($pendingCount)<span class="badge bg-danger">{{ $pendingCount }}</span>@endif</a></li>
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.pelatih.*') ? 'active' : '' }}" href="{{ route('admin.pelatih.index') }}"><i class="bi bi-award"></i> Pelatih</a></li>
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.kegiatan.*') ? 'active' : '' }}" href="{{ route('admin.kegiatan.index') }}"><i class="bi bi-camera"></i> Dokumentasi</a></li>
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.absensi.*') ? 'active' : '' }}" href="{{ route('admin.absensi.index') }}"><i class="bi bi-calendar-check"></i> Absensi</a></li>
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.rekap') ? 'active' : '' }}" href="{{ route('admin.rekap') }}"><i class="bi bi-printer"></i> Rekap</a></li>
                    @else
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('anggota.dashboard') ? 'active' : '' }}" href="{{ route('anggota.dashboard') }}"><i class="bi bi-person-badge"></i> Dashboard Saya</a></li>
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('pelatih') ? 'active' : '' }}" href="{{ route('pelatih') }}"><i class="bi bi-award"></i> Pelatih</a></li>
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('dokumentasi') ? 'active' : '' }}" href="{{ route('dokumentasi') }}"><i class="bi bi-images"></i> Dokumentasi</a></li>
                    @endif
                @else
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('beranda') ? 'active' : '' }}" href="{{ route('beranda') }}"><i class="bi bi-house"></i> Beranda</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('pelatih') ? 'active' : '' }}" href="{{ route('pelatih') }}"><i class="bi bi-award"></i> Pelatih</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('dokumentasi') ? 'active' : '' }}" href="{{ route('dokumentasi') }}"><i class="bi bi-images"></i> Dokumentasi</a></li>
                @endauth
            </ul>
            <ul class="navbar-nav ms-auto">
                @auth
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown"><i class="bi bi-person-circle"></i> {{ auth()->user()->nama }}</a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="{{ route('beranda') }}"><i class="bi bi-house"></i> Beranda Publik</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger"><i class="bi bi-box-arrow-right"></i> Logout</button>
                                </form>
                            </li>
                        </ul>
                    </li>
                @else
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('login') ? 'active' : '' }}" href="{{ route('login') }}"><i class="bi bi-box-arrow-in-right"></i> Login</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('register') ? 'active' : '' }}" href="{{ route('register') }}"><i class="bi bi-person-plus"></i> Daftar</a></li>
                @endauth
            </ul>
        </div>
    </div>
</nav>

<main class="container py-4">
    @include('partials.alert')
    @yield('content')
</main>

<footer class="site-footer text-center py-3 mt-4">
    <small>&copy; {{ date('Y') }} SATLANTANG - Satuan Bulan Bintang</small>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
