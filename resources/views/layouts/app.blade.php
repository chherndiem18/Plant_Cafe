<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>PlantCafe</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body { 
            font-family: 'Inter', sans-serif; 
            background: #f8f9fa; 
            color: #212529; 
        }
        .sidebar { 
            width: 190px; 
            background: #acdfc7; 
            border-right: 1px solid rgba(0, 0, 0, 0.05); 
            z-index: 1030; 
        }
        .sidebar a {
            display: flex; 
            align-items: center; 
            gap: 12px; 
            padding: 10px 16px; 
            border-radius: 10px; 
            text-decoration: none; 
            color: #2c3e50; font-size: 13px; 
            font-weight: 500;
            transition: all 0.2s ease-in-out;
        }
        .sidebar a:hover { 
            background: rgba(255, 255, 255, 0.4); 
            color: #145a32; 
        }
        .sidebar a.active { 
            background: #ffffff; 
            color: #198754; 
            font-weight: 600; 
            box-shadow: 0 2px 6px rgba(0,0,0,0.04); 
        }

        .topbar { 
            height: 60px; 
            background: #bce7d4; 
            border-bottom: 1px solid rgba(0, 0, 0, 0.05); 
        }
    </style>
</head>

<body>

<div class="d-flex w-100 vh-100 overflow-hidden">

    <aside class="sidebar d-flex flex-column h-100 flex-shrink-0">
        <div class="d-flex align-items-center justify-content-center p-3" style="height: 140px;">
            <img src="{{ asset('images/logo/plantcafelogo.jpg') }}" 
                 class="rounded-circle shadow-sm" 
                 style="width: 100px; height: 100px; object-fit: cover; border: 2px solid #ffffff;" 
                 alt="PlantCafe Logo">
        </div>

        <div class="flex-grow-1 px-3 py-2 overflow-y-auto">
            <small class="text-uppercase tracking-wider fw-bold text-success mb-3 d-block px-3 opacity-75" style="font-size: 10px;">Main Menu</small>
            
            <div class="d-flex flex-column gap-1">
                <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}"><i class="bi bi-grid-1x2"></i> Dashboard</a>
                
                @php
                    $roleId = Auth::user()->role_id;
                @endphp

                @if($roleId == 1)
                    <a href="#"><i class="bi bi-box-seam"></i> Products</a>
                    <a href="#"><i class="bi bi-tags"></i> Categories</a>
                    <a href="#"><i class="bi bi-bar-chart-line"></i> Reports</a>
                    <a href="#"><i class="bi bi-people"></i> Employees</a>
                    <a href="#"><i class="bi bi-gear"></i> Settings</a>
                @endif

                @if($roleId == 3)
                    <a href="#"><i class="bi bi-cash-stack"></i> POS System</a>
                    <a href="#"><i class="bi bi-receipt"></i> Create Orders</a>
                @endif

                @if($roleId == 4)
                    <a href="#"><i class="bi bi-card-checklist"></i> Incoming Orders</a>
                    <a href="#"><i class="bi bi-egg-fried"></i> Cooking Status</a>
                @endif
            </div>
        </div>
    </aside>

    <div class="flex-grow-1 d-flex flex-column min-w-0 h-100 overflow-y-auto">
    
    <header class="topbar sticky-top d-flex align-items-center justify-content-between px-4 flex-shrink-0 z-1020">
    
        <div class="text-muted small fw-medium d-none d-sm-block">
            <i class="bi bi-calendar3 me-1"></i> <span id="live-clock"></span>
        </div>

        <div class="dropdown">
            <button class="btn btn-white bg-white border-0 shadow-sm d-flex align-items-center gap-2 p-1 pe-3 rounded-pill" data-bs-toggle="dropdown" type="button">
                <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width: 30px; height: 30px; font-size: 12px;">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </div>
                <div class="d-none d-md-block text-start">
                    <span class="fw-semibold text-dark small lh-1 d-block">{{ Auth::user()->name }}</span>
                    <span class="text-muted d-block" style="font-size: 10px; margin-top: 2px;">
                        @if($roleId == 1) Admin
                        @elseif($roleId == 3) Cashier
                        @elseif($roleId == 4) Kitchen Staff
                        @else Staff @endif
                    </span>
                </div>
                <i class="bi bi-chevron-down text-muted" style="font-size: 10px;"></i>
            </button>

            <ul class="dropdown-menu dropdown-menu-end shadow border-0 p-2 mt-2" style="border-radius: 12px; min-width: 240px;">
                <li class="px-3 py-2 border-bottom mb-1">
                    <div class="d-flex align-items-center justify-content-between gap-2 mb-1">
                        <p class="mb-0 fw-bold text-dark small text-truncate" style="max-width: 130px;">{{ Auth::user()->name }}</p>
                        <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill fw-semibold" style="font-size: 10px; padding: 3px 8px;">
                            @if($roleId == 1) ADMIN
                            @elseif($roleId == 3) CASHIER
                            @elseif($roleId == 4) KITCHEN
                            @else STAFF @endif
                        </span>
                    </div>
                    <span class="text-muted d-block text-truncate" style="font-size: 11px;"><i class="bi bi-person me-1"></i>{{ Auth::user()->username }}</span>
                </li>
                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="dropdown-item text-danger d-flex align-items-center gap-2 py-2 rounded-2 fw-medium small">
                            <i class="bi bi-box-arrow-right"></i> Logout
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </header>

    <main class="p-4 flex-grow-1">
        @if(isset($header))
            <div class="mb-4">{{ $header }}</div>
        @endif
        <div class="container-fluid p-0">{{ $slot }}</div>
    </main>

    </div>
</div>

<script>
    function updateClock() {
        const now = new Date();
        const options = { 
            weekday: 'short', year: 'numeric', month: 'short', day: 'numeric', 
            hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: true 
        };
        const clockElement = document.getElementById('live-clock');
        if(clockElement) { clockElement.textContent = now.toLocaleString('en-US', options); }
    }
    setInterval(updateClock, 1000);
    updateClock();
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>