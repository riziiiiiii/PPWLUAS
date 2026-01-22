{{-- resources/views/layouts/app.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'LabConnect - Portal Eksplorasi Alat')</title>
    
    <!-- CSS & Scripts -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/lucide/0.263.0/lucide.min.js"></script>
    
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap');
        
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f8fafc;
        }

        .hero-gradient {
            background: radial-gradient(circle at top right, #e0f2fe, #f8fafc 40%);
        }

        .glass-nav {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(226, 232, 240, 0.8);
        }

        .category-card:hover .icon-box {
            transform: scale(1.1) rotate(-5deg);
        }

        .tool-card {
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        .tool-card:hover {
            transform: translateY(-12px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.05), 0 10px 10px -5px rgba(0, 0, 0, 0.02);
        }

        .nav-link-active {
            color: #2563eb;
        }

        .nav-link-active::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 100%;
            height: 2px;
            background: #2563eb;
            border-radius: 2px;
        }

        /* Animasi masuk */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .animate-fade {
            animation: fadeIn 0.5s ease forwards;
        }

        /* Custom styles untuk form */
        .form-input {
            width: 100%;
            padding: 0.75rem 1rem;
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 0.75rem;
            outline: none;
            transition: all 0.2s;
        }
        
        .form-input:focus {
            box-shadow: 0 0 0 2px rgba(59, 130, 246, 0.2);
            border-color: #3b82f6;
            background-color: white;
        }
        
        .form-label {
            display: block;
            font-size: 0.875rem;
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 0.5rem;
        }

        /* Auth card styles */
        .auth-card {
            background: white;
            border-radius: 1.5rem;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05), 0 10px 10px -5px rgba(0, 0, 0, 0.02);
            border: 1px solid #e2e8f0;
            overflow: hidden;
        }

        .auth-card-header {
            padding: 2.5rem 2.5rem 0 2.5rem;
        }

        .auth-card-body {
            padding: 1.5rem 2.5rem 2.5rem 2.5rem;
        }

        /* Image styles */
        .category-image {
            width: 100%;
            height: 8rem;
            object-fit: cover;
            border-radius: 1rem;
            margin-bottom: 1rem;
        }

        .tool-image {
            width: 100%;
            height: 12rem;
            object-fit: cover;
        }

        /* Dropdown menu styles */
        .dropdown-menu {
            opacity: 0;
            visibility: hidden;
            transform: translateY(-10px);
            transition: all 0.2s ease;
        }

        .group:hover .dropdown-menu {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        /* Custom checkbox */
        .custom-checkbox {
            width: 1rem;
            height: 1rem;
            border-radius: 0.25rem;
            border: 1px solid #cbd5e1;
            background-color: white;
            cursor: pointer;
        }

        .custom-checkbox:checked {
            background-color: #3b82f6;
            border-color: #3b82f6;
        }

        /* Button styles */
        .btn-primary {
            background-color: #3b82f6;
            color: white;
            font-weight: 600;
            padding: 0.875rem 1.5rem;
            border-radius: 0.75rem;
            transition: all 0.2s;
            border: none;
            cursor: pointer;
            width: 100%;
        }

        .btn-primary:hover {
            background-color: #2563eb;
            box-shadow: 0 10px 15px -3px rgba(59, 130, 246, 0.3);
        }

        .btn-outline {
            background-color: white;
            color: #1e293b;
            font-weight: 600;
            padding: 0.875rem 1.5rem;
            border-radius: 0.75rem;
            transition: all 0.2s;
            border: 1px solid #e2e8f0;
            cursor: pointer;
            width: 100%;
        }

        .btn-outline:hover {
            background-color: #f8fafc;
            border-color: #cbd5e1;
        }
    </style>
</head>
<body class="text-slate-900 hero-gradient min-h-screen">
    
    <!-- Navigation -->
    <nav class="glass-nav sticky top-0 z-50 px-6 py-4">
        <div class="max-w-7xl mx-auto flex items-center justify-between">
            <a href="{{ route('home') }}" class="flex items-center gap-2">
                <div class="w-10 h-10 bg-blue-600 rounded-xl flex items-center justify-center text-white shadow-lg shadow-blue-200">
                    <i data-lucide="microscope" class="w-6 h-6"></i>
                </div>
                <span class="font-bold text-xl tracking-tight">LabConnect<span class="text-blue-600">.</span></span>
            </a>

            <div class="hidden md:flex items-center gap-8">
                <a href="{{ route('home') }}" id="btn-home" class="relative text-sm font-semibold text-slate-600 hover:text-blue-600 transition {{ request()->routeIs('home') ? 'nav-link-active text-blue-600' : '' }}">Beranda</a>
                <a href="{{ route('explore') }}" id="btn-explore" class="relative text-sm font-semibold text-slate-600 hover:text-blue-600 transition {{ request()->routeIs('explore') ? 'nav-link-active text-blue-600' : '' }}">Eksplorasi Alat</a>
                <a href="{{ route('loan') }}" id="btn-loan" class="relative text-sm font-semibold text-slate-600 hover:text-blue-600 transition {{ request()->routeIs('loan') ? 'nav-link-active text-blue-600' : '' }}">Pinjaman Saya</a>
            </div>

            <div class="flex items-center gap-4">
                @auth
                    <!-- User is logged in -->
                    <div class="flex items-center gap-3">
                        <span class="text-sm text-slate-600 hidden md:block">{{ Auth::user()->name }}</span>
                        <div class="relative group">
                            <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=0ea5e9&color=fff" 
                                 class="w-9 h-9 rounded-full border-2 border-white shadow-sm cursor-pointer" 
                                 alt="User">
                            <div class="dropdown-menu absolute right-0 top-full mt-2 w-48 bg-white rounded-xl shadow-lg border border-slate-100 py-2 z-50">
                               
                               
                                <div class="h-px bg-slate-100 my-1"></div>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="w-full text-left flex items-center gap-3 px-4 py-2.5 text-sm text-rose-600 hover:bg-slate-50">
                                        <i data-lucide="log-out" class="w-4 h-4"></i>
                                        Keluar
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @else
                    <!-- User is not logged in -->
                    <button onclick="window.location.href='{{ route('login') }}'" class="p-2 text-slate-500 hover:bg-slate-100 rounded-full transition relative">
                        <i data-lucide="user" class="w-5 h-5"></i>
                    </button>
                    <div class="h-8 w-[1px] bg-slate-200 mx-2"></div>
                    <a href="{{ route('login') }}" class="text-sm font-semibold text-slate-600 hover:text-blue-600 transition">Masuk</a>
                    <a href="{{ route('register') }}" class="bg-blue-600 text-white px-4 py-2 rounded-xl text-sm font-bold hover:bg-blue-700 transition">Daftar</a>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-6 py-8">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="max-w-7xl mx-auto px-6 py-12 border-t border-slate-200 mt-20">
        <div class="flex flex-col md:flex-row justify-between items-center gap-8 text-slate-400 text-sm">
            <div class="flex items-center gap-2 opacity-50 grayscale">
                <div class="w-6 h-6 bg-slate-600 rounded-lg flex items-center justify-center text-white">
                    <i data-lucide="microscope" class="w-3 h-3"></i>
                </div>
                <span class="font-bold text-lg">LabConnect.</span>
            </div>
            <div class="flex gap-8">
                <a href="#" class="hover:text-slate-600 transition">Kebijakan Privasi</a>
                <a href="#" class="hover:text-slate-600 transition">Pusat Bantuan</a>
                <a href="#" class="hover:text-slate-600 transition">Syarat & Ketentuan</a>
            </div>
            <p>&copy; 2026 LabConnect. Hak Cipta Dilindungi.</p>
        </div>
    </footer>

    <!-- JavaScript -->
    <script>
        // Inisialisasi Lucide icons - HANYA SATU KALI
        document.addEventListener('DOMContentLoaded', function() {
            // Inisialisasi Lucide icons
            if (typeof lucide !== 'undefined') {
                lucide.createIcons();
            }
            
            // Set default dates untuk form peminjaman (jika ada)
            if (window.location.pathname.includes('/loan')) {
                setDefaultDates();
            }

            // Handle dropdown menu
            document.querySelectorAll('.group > img').forEach(avatar => {
                avatar.addEventListener('click', function(e) {
                    e.stopPropagation();
                    const menu = this.parentNode.querySelector('.dropdown-menu');
                    if (menu.classList.contains('opacity-0')) {
                        menu.classList.remove('opacity-0', 'invisible');
                        menu.classList.add('opacity-100', 'visible');
                    } else {
                        menu.classList.remove('opacity-100', 'visible');
                        menu.classList.add('opacity-0', 'invisible');
                    }
                });
            });

            // Close dropdown when clicking outside
            document.addEventListener('click', function(e) {
                if (!e.target.closest('.group')) {
                    document.querySelectorAll('.dropdown-menu').forEach(menu => {
                        menu.classList.remove('opacity-100', 'visible');
                        menu.classList.add('opacity-0', 'invisible');
                    });
                }
            });
        });

        // Set default dates untuk form peminjaman
        function setDefaultDates() {
            const today = new Date().toISOString().split('T')[0];
            const startDate = new Date();
            startDate.setDate(startDate.getDate() + 1);
            const endDate = new Date();
            endDate.setDate(endDate.getDate() + 3);
            
            document.querySelectorAll('input[type="date"]').forEach(input => {
                input.min = today;
                if (!input.value) {
                    if (input.previousElementSibling?.textContent.includes('Mulai')) {
                        input.value = startDate.toISOString().split('T')[0];
                    } else if (input.previousElementSibling?.textContent.includes('Selesai')) {
                        input.value = endDate.toISOString().split('T')[0];
                    }
                }
            });
        }

        // Form submission handling
        document.getElementById('loanForm')?.addEventListener('submit', function(e) {
            e.preventDefault();
            alert('Formulir peminjaman berhasil diajukan! Permintaan Anda akan diproses dalam 1-2 hari kerja.');
            this.reset();
            setDefaultDates();
        });
    </script>
</body>
</html>