<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'نظام المخالفات') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=cairo:400,500,600,700&display=swap" rel="stylesheet" />

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <!-- Bootstrap CSS -->

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.rtl.min.css">
   
    <!-- Custom CSS -->
    <style>
        :root {
            --primary-color: #2563eb;
            --primary-dark: #1d4ed8;
            --secondary-color: #64748b;
            --success-color: #10b981;
            --danger-color: #ef4444;
            --sidebar-width: 280px;
            --sidebar-collapsed: 70px;
            --header-height: 70px;
            --transition-speed: 0.3s;
        }

        * {
            font-family: 'Cairo', sans-serif;
        }

        body {
            background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* Sidebar Enhanced */
        .sidebar {
            width: var(--sidebar-width);
            background: linear-gradient(180deg, #1e293b 0%, #0f172a 100%);
            color: white;
            height: 100vh;
            position: fixed;
            right: 0;
            top: 0;
            transition: all var(--transition-speed) ease;
            z-index: 1000;
            box-shadow: 5px 0 15px rgba(0, 0, 0, 0.1);
            overflow-y: auto;
        }

        .sidebar.collapsed {
            width: var(--sidebar-collapsed);
        }

        .sidebar-header {
            padding: 1.5rem 1rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .logo-container {
            display: flex;
            align-items: center;
            gap: 12px;
            transition: opacity var(--transition-speed);
        }

        .sidebar.collapsed .logo-container {
            opacity: 0;
            pointer-events: none;
        }

        .logo {
            width: 40px;
            height: 40px;
            background: linear-gradient(45deg, var(--primary-color), #3b82f6);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            color: white;
        }

        .app-name {
            font-weight: 700;
            font-size: 1.4rem;
            background: linear-gradient(to right, #60a5fa, #93c5fd);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        /* Sidebar Navigation */
        .nav-menu {
            padding: 1rem 0;
        }

        .nav-item {
            margin-bottom: 5px;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #cbd5e1;
            padding: 0.85rem 1.5rem;
            text-decoration: none;
            transition: all 0.2s;
            border-right: 3px solid transparent;
            position: relative;
            overflow: hidden;
        }

        .nav-link:hover {
            background: rgba(255, 255, 255, 0.05);
            color: white;
            border-right-color: var(--primary-color);
        }

        .nav-link.active {
            background: rgba(37, 99, 235, 0.15);
            color: white;
            border-right-color: var(--primary-color);
        }

        .nav-link.active::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            height: 100%;
            width: 3px;
            background: var(--primary-color);
        }

        .nav-icon {
            font-size: 1.2rem;
            width: 24px;
            text-align: center;
            transition: transform var(--transition-speed);
        }

        .nav-text {
            transition: opacity var(--transition-speed), transform var(--transition-speed);
        }

        .sidebar.collapsed .nav-text {
            opacity: 0;
            transform: translateX(10px);
            pointer-events: none;
        }

        .sidebar.collapsed .nav-link {
            justify-content: center;
            padding: 0.85rem 0.5rem;
        }

        /* User Profile Section */
        .user-profile {
            padding: 1rem 1.5rem;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            position: absolute;
            bottom: 0;
            width: 100%;
            background: rgba(15, 23, 42, 0.8);
            backdrop-filter: blur(10px);
        }

        .sidebar.collapsed .user-profile {
            padding: 1rem 0.5rem;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            background: linear-gradient(45deg, #8b5cf6, #6366f1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
        }

        .user-details {
            transition: opacity var(--transition-speed);
        }

        .sidebar.collapsed .user-details {
            opacity: 0;
            pointer-events: none;
        }

        .user-name {
            font-weight: 600;
            margin-bottom: 0;
            color: white;
        }

        .user-role {
            font-size: 0.8rem;
            color: #94a3b8;
        }

        /* Main Content Area */
        .main-content {
            margin-right: var(--sidebar-width);
            transition: margin-right var(--transition-speed);
            min-height: 100vh;
        }

        .sidebar.collapsed~.main-content {
            margin-right: var(--sidebar-collapsed);
        }

        /* Header */
        .main-header {
            height: var(--header-height);
            background: white;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 2rem;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .header-left {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .toggle-btn {
            background: none;
            border: none;
            color: var(--secondary-color);
            font-size: 1.5rem;
            cursor: pointer;
            transition: color 0.2s;
            padding: 0.5rem;
            border-radius: 8px;
        }

        .toggle-btn:hover {
            color: var(--primary-color);
            background: #f1f5f9;
        }

        .page-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: #1e293b;
            margin: 0;
        }

        .header-right {
            display: flex;
            align-items: center;
            gap: 1.5rem;
        }

        /* Content Container */
        .content-container {
            padding: 2rem;
        }

        /* Alerts */
        .alert-custom {
            border: none;
            border-radius: 10px;
            padding: 1rem 1.5rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 1.5rem;
            animation: slideIn 0.3s ease;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .alert-success {
            background: linear-gradient(135deg, #d1fae5, #a7f3d0);
            color: #065f46;
            border-right: 4px solid var(--success-color);
        }

        /* Cards */
        .dashboard-card {
            background: white;
            border-radius: 12px;
            padding: 1.5rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            transition: transform 0.3s, box-shadow 0.3s;
            border: 1px solid #e2e8f0;
        }

        .dashboard-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 15px rgba(0, 0, 0, 0.1);
        }

        .card-icon {
            width: 50px;
            height: 50px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin-bottom: 1rem;
        }

        /* Mobile Responsive */
        @media (max-width: 992px) {
            .sidebar {
                transform: translateX(100%);
                width: var(--sidebar-width);
            }

            .sidebar.mobile-open {
                transform: translateX(0);
            }

            .main-content {
                margin-right: 0;
            }

            .main-header {
                padding: 0 1rem;
            }

            .content-container {
                padding: 1rem;
            }

            .mobile-overlay {
                display: none;
                position: fixed;
                top: 0;
                right: 0;
                width: 100%;
                height: 100%;
                background: rgba(0, 0, 0, 0.5);
                z-index: 999;
            }

            .mobile-overlay.active {
                display: block;
            }
        }

        /* Scrollbar Styling */
        .sidebar::-webkit-scrollbar {
            width: 5px;
        }

        .sidebar::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.05);
        }

        .sidebar::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.2);
            border-radius: 10px;
        }
    </style>
</head>

<body>

    <!-- Mobile Overlay -->
    <div class="mobile-overlay" id="mobileOverlay"></div>

    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <div class="logo-container">
                <div class="logo">
                    <i class="fas fa-graduation-cap"></i>
                </div>
                <div class="app-name">نظام المخالفات</div>
            </div>
            <button class="toggle-btn d-none d-lg-block" id="toggleSidebar">
                <i class="fas fa-chevron-right"></i>
            </button>
        </div>

        <nav class="nav-menu">
            <ul class="list-unstyled mb-0">
                <!-- تم التعديل هنا: استخدام url('/') بدلا من route('dashboard') -->
                <li class="nav-item">
                    <a href="{{ url('/') }}" class="nav-link {{ request()->is('/') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-home"></i>
                        <span class="nav-text">لوحة التحكم</span>
                    </a>
                </li>

                @if(Route::has('universities.index'))
                    <li class="nav-item">
                        <a href="{{ route('universities.index') }}"
                            class="nav-link {{ request()->is('*universities*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-university"></i>
                            <span class="nav-text">الجامعات</span>
                        </a>
                    </li>
                @endif

                @if(Route::has('faculties.index'))
                    <li class="nav-item">
                        <a href="{{ route('faculties.index') }}"
                            class="nav-link {{ request()->is('*faculties*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-building"></i>
                            <span class="nav-text">الكليات</span>
                        </a>
                    </li>
                @endif
                {{-- @can('view_programs') --}}


                @if(Route::has('programs.index'))
                    <li class="nav-item">
                        <a href="{{ route('programs.index') }}"
                            class="nav-link {{ request()->is('*programs*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-book-open"></i>
                            <span class="nav-text">البرامج</span>
                        </a>
                    </li>
                @endif
                {{-- @endcan --}}

                @if(Route::has('exception_requests.index'))
                    <li class="nav-item">
                        <a href="{{ route('minutes.index') }}"
                            class="nav-link {{ request()->is('*exception*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-file-alt"></i>
                            <span class="nav-text">المذكرات</span>
                        </a>
                    </li>
                @endif

                @if(Route::has('students.index'))
                    <li class="nav-item">
                        <a href="{{ route('students.index') }}"
                            class="nav-link {{ request()->is('*students*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-user-graduate"></i>
                            <span class="nav-text">الطلاب</span>
                        </a>
                    </li>
                @endif

                <!-- قسم إدارة النظام -->
                <li class="nav-item mt-3">
                    <div class="px-3 py-2 text-muted small">
                        <i class="fas fa-cog me-2"></i>
                        <span class="nav-text">إدارة النظام</span>
                    </div>
                </li>
                {{-- @can('view_users') --}}


                @if(Route::has('users.index'))
                    <li class="nav-item">
                        <a href="{{ route('users.index') }}"
                            class="nav-link {{ request()->is('*users*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-users-cog"></i>
                            <span class="nav-text">المستخدمين</span>
                        </a>
                    </li>
                @endif
                {{-- @endcan --}}

                @if(Route::has('roles.index'))
                    <li class="nav-item">
                        <a href="{{ route('roles.index') }}"
                            class="nav-link {{ request()->is('*roles*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-user-shield"></i>
                            <span class="nav-text">الأدوار</span>
                        </a>
                    </li>
                @endif

                <!-- يمكنك إضافة روابط أخرى إذا أردت -->
                <!--
            <li class="nav-item">
                <a href="#" class="nav-link">
                    <i class="nav-icon fas fa-chart-bar"></i>
                    <span class="nav-text">التقارير</span>
                </a>
            </li>

            <li class="nav-item">
                <a href="#" class="nav-link">
                    <i class="nav-icon fas fa-cog"></i>
                    <span class="nav-text">الإعدادات</span>
                </a>
            </li>
            -->
            </ul>
        </nav>

        <div class="user-profile">
            <div class="user-info">
                <div class="user-avatar">
                    @auth
                        {{ substr(Auth::user()->name ?? 'م', 0, 1) }}
                    @else
                        م
                    @endauth
                </div>
                <div class="user-details">
                    <p class="user-name mb-1">
                        <!--
                    @auth
                        {{ Auth::user()->name ?? 'مستخدم' }}
                    @else
                        زائر
                    @endauth
                    </p>
                    <small class="user-role">
@auth
                        {{ Auth::user()->role ?? 'مسؤول' }}
                    @else
                        غير مسجل
                    @endauth
                    </small>
-->
                </div>
                @auth
                    <form method="POST" action="{{ route('logout') }}" class="ms-auto">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-outline-light">
                            <i class="fas fa-sign-out-alt"></i>
                        </button>
                    </form>
                @endauth
            </div>
        </div>
    </aside>

    <!-- Main Content -->
    <div class="main-content" id="mainContent">
        <!-- Header -->
        <header class="main-header">
            <div class="header-left">
                <button class="toggle-btn d-lg-none" id="mobileToggle">
                    <i class="fas fa-bars"></i>
                </button>
                <h1 class="page-title">لوحة التحكم</h1>
            </div>

            <div class="header-right">
                <div class="position-relative">
                    <button class="btn btn-light rounded-circle" id="notificationBtn">
                        <i class="fas fa-bell"></i>
                        <span class="position-absolute top-0 start-0 translate-middle badge rounded-pill bg-danger">
                            0
                        </span>
                    </button>
                </div>

                <!-- يمكنك إزالة أو تعديل هذا القسم إذا لم يكن لديك نظام مظاهر -->
                <!--
            <div class="dropdown">
                <button class="btn btn-light rounded-pill d-flex align-items-center" type="button" data-bs-toggle="dropdown">
                    <i class="fas fa-sun me-2"></i>
                    <span>المظهر</span>
                </button>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="#" id="lightMode"><i class="fas fa-sun me-2"></i>فاتح</a></li>
                    <li><a class="dropdown-item" href="#" id="darkMode"><i class="fas fa-moon me-2"></i>داكن</a></li>
                </ul>
            </div>
            -->
            </div>
        </header>

        <!-- Content -->
        <div class="content-container">
            @if(session('success'))
                <div class="alert alert-success alert-custom">
                    <i class="fas fa-check-circle fa-lg"></i>
                    <div>
                        <strong>تم بنجاح!</strong>
                        <p class="mb-0">{{ session('success') }}</p>
                    </div>
                    <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <!-- محتوى Dashboard الخاص بك -->
            @yield('content')

        </div>
    </div>

    <!-- Bootstrap JS -->
     <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Custom JavaScript -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Toggle Sidebar
            const sidebar = document.getElementById('sidebar');
            const mainContent = document.getElementById('mainContent');
            const toggleBtn = document.getElementById('toggleSidebar');
            const mobileToggle = document.getElementById('mobileToggle');
            const mobileOverlay = document.getElementById('mobileOverlay');

            if (toggleBtn) {
                toggleBtn.addEventListener('click', function () {
                    sidebar.classList.toggle('collapsed');
                    const icon = this.querySelector('i');
                    if (sidebar.classList.contains('collapsed')) {
                        icon.className = 'fas fa-chevron-left';
                    } else {
                        icon.className = 'fas fa-chevron-right';
                    }
                });
            }

            // Mobile Toggle
            if (mobileToggle) {
                mobileToggle.addEventListener('click', function () {
                    sidebar.classList.add('mobile-open');
                    mobileOverlay.classList.add('active');
                });
            }

            // Close sidebar on mobile when clicking overlay
            if (mobileOverlay) {
                mobileOverlay.addEventListener('click', function () {
                    sidebar.classList.remove('mobile-open');
                    this.classList.remove('active');
                });
            }

            // Active Navigation Link
            const currentPath = window.location.pathname;
            document.querySelectorAll('.nav-link').forEach(link => {
                if (link.getAttribute('href') === currentPath ||
                    link.getAttribute('href') === window.location.origin + currentPath ||
                    (currentPath === '/' && link.getAttribute('href') === window.location.origin + '/')) {
                    link.classList.add('active');
                } else {
                    link.classList.remove('active');
                }
            });

            // Auto-hide alerts after 5 seconds
            const alerts = document.querySelectorAll('.alert-custom');
            alerts.forEach(alert => {
                setTimeout(() => {
                    if (alert.parentNode) {
                        const bsAlert = new bootstrap.Alert(alert);
                        bsAlert.close();
                    }
                }, 5000);
            });
        });
    </script>
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script>
        $(document).ready(function () {

            // عند اختيار الجامعة
            $('#university_filter').on('change', function () {
                let universityId = $(this).val();

                $('#faculty_filter')
                    .prop('disabled', true)
                    .html('<option>جار التحميل...</option>');

                $('#program_filter')
                    .prop('disabled', true)
                    .html('<option>اختر برنامج</option>');

                if (!universityId) {
                    $('#faculty_filter').html('<option>اختر كلية</option>');
                    return;
                }

                $.get('/ajax/faculties/' + universityId, function (response) {

                    let options = '<option value="">اختر كلية</option>';

                    response.data.forEach(function (fac) {
                        options += `<option value="${fac.id}">${fac.name_ar}</option>`;
                    });

                    $('#faculty_filter')
                        .html(options)
                        .prop('disabled', false);
                });
            });


            // عند اختيار الكلية
            $('#faculty_filter').on('change', function () {
                let facultyId = $(this).val();

                $('#program_filter')
                    .prop('disabled', true)
                    .html('<option>جار التحميل...</option>');

                if (!facultyId) {
                    $('#program_filter').html('<option>اختر برنامج</option>');
                    return;
                }

                $.get('/ajax/programs/' + facultyId, function (response) {

                    let options = '<option value="">اختر برنامج</option>';

                    response.data.forEach(function (prog) {
                        options += `<option value="${prog.id}">${prog.name_ar}</option>`;
                    });

                    $('#program_filter')
                        .html(options)
                        .prop('disabled', false);
                });
            });

        });
    </script>
    @stack('scripts')
</body>

</html>