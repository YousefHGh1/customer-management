<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'نظام إدارة زبائن توريد الهواتف')</title>

    <!-- Bootstrap 5 RTL -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css">
    <!-- DataTables -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- خط عربي -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --sidebar-width: 250px;
            --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --danger-gradient: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            --success-gradient: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            --warning-gradient: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Cairo', sans-serif;
            background: #f0f2f5;
            overflow-x: hidden;
        }

        /* ===== Sidebar ===== */
        .sidebar {
            position: fixed;
            top: 0;
            right: 0;
            width: var(--sidebar-width);
            height: 100vh;
            background: linear-gradient(180deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);
            z-index: 1030;
            transition: all 0.3s ease;
            overflow-y: auto;
        }

        .sidebar::-webkit-scrollbar { width: 4px; }
        .sidebar::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.2); border-radius: 4px; }

        .sidebar-brand {
            padding: 20px;
            text-align: center;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        .sidebar-brand .brand-icon { font-size: 2rem; margin-bottom: 8px; }
        .sidebar-brand .brand-text { color: #fff; font-weight: 800; font-size: 1.1rem; }
        .sidebar-brand .brand-sub { color: rgba(255,255,255,0.5); font-size: 0.75rem; }

        .sidebar .nav-item { margin: 2px 8px; }

        .sidebar .nav-link {
            color: rgba(255,255,255,0.7);
            padding: 12px 16px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            gap: 12px;
            transition: all 0.3s ease;
            font-weight: 500;
        }

        .sidebar .nav-link i { width: 20px; text-align: center; font-size: 1.1rem; }

        .sidebar .nav-link:hover {
            color: #fff;
            background: rgba(255,255,255,0.1);
            transform: translateX(-4px);
        }

        .sidebar .nav-link.active {
            color: #fff;
            background: var(--primary-gradient);
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
        }

        .sidebar-divider { height: 1px; background: rgba(255,255,255,0.1); margin: 10px 16px; }

        .sidebar-user {
            padding: 16px 20px;
            border-top: 1px solid rgba(255,255,255,0.1);
            margin-top: auto;
        }

        .sidebar-user .user-avatar {
            width: 40px; height: 40px; border-radius: 50%;
            background: var(--primary-gradient);
            display: flex; align-items: center; justify-content: center;
            color: #fff; font-weight: 700; font-size: 1.1rem;
        }

        .sidebar-user .user-name { color: #fff; font-weight: 600; font-size: 0.9rem; }
        .sidebar-user .user-role { color: rgba(255,255,255,0.5); font-size: 0.75rem; }

        /* ===== Main Content ===== */
        .main-content {
            margin-right: var(--sidebar-width);
            min-height: 100vh;
            transition: all 0.3s ease;
        }

        /* ===== Top Navbar ===== */
        .top-navbar {
            background: #fff;
            padding: 12px 24px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.06);
            position: sticky;
            top: 0;
            z-index: 1020;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .top-navbar .page-title { font-weight: 700; color: #1a1a2e; font-size: 1.2rem; }

        .top-navbar .navbar-actions { display: flex; align-items: center; gap: 12px; }

        /* ===== Content Area ===== */
        .content-area { padding: 24px; }

        /* ===== Cards & Stats ===== */
        .card {
            border: none; border-radius: 16px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.06);
            transition: all 0.3s ease;
        }

        .card:hover { box-shadow: 0 4px 12px rgba(0,0,0,0.1); }

        .card-header {
            background: transparent;
            border-bottom: 1px solid rgba(0,0,0,0.05);
            padding: 16px 20px;
            font-weight: 600;
        }

        .card-body { padding: 20px; }

        .stat-card {
            border-radius: 16px; color: #fff;
            position: relative; overflow: hidden;
            transition: all 0.3s ease; cursor: default;
        }

        .stat-card::before {
            content: '';
            position: absolute; top: -50%; left: -50%;
            width: 200%; height: 200%;
            background: rgba(255,255,255,0.05);
            transform: rotate(45deg);
            transition: all 0.5s ease;
        }

        .stat-card:hover::before { transform: rotate(45deg) translate(20%, 20%); }

        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }

        .stat-card .stat-icon {
            position: absolute; left: 16px; top: 16px;
            font-size: 2.5rem; opacity: 0.3;
        }

        .stat-card .stat-label { font-size: 0.85rem; opacity: 0.9; margin-bottom: 4px; }
        .stat-card .stat-value { font-size: 1.8rem; font-weight: 800; }
        .stat-card .stat-sub { font-size: 0.75rem; opacity: 0.7; margin-top: 2px; }

        .bg-primary-gradient { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
        .bg-danger-gradient { background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); }
        .bg-success-gradient { background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); }
        .bg-warning-gradient { background: linear-gradient(135deg, #fa709a 0%, #fee140 100%); }
        .bg-info-gradient { background: linear-gradient(135deg, #a18cd1 0%, #fbc2eb 100%); }
        .bg-mixed-1 { background: linear-gradient(135deg, #0c3483 0%, #a2b6df 100%, #6b8cce 100%); }
        .bg-mixed-2 { background: linear-gradient(135deg, #f093fb 0%, #4facfe 100%); }

        /* ===== Tables ===== */
        .table thead th {
            background: #f8f9fa; font-weight: 600;
            font-size: 0.85rem; color: #495057;
            border-bottom: 2px solid #e9ecef; white-space: nowrap;
        }

        .table tbody td { vertical-align: middle; font-size: 0.9rem; }
        .table-hover tbody tr:hover { background: rgba(102, 126, 234, 0.05); }

        /* ===== Buttons ===== */
        .btn {
            border-radius: 8px; padding: 8px 16px;
            font-weight: 500; font-size: 0.85rem;
            transition: all 0.3s ease;
        }

        .btn:hover { transform: translateY(-1px); }

        .btn-primary { background: var(--primary-gradient); border: none; }
        .btn-primary:hover { box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4); }

        .btn-success { background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%); border: none; }
        .btn-success:hover { box-shadow: 0 4px 15px rgba(17, 153, 142, 0.4); }

        .btn-danger { background: linear-gradient(135deg, #eb3349 0%, #f45c43 100%); border: none; }
        .btn-danger:hover { box-shadow: 0 4px 15px rgba(235, 51, 73, 0.4); }

        .btn-warning { background: linear-gradient(135deg, #f7971e 0%, #ffd200 100%); border: none; color: #fff; }
        .btn-warning:hover { color: #fff; box-shadow: 0 4px 15px rgba(247, 151, 30, 0.4); }

        .btn-info { background: linear-gradient(135deg, #00b4db 0%, #0083b0 100%); border: none; color: #fff; }
        .btn-info:hover { color: #fff; box-shadow: 0 4px 15px rgba(0, 180, 219, 0.4); }

        .btn-sm { padding: 5px 12px; font-size: 0.8rem; }
        .btn-xs { padding: 3px 8px; font-size: 0.7rem; }

        .btn-soft-primary { background: rgba(102, 126, 234, 0.1); color: #667eea; border: none; }
        .btn-soft-primary:hover { background: rgba(102, 126, 234, 0.2); color: #667eea; }

        .btn-soft-danger { background: rgba(235, 51, 73, 0.1); color: #eb3349; border: none; }
        .btn-soft-danger:hover { background: rgba(235, 51, 73, 0.2); color: #eb3349; }

        .btn-soft-success { background: rgba(17, 153, 142, 0.1); color: #11998e; border: none; }
        .btn-soft-success:hover { background: rgba(17, 153, 142, 0.2); color: #11998e; }

        /* ===== Forms ===== */
        .form-control, .form-select {
            border-radius: 10px; padding: 10px 14px;
            border: 1.5px solid #e0e0e0; transition: all 0.3s ease;
        }

        .form-control:focus, .form-select:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.15);
        }

        .form-label { font-weight: 600; font-size: 0.85rem; color: #495057; margin-bottom: 6px; }

        /* ===== Modal ===== */
        .modal-content { border: none; border-radius: 16px; overflow: hidden; }

        .modal-header {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: #fff; padding: 16px 20px;
        }

        .modal-header .btn-close { filter: brightness(0) invert(1); }

        .modal-footer { border-top: 1px solid rgba(0,0,0,0.05); padding: 16px 20px; }

        /* ===== Badges ===== */
        .badge { padding: 6px 12px; font-weight: 500; font-size: 0.75rem; border-radius: 8px; }

        .badge-soft-primary { background: rgba(102, 126, 234, 0.15); color: #667eea; }
        .badge-soft-success { background: rgba(17, 153, 142, 0.15); color: #11998e; }
        .badge-soft-danger { background: rgba(235, 51, 73, 0.15); color: #eb3349; }
        .badge-soft-warning { background: rgba(247, 151, 30, 0.15); color: #f7971e; }

        /* ===== Animations ===== */
        @keyframes fadeInUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
        @keyframes slideIn { from { opacity: 0; transform: translateX(20px); } to { opacity: 1; transform: translateX(0); } }

        .animate-fade-in-up { animation: fadeInUp 0.5s ease forwards; }
        .animate-fade-in { animation: fadeIn 0.5s ease forwards; }
        .animate-slide-in { animation: slideIn 0.5s ease forwards; }

        .stagger-1 { animation-delay: 0.1s; }
        .stagger-2 { animation-delay: 0.2s; }
        .stagger-3 { animation-delay: 0.3s; }
        .stagger-4 { animation-delay: 0.4s; }

        /* ===== Empty State ===== */
        .empty-state { text-align: center; padding: 40px 20px; }
        .empty-state .empty-icon { font-size: 4rem; color: #dee2e6; margin-bottom: 16px; }
        .empty-state .empty-title { font-size: 1.2rem; font-weight: 600; color: #495057; }
        .empty-state .empty-text { color: #6c757d; margin-bottom: 20px; }

        /* ===== Page Header ===== */
        .page-header {
            display: flex; justify-content: space-between; align-items: center;
            margin-bottom: 24px; flex-wrap: wrap; gap: 12px;
        }

        .page-header h3 { font-weight: 800; color: #1a1a2e; font-size: 1.4rem; margin: 0; }
        .page-header .page-actions { display: flex; gap: 8px; flex-wrap: wrap; }

        /* ===== Loading Spinner ===== */
        .spinner-overlay {
            position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(255,255,255,0.8); z-index: 9999;
            display: none; align-items: center; justify-content: center;
        }

        .spinner-overlay.active { display: flex; }

        /* ===== Action Group ===== */
        .action-group { display: flex; gap: 4px; flex-wrap: nowrap; }
        .action-group .btn { padding: 5px 10px; border-radius: 6px; }

        /* ===== Filter Section ===== */
        .filter-section {
            background: #fff; border-radius: 12px;
            padding: 16px 20px; margin-bottom: 20px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.06);
        }

        /* ===== Mobile Toggle ===== */
        .mobile-toggle { display: none; background: none; border: none; color: #1a1a2e; font-size: 1.5rem; cursor: pointer; padding: 4px; }

        /* ===== Search Box ===== */
        .search-box { position: relative; }
        .search-box i { position: absolute; right: 14px; top: 50%; transform: translateY(-50%); color: #adb5bd; }
        .search-box input { padding-right: 40px; }

        /* ===== Responsive ===== */
        @media (max-width: 768px) {
            .sidebar { right: -100%; }
            .sidebar.active { right: 0; }
            .main-content { margin-right: 0; }
            .content-area { padding: 16px; }
            .page-header h3 { font-size: 1.1rem; }
            .stat-card .stat-value { font-size: 1.4rem; }
            .mobile-toggle { display: block; }
        }

        /* ===== Scrollbar ===== */
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: #f1f1f1; }
        ::-webkit-scrollbar-thumb { background: #888; border-radius: 3px; }
        ::-webkit-scrollbar-thumb:hover { background: #555; }

        /* ===== Print ===== */
        @media print {
            .sidebar, .top-navbar, .no-print { display: none !important; }
            .main-content { margin-right: 0 !important; }
            .content-area { padding: 0 !important; }
            .card { box-shadow: none !important; border: 1px solid #ddd !important; }
        }
    </style>
    @stack('styles')
</head>
<body>
    <!-- Loading Overlay -->
    <div class="spinner-overlay" id="loadingOverlay">
        <div class="text-center">
            <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
                <span class="visually-hidden">جاري التحميل...</span>
            </div>
            <div class="mt-2 text-muted">جاري التحميل...</div>
        </div>
    </div>

    @auth
    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            <div class="brand-icon">📱</div>
            <div class="brand-text">نظام توريد الهواتف</div>
            <div class="brand-sub">إدارة الزبائن والمبيعات</div>
        </div>

        <ul class="nav flex-column mt-2">
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                    <i class="fas fa-chart-pie"></i>
                    <span>لوحة التحكم</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('customers.*') ? 'active' : '' }}" href="{{ route('customers.index') }}">
                    <i class="fas fa-users"></i>
                    <span>الزبائن</span>
                </a>
            </li>

            <li class="sidebar-divider"></li>
            <li class="nav-item px-3" style="color: rgba(255,255,255,0.4); font-size: 0.7rem; padding-top: 4px; padding-bottom: 4px;">
                التقارير
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('reports.daily') ? 'active' : '' }}" href="{{ route('reports.daily') }}">
                    <i class="fas fa-calendar-day"></i>
                    <span>تقرير يومي</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('reports.monthly') ? 'active' : '' }}" href="{{ route('reports.monthly') }}">
                    <i class="fas fa-calendar-alt"></i>
                    <span>تقرير شهري</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('reports.customers') ? 'active' : '' }}" href="{{ route('reports.customers') }}">
                    <i class="fas fa-file-invoice"></i>
                    <span>تقرير حسب الزبون</span>
                </a>
            </li>

            @if(auth()->user()->isAdmin())
            <li class="sidebar-divider"></li>
            <li class="nav-item px-3" style="color: rgba(255,255,255,0.4); font-size: 0.7rem; padding-top: 4px; padding-bottom: 4px;">
                الإدارة
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('audit-logs.*') ? 'active' : '' }}" href="{{ route('audit-logs.index') }}">
                    <i class="fas fa-history"></i>
                    <span>سجل العمليات</span>
                </a>
            </li>
            @endif
        </ul>

        <div class="sidebar-user">
            <div class="d-flex align-items-center gap-3">
                <div class="user-avatar">{{ mb_substr(auth()->user()->name, 0, 1) }}</div>
                <div class="flex-grow-1">
                    <div class="user-name">{{ auth()->user()->name }}</div>
                    <div class="user-role">
                        <span class="badge bg-{{ auth()->user()->isAdmin() ? 'warning text-dark' : 'secondary' }} badge-sm">
                            {{ auth()->user()->isAdmin() ? 'مدير' : 'موظف' }}
                        </span>
                    </div>
                </div>
                <form action="{{ route('logout') }}" method="POST" class="m-0">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-outline-light" title="تسجيل خروج">
                        <i class="fas fa-sign-out-alt"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Mobile Overlay -->
    <div id="sidebarOverlay" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); z-index:1025;" onclick="toggleSidebar()"></div>

    <!-- Main Content -->
    <div class="main-content" id="mainContent">
        <!-- Top Navbar -->
        <nav class="top-navbar">
            <div class="d-flex align-items-center gap-3">
                <button class="mobile-toggle" onclick="toggleSidebar()">
                    <i class="fas fa-bars"></i>
                </button>
                <span class="page-title">@yield('title', 'نظام إدارة الزبائن')</span>
            </div>
            <div class="navbar-actions">
                <span class="text-muted small d-none d-md-inline">
                    <i class="far fa-clock"></i>
                    <span id="currentDateTime"></span>
                </span>
            </div>
        </nav>

        <!-- Content -->
        <div class="content-area">
            @yield('content')
        </div>
    </div>
    @endauth

    @guest
    <div class="main-content">
        @yield('content')
    </div>
    @endguest

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>

    <script>
        // ===== Display Current Time =====
        function updateDateTime() {
            const now = new Date();
            const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric', hour: '2-digit', minute: '2-digit', hour12: true };
            const el = document.getElementById('currentDateTime');
            if (el) el.textContent = now.toLocaleDateString('ar-SA', options);
        }
        updateDateTime();
        setInterval(updateDateTime, 60000);

        // ===== Sidebar Toggle =====
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');
            sidebar.classList.toggle('active');
            overlay.style.display = sidebar.classList.contains('active') ? 'block' : 'none';
        }

        window.addEventListener('resize', function() {
            if (window.innerWidth > 768) {
                const sidebar = document.getElementById('sidebar');
                const overlay = document.getElementById('sidebarOverlay');
                sidebar.classList.remove('active');
                overlay.style.display = 'none';
            }
        });

        // ===== Global AJAX Setup =====
        $.ajaxSetup({
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
        });

        // ===== Loading Overlay =====
        function showLoading() { document.getElementById('loadingOverlay').classList.add('active'); }
        function hideLoading() { document.getElementById('loadingOverlay').classList.remove('active'); }

        document.addEventListener('submit', function(e) {
            if (e.target.tagName === 'FORM' && !e.target.classList.contains('no-loading')) {
                showLoading();
            }
        });

        // ===== SweetAlert Notifications =====
        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: '✅ تمت العملية بنجاح',
                text: @json(session('success')),
                confirmButtonText: 'حسناً',
                confirmButtonColor: '#667eea',
                timer: 3000,
                timerProgressBar: true
            });
        @endif

        @if(session('error'))
            Swal.fire({
                icon: 'error',
                title: '❌ حدث خطأ',
                text: @json(session('error')),
                confirmButtonText: 'حسناً',
                confirmButtonColor: '#eb3349'
            });
        @endif

        @if($errors->any())
            Swal.fire({
                icon: 'error',
                title: '❌ تحقق من البيانات المدخلة',
                html: `{!! implode('<br>', $errors->all()) !!}`,
                confirmButtonText: 'حسناً',
                confirmButtonColor: '#eb3349'
            });
        @endif

        // ===== Global Delete Confirmation =====
        window.confirmDelete = function(formId, message) {
            Swal.fire({
                title: 'تأكيد الحذف',
                text: message || 'هل أنت متأكد من رغبتك في الحذف؟ لا يمكن التراجع عن هذا الإجراء.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'نعم، حذف',
                cancelButtonText: 'إلغاء',
                confirmButtonColor: '#eb3349',
                cancelButtonColor: '#6c757d',
                reverseButtons: true,
                showLoaderOnConfirm: true,
                preConfirm: () => { document.getElementById(formId).submit(); }
            });
        };

        document.addEventListener('click', function(e) {
            const btn = e.target.closest('.btn-delete-trigger');
            if (btn) {
                e.preventDefault();
                confirmDelete(btn.dataset.formId, btn.dataset.message);
            }
        });
    </script>
    @stack('scripts')
</body>
</html>
