@extends('layouts.app')

@section('title', 'LabConnect - Beranda')

@section('content')
<div class="animate-fade space-y-12">
    <!-- Hero Header -->
    <div class="text-center space-y-4 py-10">
        <h1 class="text-4xl md:text-6xl font-extrabold tracking-tight text-slate-900">
            Cari Alat Lab <br> <span class="text-blue-600">Jadi Lebih Mudah.</span>
        </h1>
        <p class="text-slate-500 text-lg max-w-2xl mx-auto">
            Akses ribuan peralatan laboratorium universitas secara digital. Pinjam, pantau, kembangkan riset dalam satu pintu.
        </p>
        <div class="flex justify-center max-w-xl mx-auto pt-4">
          
        </div>
    </div>

    <!-- Categories Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        <!-- Container 1: Kategori Teknik & Elektro -->
        <div class="category-container group bg-white p-8 rounded-[2.5rem] border-2 border-blue-100 shadow-lg hover:shadow-2xl hover:shadow-blue-100/50 transition-all duration-300">
            <!-- Header dengan Background Image TEKNIK & ELEKTRO -->
            <div class="relative rounded-2xl overflow-hidden mb-8 h-48">
                <!-- Ganti gambar dengan tema teknik/elektro -->
                <img src="https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" 
                     alt="Teknik & Elektro" 
                     class="w-full h-full object-cover">
                <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent"></div>
                <div class="absolute bottom-6 left-6 right-6">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 bg-white/20 backdrop-blur-sm rounded-2xl flex items-center justify-center">
                                <i data-lucide="cpu" class="w-6 h-6 text-white"></i>
                            </div>
                            <h2 class="text-2xl font-bold text-white">Teknik & Elektro</h2>
                        </div>
                        <a href="{{ route('explore') }}" class="text-white font-bold text-sm flex items-center gap-1 hover:gap-2 transition-all">
                            Eksplorasi <i data-lucide="arrow-right" class="w-4 h-4"></i>
                        </a>
                    </div>
                </div>
            </div>
            
            <div class="space-y-6">
                <!-- Item 1: Mikroskopik -->
                <a href="{{ route('explore') }}" class="flex items-center gap-4 p-4 bg-slate-50 hover:bg-blue-50 rounded-2xl transition-all group/item">
                    <div class="relative w-16 h-16 shrink-0">
                        <!-- Gambar mikroskop untuk teknik -->
                        <img src="https://images.unsplash.com/photo-1582719508461-905c673771fd?ixlib=rb-4.0.3&auto=format&fit=crop&w=200&q=80" 
                             alt="Mikroskop Digital" 
                             class="w-full h-full object-cover rounded-xl">
                        <div class="absolute -top-1 -right-1 w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center">
                            <i data-lucide="microscope" class="w-4 h-4 text-blue-600"></i>
                        </div>
                    </div>
                    <div class="flex-1">
                        <h3 class="font-bold text-slate-800">Mikroskop Digital</h3>
                        <p class="text-xs text-slate-500">Mikroskop elektron & digital</p>
                        <div class="flex items-center gap-2 mt-1">
                            <span class="text-xs font-semibold text-blue-600 bg-blue-50 px-2 py-1 rounded-full">2 Alat</span>
                            <span class="text-xs text-slate-400">•</span>
                            <span class="text-xs text-emerald-600 font-medium">Tersedia</span>
                        </div>
                    </div>
                    <i data-lucide="chevron-right" class="w-5 h-5 text-slate-400 group-hover/item:text-blue-600 transition"></i>
                </a>
                
                <!-- Item 2: Elektronika -->
               <!-- Item 2: Elektronika -->
<a href="{{ route('explore') }}" class="flex items-center gap-4 p-4 bg-slate-50 hover:bg-purple-50 rounded-2xl transition-all group/item">
    <div class="relative w-16 h-16 shrink-0">
        <!-- Gambar sirkuit/elektronika yang berfungsi -->
        <img src="https://images.unsplash.com/photo-1558494949-ef010cbdcc31?ixlib=rb-4.0.3&auto=format&fit=crop&w=200&q=80" 
             alt="Instrumentasi" 
             class="w-full h-full object-cover rounded-xl">
        <div class="absolute -top-1 -right-1 w-8 h-8 bg-purple-100 rounded-full flex items-center justify-center">
            <i data-lucide="circuit-board" class="w-4 h-4 text-purple-600"></i>
        </div>
    </div>
    <div class="flex-1">
        <h3 class="font-bold text-slate-800">Instrumentasi</h3>
        <p class="text-xs text-slate-500">Oscilloscope, multimeter, generator</p>
        <div class="flex items-center gap-2 mt-1">
            <span class="text-xs font-semibold text-purple-600 bg-purple-50 px-2 py-1 rounded-full">2 Alat</span>
            <span class="text-xs text-slate-400">•</span>
            <span class="text-xs text-emerald-600 font-medium">Tersedia</span>
        </div>
    </div>
    <i data-lucide="chevron-right" class="w-5 h-5 text-slate-400 group-hover/item:text-purple-600 transition"></i>
