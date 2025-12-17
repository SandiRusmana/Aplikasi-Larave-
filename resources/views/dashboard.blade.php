@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')

<style>
    /* Card Statistik */
    .stat-card {
        position: relative;
        overflow: hidden;
        border-radius: 18px;
        transition: all 0.35s ease;
        cursor: default;
    }

    /* Efek hover */
    .stat-card:hover {
        transform: translateY(-8px) scale(1.02);
        box-shadow: 0 18px 35px rgba(0, 0, 0, 0.18);
    }

    /* Efek cahaya gradasi */
    .stat-card::before {
        content: "";
        position: absolute;
        top: -50%;
        right: -50%;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle, rgba(255, 255, 255, 0.35), transparent 60%);
        opacity: 0;
        transition: opacity 0.4s ease;
    }

    .stat-card:hover::before {
        opacity: 1;
    }

    /* Body Card */
    .stat-card .card-body {
        position: relative;
        z-index: 2;
    }

    /* Icon */
    .stat-icon {
        font-size: 46px;
        opacity: 0.9;
        transition: transform 0.35s ease, opacity 0.35s ease;
    }

    .stat-card:hover .stat-icon {
        transform: rotate(-6deg) scale(1.1);
        opacity: 1;
    }

    /* Judul */
    .stat-card h6 {
        font-size: 14px;
        text-transform: uppercase;
        letter-spacing: 0.6px;
        opacity: 0.9;
    }

    /* Angka */
    .stat-card h2 {
        font-size: 34px;
        font-weight: 800;
        margin-top: 4px;
    }

    /* Animasi masuk */
    .stat-card {
        animation: fadeScale 0.6s ease forwards;
    }

    @keyframes fadeScale {
        from {
            opacity: 0;
            transform: scale(0.95);
        }

        to {
            opacity: 1;
            transform: scale(1);
        }
    }
</style>


<div class="row g-4">

    <div class="col-md-3">
        <div class="card stat-card shadow-sm border-0 bg-primary text-white">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="mb-1">Total Buku</h6>
                    <h2 class="fw-bold">{{ $totalBuku }}</h2>
                </div>
                <i class="bi bi-book stat-icon"></i>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card stat-card shadow-sm border-0 bg-success text-white">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="mb-1">Total Anggota</h6>
                    <h2 class="fw-bold">{{ $totalAnggota }}</h2>
                </div>
                <i class="bi bi-people stat-icon"></i>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card stat-card shadow-sm border-0 bg-warning text-dark">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="mb-1">Buku Dipinjam</h6>
                    <h2 class="fw-bold">{{ $dipinjam }}</h2>
                </div>
                <i class="bi bi-journal-arrow-up stat-icon"></i>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card stat-card shadow-sm border-0 bg-danger text-white">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="mb-1">Terlambat</h6>
                    <h2 class="fw-bold">{{ $terlambat }}</h2>
                </div>
                <i class="bi bi-exclamation-triangle stat-icon"></i>
            </div>
        </div>
    </div>

</div>

@endsection