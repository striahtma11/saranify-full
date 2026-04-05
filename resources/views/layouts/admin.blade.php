<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') - Admin Saranify</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        :root { 
            --brand-color: #2563eb; 
            --brand-hover: #1d4ed8; 
            --bg-body: #f8fafc; 
            --text-main: #334155;
        }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: var(--bg-body); color: var(--text-main); font-size: 13.5px; }
        
        /* --- SIDEBAR --- */
        .sidebar { 
            width: 240px; min-height: 100vh; background: white; 
            position: fixed; top: 0; left: 0; z-index: 1000; 
            border-right: 1px solid #e2e8f0; 
            transition: all 0.3s ease;
        }
        
        .brand-wrapper { 
            display: flex; align-items: center; gap: 12px; 
            height: 70px; padding: 0 24px; border-bottom: 1px solid #f1f5f9;
            text-decoration: none;
        }
        .brand-logo { width: 32px; height: 32px; object-fit: contain; }
        .sidebar-brand { font-size: 1.2rem; font-weight: 800; color: #0f172a; letter-spacing: -0.5px; }

        /* Menu Sidebar */
        .sidebar-menu { padding: 20px 15px; }
        
        .nav-link { 
            color: #64748b; font-weight: 600; padding: 12px 16px; 
            border-radius: 12px; margin-bottom: 5px; 
            display: flex; align-items: center; gap: 12px; font-size: 0.9rem;
            transition: all 0.2s ease;
        }
        .nav-link:hover { background-color: #f1f5f9; color: var(--brand-color); transform: translateX(3px); }
        
        .nav-link.active { 
            background-color: var(--brand-color); color: white; 
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.2); 
        }
        .nav-link i { font-size: 1.1rem; }

        /* --- MAIN CONTENT --- */
        .main-content { margin-left: 240px; padding: 25px; min-height: 100vh; transition: all 0.3s ease; }
        
        /* --- TOP NAVBAR --- */
        .top-navbar { 
            background: white; border-radius: 16px; padding: 12px 24px; 
            border: 1px solid #e2e8f0; margin-bottom: 30px; 
            display: flex; justify-content: space-between; align-items: center;
            box-shadow: 0 2px 15px rgba(0,0,0,0.03);
        }
        
        /* --- PROFILE DROPDOWN --- */
        .profile-btn { 
            cursor: pointer; padding: 6px 12px; border-radius: 10px; 
            transition: 0.2s; border: 1px solid transparent; 
            display: flex; align-items: center; gap: 10px;
        }
        .profile-btn:hover, .profile-btn.show { background-color: #f8fafc; border-color: #e2e8f0; }
        
        .dropdown-menu { 
            border: none; box-shadow: 0 10px 40px rgba(0,0,0,0.1); 
            border-radius: 12px; padding: 8px; width: 200px; 
            margin-top: 10px !important; 
        }
        .dropdown-item { font-size: 0.85rem; font-weight: 600; padding: 10px 15px; border-radius: 8px; color: #334155; }
        .dropdown-item:hover { background-color: #f8fafc; color: var(--brand-color); }
        .dropdown-item.text-danger:hover { background-color: #fef2f2; color: #ef4444; }

        /* --- GLOBAL SWEETALERT STYLE (Pop-up Kecil) --- */
        div.swal2-popup.swal-mini { 
            width: 300px !important; 
            padding: 20px !important; 
            border-radius: 16px !important;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        h2.swal2-title.swal-title-mini { 
            font-size: 18px !important; 
            font-weight: 700 !important; 
            color: #1e293b !important;
        }
        div.swal2-html-container.swal-text-mini { 
            font-size: 13px !important; 
            color: #64748b !important;
        }
        div.swal2-icon {
            transform: scale(0.65) !important;
            margin-top: 10px !important;
            margin-bottom: 0 !important;
        }
        div.swal2-actions { margin-top: 10px !important; gap: 5px !important; }
        button.swal2-confirm, button.swal2-cancel {
            font-size: 12px !important; padding: 8px 20px !important; border-radius: 8px !important; box-shadow: none !important;
        }
        .btn-confirm-logout { background-color: #2563eb !important; } 
        .btn-cancel-logout { background-color: #f1f5f9 !important; color: #64748b !important; }

        @media (max-width: 991px) {
            .sidebar { margin-left: -240px; }
            .sidebar.active { margin-left: 0; box-shadow: 10px 0 30px rgba(0,0,0,0.1); }
            .main-content { margin-left: 0; padding: 15px; }
            .top-navbar { padding: 10px 15px; }
        }
    </style>
</head>
<body>

    <aside class="sidebar" id="sidebar">
        <a href="{{ route('admin.dashboard') }}" class="brand-wrapper">
            <img src="{{ asset('img/logo-s.png') }}" alt="Logo" class="brand-logo"> 
            <span class="sidebar-brand">SARANIFY</span>
        </a>

        <div class="sidebar-menu">
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->is('admin/dashboard') ? 'active' : '' }}">
                        <i class="bi bi-grid-fill"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.aspirasi.index') }}" class="nav-link {{ request()->is('admin/aspirasi*') ? 'active' : '' }}">
                        <i class="bi bi-chat-left-text-fill"></i>
                        <span>Data Aspirasi</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.kategori') }}" class="nav-link {{ request()->is('admin/kategori*') ? 'active' : '' }}">
                        <i class="bi bi-collection-fill"></i>
                        <span>Kategori</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.siswa') }}" class="nav-link {{ request()->is('admin/siswa*') ? 'active' : '' }}">
                        <i class="bi bi-people-fill"></i>
                        <span>Data Siswa</span>
                    </a>
                </li>
            </ul>
        </div>
        
        <div class="position-absolute bottom-0 w-100 text-center pb-3">
            <small class="text-muted fw-bold" style="font-size: 9px; letter-spacing: 0.5px;">&copy; 2025 SARANIFY ADMIN</small>
        </div>
    </aside>

    <main class="main-content">
        <nav class="top-navbar">
            <div class="d-flex align-items-center gap-3">
                <button class="btn d-lg-none p-0 border-0" onclick="document.getElementById('sidebar').classList.toggle('active')">
                    <i class="bi bi-list fs-2 text-dark"></i>
                </button>
                <h6 class="fw-800 text-dark mb-0 d-none d-sm-block" style="letter-spacing: -0.5px;">Halo, Admin!</h6>
            </div>

            <div class="dropdown">
                <div class="profile-btn" data-bs-toggle="dropdown" aria-expanded="false">
                    <div class="text-end lh-1">
                        <div class="fw-bold text-dark" style="font-size: 13px;">
                            {{ Auth::guard('admin')->user()->username ?? 'Administrator' }}
                        </div>
                        <small class="text-success fw-bold" style="font-size: 10px;">
                            <i class="bi bi-circle-fill me-1" style="font-size: 6px; vertical-align: middle;"></i>Online
                        </small>
                    </div>
                    <div class="bg-light rounded-circle d-flex align-items-center justify-content-center" style="width: 32px; height: 32px; border: 1px solid #e2e8f0;">
                        <i class="bi bi-person-fill text-muted"></i>
                    </div>
                </div>

                <ul class="dropdown-menu dropdown-menu-end">
                    <li><div class="dropdown-header text-muted small fw-bold">AKUN</div></li>
                    <li>
                        <a href="#" class="dropdown-item d-flex align-items-center gap-2">
                            <i class="bi bi-gear"></i> Pengaturan
                        </a>
                    </li>
                    <li><hr class="dropdown-divider my-1"></li>
                    <li>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                            @csrf
                        </form>
                        <a href="#" class="dropdown-item text-danger d-flex align-items-center gap-2" onclick="confirmLogout(event)">
                            <i class="bi bi-box-arrow-right"></i> Logout
                        </a>
                    </li>
                </ul>
            </div>
        </nav>

        <div class="container-fluid p-0">
            @yield('content_admin')
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        function confirmLogout(event) {
            event.preventDefault();
            Swal.fire({
                title: 'Keluar?',
                text: "Anda harus login ulang nanti.",
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Ya, Keluar',
                cancelButtonText: 'Batal',
                reverseButtons: true,
                customClass: {
                    popup: 'swal-mini', 
                    title: 'swal-title-mini',
                    htmlContainer: 'swal-text-mini',
                    confirmButton: 'btn-confirm-logout',
                    cancelButton: 'btn-cancel-logout'
                },
                buttonsStyling: false
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('logout-form').submit();
                }
            })
        }
    </script>
</body>
</html>