</a>
            </div>
            
            <!-- Stats Footer -->
            <div class="mt-8 pt-6 border-t border-slate-100">
                <div class="flex justify-between items-center">
                    <div class="text-sm text-slate-600">
                        <span class="font-semibold text-slate-800">2 Total Alat</span>
                        <span class="mx-2">•</span>
                        <span>4 Laboratorium</span>
                    </div>
                    <button onclick="window.location.href='{{ route('explore') }}'" 
                            class="px-4 py-2 bg-blue-600 text-white text-sm font-semibold rounded-xl hover:bg-blue-700 transition flex items-center gap-2">
                        <i data-lucide="eye" class="w-4 h-4"></i>
                        Lihat Detail
                    </button>
                </div>
            </div>
        </div>

        <!-- Container 2: Kategori Sains & Kimia -->
        <div class="category-container group bg-white p-8 rounded-[2.5rem] border-2 border-emerald-100 shadow-lg hover:shadow-2xl hover:shadow-emerald-100/50 transition-all duration-300">
            <!-- Header dengan Background Image -->
            <div class="relative rounded-2xl overflow-hidden mb-8 h-48">
                <img src="https://images.unsplash.com/photo-1532187863486-abf9dbad1b69?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" 
                     alt="Sains & Kimia" 
                     class="w-full h-full object-cover">
                <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent"></div>
                <div class="absolute bottom-6 left-6 right-6">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 bg-white/20 backdrop-blur-sm rounded-2xl flex items-center justify-center">
                                <i data-lucide="flask-conical" class="w-6 h-6 text-white"></i>
                            </div>
                            <h2 class="text-2xl font-bold text-white">Sains & Kimia</h2>
                        </div>
                        <a href="{{ route('explore') }}" class="text-white font-bold text-sm flex items-center gap-1 hover:gap-2 transition-all">
                            Eksplorasi <i data-lucide="arrow-right" class="w-4 h-4"></i>
                        </a>
                    </div>
                </div>
            </div>
            
            <div class="space-y-6">
                <!-- Item 1: Kimia Dasar -->
                <a href="{{ route('explore') }}" class="flex items-center gap-4 p-4 bg-slate-50 hover:bg-rose-50 rounded-2xl transition-all group/item">
                    <div class="relative w-16 h-16 shrink-0">
                        <img src="https://images.unsplash.com/photo-1558618666-fcd25c85cd64?ixlib=rb-4.0.3&auto=format&fit=crop&w=200&q=80" 
                             alt="Kimia" 
                             class="w-full h-full object-cover rounded-xl">
                        <div class="absolute -top-1 -right-1 w-8 h-8 bg-rose-100 rounded-full flex items-center justify-center">
                            <i data-lucide="beaker" class="w-4 h-4 text-rose-600"></i>
                        </div>
                    </div>
                    <div class="flex-1">
                        <h3 class="font-bold text-slate-800">Kimia Dasar</h3>
                        <p class="text-xs text-slate-500">Alat analisis kimia laboratorium</p>
                        <div class="flex items-center gap-2 mt-1">
                            <span class="text-xs font-semibold text-rose-600 bg-rose-50 px-2 py-1 rounded-full">2 Alat</span>
                            <span class="text-xs text-slate-400">•</span>
                            <span class="text-xs text-emerald-600 font-medium">Tersedia</span>
                        </div>
                    </div>
                    <i data-lucide="chevron-right" class="w-5 h-5 text-slate-400 group-hover/item:text-rose-600 transition"></i>
                </a>
                
                <!-- Item 2: Biologi Molekuler -->
                <a href="{{ route('explore') }}" class="flex items-center gap-4 p-4 bg-slate-50 hover:bg-amber-50 rounded-2xl transition-all group/item">
                    <div class="relative w-16 h-16 shrink-0">
                        <img src="https://images.unsplash.com/photo-1532187863486-abf9dbad1b69?ixlib=rb-4.0.3&auto=format&fit=crop&w=200&q=80" 
                             alt="Biologi" 
                             class="w-full h-full object-cover rounded-xl">
                        <div class="absolute -top-1 -right-1 w-8 h-8 bg-amber-100 rounded-full flex items-center justify-center">
                            <i data-lucide="dna" class="w-4 h-4 text-amber-600"></i>
                        </div>
                    </div>
                    <div class="flex-1">
                        <h3 class="font-bold text-slate-800">Biologi Molekuler</h3>
                        <p class="text-xs text-slate-500">Alat biologi & penelitian genetika</p>
                        <div class="flex items-center gap-2 mt-1">
                            <span class="text-xs font-semibold text-amber-600 bg-amber-50 px-2 py-1 rounded-full">2 Alat</span>
                            <span class="text-xs text-slate-400">•</span>
                            <span class="text-xs text-emerald-600 font-medium">Tersedia</span>
                        </div>
                    </div>
                    <i data-lucide="chevron-right" class="w-5 h-5 text-slate-400 group-hover/item:text-amber-600 transition"></i>
                </a>
            </div>
            
            <!-- Stats Footer -->
            <div class="mt-8 pt-6 border-t border-slate-100">
                <div class="flex justify-between items-center">
                    <div class="text-sm text-slate-600">
                        <span class="font-semibold text-slate-800">5 Total Alat</span>
                        <span class="mx-2">•</span>
                        <span>3 Laboratorium</span>
                    </div>
                    <button onclick="window.location.href='{{ route('explore') }}'" 
                            class="px-4 py-2 bg-emerald-600 text-white text-sm font-semibold rounded-xl hover:bg-emerald-700 transition flex items-center gap-2">
                        <i data-lucide="eye" class="w-4 h-4"></i>
                        Lihat Detail
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-8">
        <a href="{{ route('loan') }}" class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm hover:shadow-md transition group">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-blue-50 rounded-xl flex items-center justify-center">
                    <i data-lucide="clipboard-check" class="w-6 h-6 text-blue-600"></i>
                </div>
                <div>
                    <h4 class="font-bold text-slate-800">Pinjam Alat</h4>
                    <p class="text-sm text-slate-500">Ajukan peminjaman alat</p>
                </div>
            </div>
        </a>
        
        <a href="{{ route('explore') }}" class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm hover:shadow-md transition group">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-purple-50 rounded-xl flex items-center justify-center">
                    <i data-lucide="search" class="w-6 h-6 text-purple-600"></i>
                </div>
                <div>
                    <h4 class="font-bold text-slate-800">Cari Alat</h4>
                    <p class="text-sm text-slate-500">Temukan alat yang dibutuhkan</p>
                </div>
            </div>
        </a>
        
        
               
            </div>
        </a>
    </div>
