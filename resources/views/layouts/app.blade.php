<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Perpustakaan</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #eef2f7, #f8fafc);
            font-family: 'Segoe UI', system-ui, sans-serif;
        }

        /* SIDEBAR */
        .sidebar {
            width: 240px;
            min-height: 100vh;
            background: linear-gradient(180deg, #1f2937, #111827);
            box-shadow: 4px 0 15px rgba(0, 0, 0, 0.15);
        }

        .sidebar h4 {
            font-weight: 600;
            letter-spacing: 0.5px;
        }

        .page-content {
            background: linear-gradient(135deg, red, blue);
            background: linear-gradient(180deg, #f8fafc, #eef2f7);
            min-height: calc(100vh - 70px);
            padding: 30px;
            border-radius: 24px 0 0 0;
        }

        .sidebar .nav-link {
            color: #d1d5db;
            padding: 12px 16px;
            border-radius: 10px;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: all 0.25s ease;
        }

        .sidebar .nav-link i {
            font-size: 16px;
        }

        .sidebar .nav-link:hover {
            background: rgba(255, 255, 255, 0.08);
            color: #fff;
            transform: translateX(4px);
        }

        .sidebar .nav-link.active {
            background: linear-gradient(135deg, #4f46e5, #6366f1);
            color: #fff;
            box-shadow: 0 4px 12px rgba(99, 102, 241, 0.4);
        }

        hr.text-secondary {
            opacity: 0.25;
        }

        /* CONTENT */
        .content-wrapper {
            width: 100%;
            display: flex;
            flex-direction: column;
        }

        /* TOPBAR */
        .topbar {
            background: #ffffff;
            border-bottom: 1px solid #e5e7eb;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.04);
        }

        .topbar h5 {
            font-weight: 600;
            color: #111827;
        }

        .topbar span {
            background: #f3f4f6;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 13px;
        }

        /* PAGE CONTENT */
        .content-wrapper .p-4 {
            background: #f9fafb;
            min-height: calc(100vh - 70px);
        }

        /* CARD DEFAULT (kalau dipakai di halaman lain) */
        .card {
            border: none;
            border-radius: 14px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.06);
        }
    </style>


</head>

<body>

    <div class="d-flex">

        <!-- SIDEBAR -->
        <div class="sidebar bg-dark p-3">
            <h4 class="text-center text-white mb-3">📚 Perpustakaan</h4>
            <hr class="text-secondary">

            <ul class="nav flex-column gap-1">
                <li class="nav-item">
                    <a href="/" class="nav-link {{ request()->is('/') ? 'active' : '' }}">
                        <i class="bi bi-speedometer2"></i> Dashboard
                    </a>
                </li>

                <li class="nav-item">
                    <a href="/books" class="nav-link {{ request()->is('books*') ? 'active' : '' }}">
                        <i class="bi bi-book"></i> Books
                    </a>
                </li>

                <li class="nav-item">
                    <a href="/members" class="nav-link {{ request()->is('members*') ? 'active' : '' }}">
                        <i class="bi bi-people"></i> Members
                    </a>
                </li>

                <li class="nav-item">
                    <a href="/borrowings" class="nav-link {{ request()->is('borrowings*') ? 'active' : '' }}">
                        <i class="bi bi-arrow-repeat"></i> Borrowings
                    </a>
                </li>
            </ul>
        </div>

        <!-- CONTENT -->
        <div class="content-wrapper">

            <!-- TOPBAR -->
            <div class="topbar px-4 py-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0">@yield('title', 'Dashboard')</h5>
                <span class="text-muted">👤 Admin</span>
            </div>

            <!-- PAGE CONTENT -->
            <div class="page-content">
                @yield('content')
            </div>
        </div>

    </div>

</body>

</html>