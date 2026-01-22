<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'LabConnect - Admin')</title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
    
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    <!-- Custom Styles -->
    <style>
        .sidebar-link.active {
            background-color: #3b82f6;
            color: white;
        }
        .sidebar-link.active:hover {
            background-color: #2563eb;
        }
        .sidebar-link:hover:not(.active) {
            background-color: #f8fafc;
        }
    </style>
</head>
<body class="bg-slate-50">
    <div class="flex min-h-screen">
        <!-- Sidebar -->
        <aside class="w-64 bg-white border-r border-slate-200 hidden md:block">
            <div class="p-6">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2">
                    <div class="w-8 h-8 bg-blue-600 rounded-lg flex items-center justify-center">
                        <i data-lucide="flask-conical" class="w-5 h-5 text-white"></i>
                    </div>
                    <span class="text-xl font-bold text-slate-900">LabConnect</span>
                    <span class="text-xs bg-blue-100 text-blue-600 px-2 py-1 rounded">Admin</span>
                </a>
            </div>
            
            <nav class="px-4 space-y-1">
                <!-- Dashboard -->
                <a href="{{ route('admin.dashboard') }}" 
                   class="flex items-center gap-3 px-4 py-3 rounded-xl sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i data-lucide="layout-dashboard" class="w-5 h-5"></i>
                    <span>Dashboard</span>
                </a>
                
                <!-- Users -->
                <a href="{{ route('admin.users') }}" 
                   class="flex items-center gap-3 px-4 py-3 rounded-xl sidebar-link {{ request()->routeIs('admin.users*') ? 'active' : '' }}">
                    <i data-lucide="users" class="w-5 h-5"></i>
                    <span>Kelola Pengguna</span>
                </a>
                
                <!-- Tools -->
                <a href="{{ route('admin.tools') }}" 
                   class="flex items-center gap-3 px-4 py-3 rounded-xl sidebar-link {{ request()->routeIs('admin.tools*') ? 'active' : '' }}">
                    <i data-lucide="package" class="w-5 h-5"></i>
                    <span>Kelola Alat</span>
                </a>
                
                <!-- Loans -->
                <a href="{{ route('admin.loans') }}" 
                   class="flex items-center gap-3 px-4 py-3 rounded-xl sidebar-link {{ request()->routeIs('admin.loans*') ? 'active' : '' }}">
                    <i data-lucide="clipboard-list" class="w-5 h-5"></i>
                    <span>Kelola Peminjaman</span>
                </a>
                
                <!-- Reports -->
               
                
                <!-- Divider -->
                <div class="pt-4 border-t border-slate-200">
                    
                    
                    <a href="{{ route('logout') }}" 
                       onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                       class="flex items-center gap-3 px-4 py-3 rounded-xl sidebar-link">
                        <i data-lucide="log-out" class="w-5 h-5"></i>
                        <span>Logout</span>
                    </a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
                        @csrf
                    </form>
                </div>
            </nav>
        </aside>
        
        <!-- Mobile Header -->
        <header class="md:hidden bg-white border-b border-slate-200 p-4">
            <div class="flex items-center justify-between">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2">
                    <div class="w-8 h-8 bg-blue-600 rounded-lg flex items-center justify-center">
                        <i data-lucide="flask-conical" class="w-5 h-5 text-white"></i>
                    </div>
                    <span class="text-lg font-bold text-slate-900">LabConnect</span>
                </a>
                <button @click="mobileMenuOpen = !mobileMenuOpen" class="p-2">
                    <i data-lucide="menu" class="w-6 h-6"></i>
                </button>
            </div>
            
            <!-- Mobile Menu -->
            <div x-show="mobileMenuOpen" x-cloak class="mt-4 space-y-2">
                <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2 rounded-lg bg-blue-50 text-blue-600">
                    Dashboard
                </a>
                <a href="{{ route('admin.users') }}" class="block px-4 py-2 rounded-lg hover:bg-slate-50">
                    Kelola Pengguna
                </a>
                <a href="{{ route('admin.tools') }}" class="block px-4 py-2 rounded-lg hover:bg-slate-50">
                    Kelola Alat
                </a>
                <a href="{{ route('admin.loans') }}" class="block px-4 py-2 rounded-lg hover:bg-slate-50">
                    Kelola Peminjaman
                </a>
                <a href="{{ route('dashboard') }}" class="block px-4 py-2 rounded-lg hover:bg-slate-50">
                    Kembali ke User
                </a>
            </div>
        </header>
        
        <!-- Main Content -->
        <main class="flex-1 p-4 md:p-8">
            @yield('content')
        </main>
    </div>
    
    <script>
        // Initialize icons
        lucide.createIcons();
        
        // Alpine.js data
        document.addEventListener('alpine:init', () => {
            Alpine.data('adminLayout', () => ({
                mobileMenuOpen: false,
                init() {
                    // Check active menu on load
                    this.setActiveMenu();
                },
                setActiveMenu() {
                    // Function to set active menu based on current route
                }
            }));
        });
    </script>
</body>
</html>