</div>

<style>
    .category-container {
        position: relative;
        overflow: hidden;
    }
    
    .category-container::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, transparent, var(--container-color, #3b82f6), transparent);
        opacity: 0;
        transition: opacity 0.3s ease;
    }
    
    .category-container:hover::before {
        opacity: 1;
    }
    
    .category-container:nth-child(1) {
        --container-color: #3b82f6;
    }
    
    .category-container:nth-child(2) {
        --container-color: #10b981;
    }

    /* Image loading optimization */
    .category-container img, .tool-card img {
        object-fit: cover;
        background-color: #f3f4f6;
        transition: transform 0.5s ease;
    }

    /* Fallback images */
    .img-fallback {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: bold;
    }
</style>

<script>
    // Inisialisasi Lucide icons
    lucide.createIcons();

    // Image error handler dengan fallback
    document.addEventListener('DOMContentLoaded', function() {
        const images = document.querySelectorAll('img');
        
        // Mapping gambar fallback berdasarkan kategori
        const fallbackImages = {
            'Teknik & Elektro': 'https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
            'Mikroskop Digital': 'https://images.unsplash.com/photo-1582719508461-905c673771fd?ixlib=rb-4.0.3&auto=format&fit=crop&w=200&q=80',
            'Elektronika': 'https://images.unsplash.com/photo-1518709268805-4e9042af2176?ixlib=rb-4.0.3&auto=format&fit=crop&w=200&q=80',
            'Sains & Kimia': 'https://images.unsplash.com/photo-1532187863486-abf9dbad1b69?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
            'Kimia Dasar': 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?ixlib=rb-4.0.3&auto=format&fit=crop&w=200&q=80',
            'Biologi Molekuler': 'https://images.unsplash.com/photo-1532187863486-abf9dbad1b69?ixlib=rb-4.0.3&auto=format&fit=crop&w=200&q=80'
        };
        
        images.forEach(img => {
            img.onerror = function() {
                console.warn('Image failed to load:', this.src);
                const altText = this.alt;
                
                // Coba gunakan fallback berdasarkan alt text
                if (fallbackImages[altText]) {
                    this.src = fallbackImages[altText];
                } else {
                    // Jika tidak ada fallback, gunakan placeholder gradient
                    this.src = 'data:image/svg+xml;base64,' + btoa(`
                        <svg xmlns="http://www.w3.org/2000/svg" width="400" height="300" viewBox="0 0 400 300">
                            <defs>
                                <linearGradient id="grad" x1="0%" y1="0%" x2="100%" y2="100%">
                                    <stop offset="0%" style="stop-color:#667eea;stop-opacity:1" />
                                    <stop offset="100%" style="stop-color:#764ba2;stop-opacity:1" />
                                </linearGradient>
                            </defs>
                            <rect width="400" height="300" fill="url(#grad)"/>
                            <text x="50%" y="50%" font-family="Arial" font-size="20" fill="white" text-anchor="middle" dy=".3em">${altText || 'Gambar'}</text>
                        </svg>
                    `);
                }
            };
            
            // Preload image untuk performa lebih baik
            const imageUrl = img.src;
            if (imageUrl && !imageUrl.startsWith('data:')) {
                const preloadLink = document.createElement('link');
                preloadLink.rel = 'preload';
                preloadLink.as = 'image';
                preloadLink.href = imageUrl;
                document.head.appendChild(preloadLink);
            }
        });
    });
</script>
@endsection