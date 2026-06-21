<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Admin Panel')</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
        /* ====== GLOBAL ====== */
        body {
            background-color: #f4f6f9;
            font-family: 'Segoe UI', Arial, sans-serif;
            color: #333;
        }

        /* ====== SIDEBAR ====== */
        .sidebar {
            width: 250px;
            min-height: 100vh;
            background: #212529;
            box-shadow: 2px 0 8px rgba(0,0,0,0.1);
        }
        .sidebar h4 {
            font-weight: 700;
            letter-spacing: 1px;
            color: #fff;
        }
        .sidebar .nav-link {
            color: #adb5bd;
            padding: 12px 16px;
            border-radius: 6px;
            margin-bottom: 6px;
            transition: all 0.25s ease;
            font-weight: 500;
        }
        .sidebar .nav-link:hover {
            background-color: #343a40;
            color: #fff;
        }
        .sidebar .nav-link.active {
            background-color: #0d6efd;
            color: #fff;
            font-weight: 600;
        }

        /* ====== CONTENT ====== */
        .content {
            padding: 32px;
            background-color: #f9fafc;
        }

        /* ====== DASHBOARD CARDS ====== */
        .card {
            border: none;
            border-radius: 12px;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .card:hover {
            transform: translateY(-4px);
            box-shadow: 0 6px 18px rgba(0,0,0,0.08);
        }
    
.card-total-mobil {
  background: linear-gradient(135deg, #4e54c8, #8f94fb);
  color: white;
}

.card-mobil-tersedia {
  background: linear-gradient(135deg, #43cea2, #185a9d);
  color: white;
}

.card-sewa-aktif {
  background: linear-gradient(135deg, #ff512f, #dd2476);
  color: white;
}

/* Judul dan angka agar lebih menonjol */
.card h6 {
  font-weight: 600;
  font-size: 1rem;
  margin-bottom: 0.5rem;
}

.card h3 {
  font-size: 2rem;
  font-weight: bold;
}


        /* ====== LOGOUT BUTTON ====== */
        .logout-btn button {
            font-weight: 600;
            border-radius: 8px;
            transition: background-color 0.3s ease;
        }
        .logout-btn button:hover {
            background-color: #c82333;
        }

        /* cabang */
        /* ====== TABLE STYLE ====== */
.table {
    border-radius: 8px;
    overflow: hidden;
}
.table thead th {
    font-weight: 600;
    text-transform: uppercase;
    font-size: 0.85rem;
}
.table tbody tr:hover {
    background-color: #f1f5ff;
    transition: background-color 0.2s ease;
}

/* tambah cabang */
/* ====== FORM STYLE ====== */
.form-label {
    font-weight: 600;
    color: #333;
}
.form-control {
    border-radius: 8px;
    transition: border-color 0.2s ease, box-shadow 0.2s ease;
}
.form-control:focus {
    border-color: #0d6efd;
    box-shadow: 0 0 0 0.2rem rgba(13,110,253,.25);
}
.btn-success {
    font-weight: 600;
    border-radius: 8px;
    transition: background-color 0.3s ease;
}
.btn-success:hover {
    background-color: #198754;
}
.btn-secondary {
    font-weight: 600;
    border-radius: 8px;
}

/* karyawan */
/* ====== TABLE STYLE ====== */
.table {
    border-radius: 8px;
    overflow: hidden;
}
.table thead th {
    font-weight: 600;
    text-transform: uppercase;
    font-size: 0.85rem;
}
.table tbody tr:hover {
    background-color: #f1f5ff;
    transition: background-color 0.2s ease;
}

/* ====== BUTTONS ====== */
.btn-sm {
    border-radius: 6px;
    font-weight: 500;
}
.btn-warning {
    color: #fff;
}
.btn-warning:hover {
    background-color: #e0a800;
}
.btn-danger:hover {
    background-color: #c82333;
}

/*tambah karyawan */
/* ====== FORM STYLE ====== */
.form-label {
    font-weight: 600;
    color: #333;
}
.form-control, .form-select {
    border-radius: 8px;
    transition: border-color 0.2s ease, box-shadow 0.2s ease;
}
.form-control:focus, .form-select:focus {
    border-color: #0d6efd;
    box-shadow: 0 0 0 0.2rem rgba(13,110,253,.25);
}
.btn-success {
    font-weight: 600;
    border-radius: 8px;
    transition: background-color 0.3s ease;
}
.btn-success:hover {
    background-color: #198754;
}
.btn-secondary {
    font-weight: 600;
    border-radius: 8px;
}

/* edit karyawan */
/* ====== FORM STYLE ====== */
.form-label {
    font-weight: 600;
    color: #333;
}
.form-control, .form-select {
    border-radius: 8px;
    transition: border-color 0.2s ease, box-shadow 0.2s ease;
}
.form-control:focus, .form-select:focus {
    border-color: #0d6efd;
    box-shadow: 0 0 0 0.2rem rgba(13,110,253,.25);
}
.btn-success {
    font-weight: 600;
    border-radius: 8px;
    transition: background-color 0.3s ease;
}
.btn-success:hover {
    background-color: #198754;
}
.btn-secondary {
    font-weight: 600;
    border-radius: 8px;
}

/* mobil */
/* ====== CARD MOBIL ====== */
.card {
    border-radius: 12px;
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}
.card:hover {
    transform: translateY(-4px);
    box-shadow: 0 6px 18px rgba(0,0,0,0.08);
}
.card-title {
    font-size: 1.1rem;
    font-weight: 600;
}
.badge {
    font-size: 0.85rem;
    padding: 0.4em 0.6em;
    border-radius: 6px;
}
.btn-sm {
    font-weight: 500;
    border-radius: 6px;
}

/* tambah mobil */
.form-label {
    font-weight: 600;
    color: #333;
}
.form-control, .form-select {
    border-radius: 8px;
    transition: border-color 0.2s ease, box-shadow 0.2s ease;
}
.form-control:focus, .form-select:focus {
    border-color: #0d6efd;
    box-shadow: 0 0 0 0.2rem rgba(13,110,253,.25);
}
.btn-success {
    font-weight: 600;
    border-radius: 8px;
}
.btn-secondary {
    font-weight: 600;
    border-radius: 8px;
}

/*edit mobil */
.form-label {
    font-weight: 600;
    color: #333;
}
.form-control, .form-select {
    border-radius: 8px;
    transition: border-color 0.2s ease, box-shadow 0.2s ease;
}
.form-control:focus, .form-select:focus {
    border-color: #0d6efd;
    box-shadow: 0 0 0 0.2rem rgba(13,110,253,.25);
}
.btn-success, .btn-secondary {
    font-weight: 600;
    border-radius: 8px;
}

/* cabang */
/* ====== TABLE STYLE ====== */
.table {
    border-radius: 8px;
    overflow: hidden;
}
.table thead th {
    font-weight: 600;
    text-transform: uppercase;
    font-size: 0.85rem;
}
.table tbody tr:hover {
    background-color: #f1f5ff;
    transition: background-color 0.2s ease;
}

/* ====== BUTTONS ====== */
.btn-sm {
    border-radius: 6px;
    font-weight: 500;
}
.btn-info {
    color: #fff;
}
.btn-warning {
    color: #fff;
}
.btn-danger:hover {
    background-color: #c82333;
}

/*tambah pelanggan */
.form-label {
    font-weight: 600;
    color: #333;
}
.form-control, .form-select, textarea {
    border-radius: 8px;
    transition: border-color 0.2s ease, box-shadow 0.2s ease;
}
.form-control:focus, .form-select:focus, textarea:focus {
    border-color: #0d6efd;
    box-shadow: 0 0 0 0.2rem rgba(13,110,253,.25);
}
.btn-success, .btn-secondary {
    font-weight: 600;
    border-radius: 8px;
}

/* edit pelanggan */
.form-label {
    font-weight: 600;
    color: #333;
}
.form-control, .form-select, textarea {
    border-radius: 8px;
    transition: border-color 0.2s ease, box-shadow 0.2s ease;
}
.form-control:focus, .form-select:focus, textarea:focus {
    border-color: #0d6efd;
    box-shadow: 0 0 0 0.2rem rgba(13,110,253,.25);
}
.btn-success, .btn-secondary {
    font-weight: 600;
    border-radius: 8px;
}

/* show pelanggan */
.table-pelanggan th {
    font-weight: 600;
    background-color: #f8f9fa;
}
.table td {
    vertical-align: middle;
}
.table-hover tbody tr:hover {
    background-color: #f1f5ff;
    transition: background-color 0.2s ease;
}
.btn-warning, .btn-secondary {
    font-weight: 600;
    border-radius: 8px;
}

/* sewa */
.table th {
    font-weight: 600;
    text-transform: uppercase;
    font-size: 0.85rem;
}
.table-hover tbody tr:hover {
    background-color: #f1f5ff;
    transition: background-color 0.2s ease;
}
.badge {
    font-size: 0.85rem;
    padding: 0.4em 0.6em;
    border-radius: 6px;
}
.btn-sm {
    border-radius: 6px;
    font-weight: 500;
}

/*tambah sewa */
.form-label {
    font-weight: 600;
    color: #333;
}
.form-control, .form-select {
    border-radius: 8px;
    transition: border-color 0.2s ease, box-shadow 0.2s ease;
}
.form-control:focus, .form-select:focus {
    border-color: #0d6efd;
    box-shadow: 0 0 0 0.2rem rgba(13,110,253,.25);
}
.btn-success, .btn-secondary {
    font-weight: 600;
    border-radius: 8px;
}

/* tambahan */
/* =====================================================
   GLOBAL ENHANCEMENT (TAMBAHAN SAJA)
===================================================== */

/* Animasi halus global */
* {
    scroll-behavior: smooth;
}

/* =====================
   CONTENT ANIMATION
===================== */
.content {
    animation: contentFade 0.6s ease;
}

@keyframes contentFade {
    from {
        opacity: 0;
        transform: translateY(14px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* =====================
   PAGE TITLE
===================== */
.page-title {
    animation: titleSlide 0.6s ease;
}

@keyframes titleSlide {
    from {
        opacity: 0;
        transform: translateX(-18px);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

/* =====================
   CARD EFFECT (GLOBAL)
===================== */
.card {
    position: relative;
    overflow: hidden;
}

.card::after {
    content: "";
    position: absolute;
    top: 0;
    left: -120%;
    width: 120%;
    height: 100%;
    background: linear-gradient(
        120deg,
        transparent,
        rgba(255,255,255,0.35),
        transparent
    );
}

.card:hover::after {
    left: 120%;
    transition: left 0.8s ease;
}

/* =====================
   TABLE ENHANCEMENT
===================== */
.table tbody tr {
    transition: all 0.25s ease;
}

.table tbody tr:hover {
    transform: scale(1.01);
    box-shadow: 0 6px 14px rgba(0,0,0,0.05);
}

/* Nomor tabel */
.table tbody td:first-child {
    font-weight: 600;
    color: #0d6efd;
}

/* =====================
   FORM ANIMATION
===================== */
form .mb-3 {
    opacity: 0;
    animation: formItemFade 0.5s ease forwards;
}

form .mb-3:nth-child(1) { animation-delay: 0.1s; }
form .mb-3:nth-child(2) { animation-delay: 0.2s; }
form .mb-3:nth-child(3) { animation-delay: 0.3s; }
form .mb-3:nth-child(4) { animation-delay: 0.4s; }

@keyframes formItemFade {
    from {
        opacity: 0;
        transform: translateY(14px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* =====================
   INPUT INTERACTION
===================== */
.form-control:hover,
.form-select:hover,
textarea:hover {
    border-color: #0d6efd;
}

/* =====================
   BUTTON PREMIUM FEEL
===================== */
.btn {
    position: relative;
    overflow: hidden;
}

.btn::after {
    content: "";
    position: absolute;
    inset: 0;
    width: 0;
    background: rgba(255,255,255,0.25);
}

.btn:hover::after {
    width: 100%;
    transition: width 0.4s ease;
}

/* =====================
   ALERT ANIMATION
===================== */
.alert {
    animation: alertDrop 0.5s ease;
}

@keyframes alertDrop {
    from {
        opacity: 0;
        transform: translateY(-12px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* =====================
   SIDEBAR LINK EFFECT
===================== */
.sidebar .nav-link {
    position: relative;
}

.sidebar .nav-link::before {
    content: "";
    position: absolute;
    left: 0;
    top: 0;
    width: 4px;
    height: 100%;
    background: #0d6efd;
    opacity: 0;
}

.sidebar .nav-link:hover::before,
.sidebar .nav-link.active::before {
    opacity: 1;
}

/* =====================
   SCROLLBAR (OPTIONAL)
===================== */
::-webkit-scrollbar {
    width: 8px;
}
::-webkit-scrollbar-track {
    background: #f1f1f1;
}
::-webkit-scrollbar-thumb {
    background: #adb5bd;
    border-radius: 10px;
}
::-webkit-scrollbar-thumb:hover {
    background: #0d6efd;
}

    </style>
</head>

<body>
<div class="d-flex">

    <!-- SIDEBAR -->
    <div class="sidebar d-flex flex-column p-3 text-white">
        <h4 class="text-center mb-4">ADMIN PANEL</h4>

        <ul class="nav flex-column mb-auto">
            <li class="nav-item">
                <a href="{{ route('admin.dashboard') }}"
                   class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2 me-2"></i> Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('admin.cabang.index') }}"
                   class="nav-link {{ request()->routeIs('admin.cabang.*') ? 'active' : '' }}">
                    <i class="bi bi-building me-2"></i> Cabang
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('admin.karyawan.index') }}"
                   class="nav-link {{ request()->routeIs('admin.karyawan.*') ? 'active' : '' }}">
                    <i class="bi bi-people me-2"></i> Data Karyawan
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('admin.mobil.index') }}"
                   class="nav-link {{ request()->routeIs('admin.mobil.*') ? 'active' : '' }}">
                    <i class="bi bi-car-front me-2"></i> Mobil
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('admin.pelanggan.index') }}"
                   class="nav-link {{ request()->routeIs('admin.pelanggan.*') ? 'active' : '' }}">
                    <i class="bi bi-person-lines-fill me-2"></i> Pelanggan
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('admin.sewa.index') }}"
                   class="nav-link {{ request()->routeIs('admin.sewa.*') ? 'active' : '' }}">
                    <i class="bi bi-journal-text me-2"></i> Data Sewa
                </a>
            </li>
        </ul>

        <!-- LOGOUT -->
        <form action="{{ route('admin.logout') }}" method="POST" class="logout-btn mt-auto">
            @csrf
            <button type="submit"
                    class="btn btn-danger w-100"
                    onclick="return confirm('Yakin ingin logout?')">
                <i class="bi bi-box-arrow-right me-2"></i> Logout
            </button>
        </form>
    </div>

    <!-- CONTENT -->
    <div class="flex-fill content">
        @yield('content')
    </div>

</div>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
@stack('scripts')

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</body>
</html>