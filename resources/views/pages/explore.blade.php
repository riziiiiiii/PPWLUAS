@extends('layouts.app')

@section('title', 'LabConnect - Eksplorasi Alat')

@section('content')
<div class="animate-fade space-y-8">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h2 class="text-3xl font-extrabold">Jelajahi Alat</h2>
            <p class="text-slate-500">Menampilkan {{ $totalResults }} hasil untuk semua kategori.</p>
        </div>
        <div class="flex items-center gap-3">
            <form method="GET" action="{{ route('explore') }}" class="flex items-center gap-2">
                <select name="sort" onchange="this.form.submit()" 
                       class="bg-white border border-slate-200 px-4 py-2.5 rounded-xl text-sm font-semibold text-slate-600 outline-none hover:bg-slate-50 transition">
                    <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>Terbaru</option>
                    <option value="popular" {{ request('sort') == 'popular' ? 'selected' : '' }}>Paling Sering Dipinjam</option>
                    <option value="name_asc" {{ request('sort') == 'name_asc' ? 'selected' : '' }}>Nama A-Z</option>
                    <option value="name_desc" {{ request('sort') == 'name_desc' ? 'selected' : '' }}>Nama Z-A</option>
                </select>
            </form>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm">
        <form method="GET" action="{{ route('explore') }}" class="space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <!-- Search -->
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Cari Alat</label>
                    <input type="text" name="search" value="{{ request('search') }}" 
                           placeholder="Nama atau deskripsi alat..."
                           class="w-full px-4 py-2.5 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                </div>
                
                <!-- Category -->
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Kategori</label>
                    <select name="category" onchange="this.form.submit()"
                           class="w-full px-4 py-2.5 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Semua Kategori</option>
                        @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }} ({{ $category->tools_count ?? 0 }})
                        </option>
                        @endforeach
                    </select>
                </div>
                
                <!-- Laboratory -->
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Laboratorium</label>
                    <select name="laboratory" onchange="this.form.submit()"
                           class="w-full px-4 py-2.5 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Semua Lab</option>
                        @foreach($laboratories as $lab)
                        <option value="{{ $lab->id }}" {{ request('laboratory') == $lab->id ? 'selected' : '' }}>
                            {{ $lab->name }}
                        </option>
                        @endforeach
                    </select>
                </div>
                
                <!-- Status -->
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Status</label>
                    <select name="status" onchange="this.form.submit()"
                           class="w-full px-4 py-2.5 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Semua Status</option>
                        <option value="available" {{ request('status') == 'available' ? 'selected' : '' }}>
                            Tersedia ({{ $availableCount }})
                        </option>
                        <option value="borrowed" {{ request('status') == 'borrowed' ? 'selected' : '' }}>
                            Dipinjam ({{ $borrowedCount }})
                        </option>
                        <option value="maintenance" {{ request('status') == 'maintenance' ? 'selected' : '' }}>
                            Perbaikan
                        </option>
                    </select>
                </div>
            </div>
            
            <div class="flex justify-end">
                <a href="{{ route('explore') }}" 
                   class="px-4 py-2.5 bg-slate-100 text-slate-700 rounded-xl hover:bg-slate-200 transition">
                    Reset Filter
                </a>
            </div>
        </form>
    </div>

    <!-- Tools Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
        @forelse($tools as $tool)
        <div class="tool-card group bg-white rounded-2xl border border-slate-100 overflow-hidden hover:shadow-xl transition-all duration-300">
            <div class="h-48 relative overflow-hidden bg-slate-100">
                <!-- Dynamic image based on category -->
                @php
                    // Map category to specific image URLs - SEMUA GAMBAR DIUPDATE
                    $categoryImages = [
                        'Elektronika' => [
                            'https://images.unsplash.com/photo-1612209246511-5b81949e5fdd?w=800&auto=format&fit=crop', // Container 1 - Oscilloscope
                            'https://images.unsplash.com/photo-1562408590-e32931084e23?w=800&auto=format&fit=crop', // Container 2 - Function Generator
                            'https://images.unsplash.com/photo-1522861883451-3b6d3f6d9c7c?w=800&auto=format&fit=crop', // Container 3 - Multimeter
                        ],
                        'Biologi' => [
                            'https://images.unsplash.com/photo-1532187863486-abf9dbad1b69?w=800&auto=format&fit=crop', // Container 4 - Mikroskop
                            'https://images.unsplash.com/photo-1582719508461-905c673771fd?w=800&auto=format&fit=crop', // Container 5 - PCR Thermal Cycler
                            'https://images.unsplash.com/photo-1559757148-5c350d0d3c56?w=800&auto=format&fit=crop', // Container 6 - Centrifuge
                        ],
                        'Kimia' => [
                            'https://images.unsplash.com/photo-1581094794329-c8112a89af12?w=800&auto=format&fit=crop', // Container 7 - Spectrophotometer UV-Vis
                            'https://images.unsplash.com/photo-1603123857308-aa2c7c4fd19d?w=800&auto=format&fit=crop', // Container 8 - pH Meter
                            'https://images.unsplash.com/photo-1510274330087-194c3e2d97dd?w=800&auto=format&fit=crop', // Container 9 - Chemistry lab
                        ],
                        'Fisika' => [
                            'https://images.unsplash.com/photo-1519150268069-c094cfc0b3c5?w=800&auto=format&fit=crop', // Container 10 - Spectrometer Laser
                            'https://images.unsplash.com/photo-1517077304055-6e89abbf09b0?w=800&auto=format&fit=crop', // Container 11 - Oscilloscope Analog
                            'https://images.unsplash.com/photo-1518998053901-5348d3961a04?w=800&auto=format&fit=crop', // Physics equipment
                        ],
                        'Mekanika' => [
                            'https://images.unsplash.com/photo-1581094794329-c8112a89af12?w=800&auto=format&fit=crop', // Container 12 - Torque Wrench
                            'https://images.unsplash.com/photo-1577702312595-30ca2177c89f?w=800&auto=format&fit=crop', // Container 13 - Vernier Caliper
                            'https://images.unsplash.com/photo-1576086961373-1f0c0a86bf47?w=800&auto=format&fit=crop', // Mechanical tools
                        ],
                        'Komputer' => [
                            'https://images.unsplash.com/photo-1516116216624-53e697fedbea?w=800&auto=format&fit=crop', // Container 14 - Arduino Kit
                            'https://images.unsplash.com/photo-1555066931-4365d14bab8c?w=800&auto=format&fit=crop', // Container 15 - Raspberry Pi
                            'https://images.unsplash.com/photo-1518709268805-4e9042af2176?w=800&auto=format&fit=crop', // Computer equipment
                        ]
                    ];
                    
                    // Get category name
                    $categoryName = $tool->category->name;
                    
                    // Get image index based on tool position in its category
                    // For 15 tools, we need to map them properly:
                    // Tool IDs: 1-3 (Elektronika), 4-6 (Biologi), 7-9 (Kimia), 10-11 (Fisika), 12-13 (Mekanika), 14-15 (Komputer)
                    
                    $imageIndex = 0; // Default
                    
                    // Map specific tools to specific images
                    $toolImageMap = [
                        // Elektronika
                        1 => 0, // Oscilloscope RIGOL - image 0
                        2 => 1, // Function Generator - image 1
                        3 => 2, // Multimeter Digital - image 2
                        
                        // Biologi
                        4 => 0, // Mikroskop Digital - image 0
                        5 => 1, // PCR Thermal Cycler - image 1
                        6 => 2, // Centrifuge - image 2
                        
                        // Kimia
                        7 => 0, // Spectrophotometer - image 0
                        8 => 1, // pH Meter - image 1
                        9 => 2, // Chemistry tools - image 2
                        
                        // Fisika
                        10 => 0, // Spectrometer Laser - image 0
                        11 => 1, // Oscilloscope Analog - image 1
                        
                        // Mekanika
                        12 => 0, // Torque Wrench - image 0
                        13 => 1, // Vernier Caliper - image 1
                        
                        // Komputer
                        14 => 0, // Arduino Kit - image 0
                        15 => 1, // Raspberry Pi - image 1
                    ];
                    
                    // Use mapped index if exists, otherwise calculate based on ID
                    $imageIndex = $toolImageMap[$tool->id] ?? ($tool->id % 3);
                    
                    // Get appropriate image URL
                    $imageUrl = $categoryImages[$categoryName][$imageIndex] ?? 
                               'https://images.unsplash.com/photo-1581094794329-c8112a89af12?w=800&auto=format&fit=crop';
                @endphp
                
                <img src="{{ $imageUrl }}" 
                     alt="{{ $tool->name }}" 
                     class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500"
                     loading="lazy"
                     onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1581094794329-c8112a89af12?w=800&auto=format&fit=crop';">
                
                <span class="absolute top-4 left-4 {{ $tool->status == 'available' ? 'bg-emerald-100 text-emerald-700' : ($tool->status == 'borrowed' ? 'bg-blue-100 text-blue-700' : 'bg-amber-100 text-amber-700') }} px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider">
                    {{ $tool->status == 'available' ? 'Tersedia' : ($tool->status == 'borrowed' ? 'Dipinjam' : 'Perbaikan') }}
                </span>
                
                <button class="absolute top-4 right-4 w-8 h-8 bg-white/90 backdrop-blur rounded-full flex items-center justify-center text-slate-400 hover:text-rose-500 transition">
                    <i data-lucide="heart" class="w-4 h-4"></i>
                </button>
                
                <!-- Tool icon overlay -->
                <div class="absolute bottom-4 right-4 w-10 h-10 {{ $tool->status == 'available' ? 'bg-emerald-500' : ($tool->status == 'borrowed' ? 'bg-blue-500' : 'bg-amber-500') }} rounded-full flex items-center justify-center text-white shadow-lg">
                    @if($categoryName == 'Elektronika')
                        <i data-lucide="cpu" class="w-5 h-5"></i>
                    @elseif($categoryName == 'Biologi')
                        <i data-lucide="microscope" class="w-5 h-5"></i>
                    @elseif($categoryName == 'Kimia')
                        <i data-lucide="flask-conical" class="w-5 h-5"></i>
                    @elseif($categoryName == 'Fisika')
                        <i data-lucide="atom" class="w-5 h-5"></i>
                    @elseif($categoryName == 'Mekanika')
                        <i data-lucide="wrench" class="w-5 h-5"></i>
                    @elseif($categoryName == 'Komputer')
                        <i data-lucide="monitor" class="w-5 h-5"></i>
                    @else
                        <i data-lucide="package" class="w-5 h-5"></i>
                    @endif
                </div>
            </div>
            
            <div class="p-6">
                <div class="flex items-center justify-between mb-2">
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">
                        {{ $categoryName }}
                    </p>
                    <span class="text-xs font-semibold px-2 py-1 rounded {{ $tool->status == 'available' ? 'bg-emerald-50 text-emerald-600' : ($tool->status == 'borrowed' ? 'bg-blue-50 text-blue-600' : 'bg-amber-50 text-amber-600') }}">
                        Stok: {{ $tool->stock }}
                    </span>
                </div>
                
                <h4 class="font-bold text-lg text-slate-800 line-clamp-1 mb-2">{{ $tool->name }}</h4>
                
                <p class="text-sm text-slate-500 mb-3 line-clamp-2">{{ Str::limit($tool->description, 80) }}</p>
                
                <div class="flex items-center gap-2 mb-4">
                    <i data-lucide="map-pin" class="w-3 h-3 text-slate-400"></i>
                    <span class="text-xs text-slate-500">{{ $tool->laboratory->name }}</span>
                    <span class="text-xs bg-slate-100 text-slate-600 px-2 py-0.5 rounded">{{ $tool->code }}</span>
                </div>
                
                <div class="flex items-center justify-between">
                    <div class="text-sm">
                        <span class="text-slate-400">Maks:</span>
                        <span class="text-slate-700 font-bold ml-1">{{ $tool->max_loan_days }} Hari</span>
                    </div>
                    
                    <div class="text-sm">
                        <span class="text-slate-400">Rp</span>
                        <span class="text-slate-700 font-bold ml-1">{{ number_format($tool->daily_rate, 0, ',', '.') }}/hari</span>
                    </div>
                </div>
                
                <div class="mt-4 pt-4 border-t border-slate-100">
                    @if($tool->status == 'available')
                    <a href="{{ route('loan') }}" 
                       class="block w-full bg-blue-600 text-white text-center py-3 rounded-xl text-sm font-bold hover:bg-blue-700 transition shadow-lg shadow-blue-200">
                        Pinjam Alat
                    </a>
                    @else
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-slate-500">
                            {{ $tool->status == 'borrowed' ? '⏳ Sedang Dipinjam' : '🔧 Dalam Perbaikan' }}
                        </span>
                        <button class="text-blue-600 text-sm font-medium hover:text-blue-700">
                            Notifikasi Saat Tersedia
                        </button>
                    </div>
                    @endif
                </div>
            </div>
        </div>
        @empty
        <div class="col-span-full text-center py-12">
            <div class="w-16 h-16 bg-slate-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <i data-lucide="package-search" class="w-8 h-8 text-slate-400"></i>
            </div>
            <h5 class="text-lg font-medium text-slate-700 mb-2">Alat tidak ditemukan</h5>
            <p class="text-slate-500">Coba gunakan kata kunci lain atau filter yang berbeda</p>
            <a href="{{ route('explore') }}" class="inline-block mt-4 px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                Reset Pencarian
            </a>
        </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if($tools->hasPages())
    <div class="flex justify-center mt-8">
        {{ $tools->links() }}
    </div>
    @endif
</div>

<!-- Modal for Quick View -->
<div id="quickViewModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
    <div class="bg-white rounded-2xl w-full max-w-2xl mx-4 max-h-[90vh] overflow-hidden">
        <!-- Content will be loaded here via JavaScript -->
    </div>
</div>

<style>
    .tool-card {
        transition: all 0.3s ease;
    }
    
    .tool-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
    }
    
    .line-clamp-1 {
        overflow: hidden;
        display: -webkit-box;
        -webkit-line-clamp: 1;
        -webkit-box-orient: vertical;
    }
    
    .line-clamp-2 {
        overflow: hidden;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
    }
    
    .line-clamp-3 {
        overflow: hidden;
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
    }
    
    /* Fallback image styling */
    .bg-gradient-to-br {
        background: linear-gradient(135deg, var(--tw-gradient-from), var(--tw-gradient-to));
    }
</style>

<script>
    // Inisialisasi Lucide icons
    lucide.createIcons();
    
    // Quick view functionality
    document.addEventListener('DOMContentLoaded', function() {
        // Add click event to tool cards for quick view
        document.querySelectorAll('.tool-card').forEach(card => {
            card.addEventListener('click', function(e) {
                // Don't trigger if clicking on the favorite button or borrow button
                if (e.target.closest('button') || e.target.closest('a')) {
                    return;
                }
                
                const toolName = this.querySelector('h4').textContent;
                const toolCode = this.querySelector('.bg-slate-100').textContent;
                const category = this.querySelector('.text-xs').textContent;
                const description = this.querySelector('.text-slate-500').textContent;
                const lab = this.querySelector('.text-xs.text-slate-500').textContent;
                const status = this.querySelector('.absolute.top-4.left-4').textContent;
                const stock = this.querySelector('.text-xs.font-semibold').textContent.replace('Stok: ', '');
                const maxDays = this.querySelector('.text-slate-700.font-bold').textContent.replace(' Hari', '');
                const dailyRate = this.querySelectorAll('.text-slate-700.font-bold')[1]?.textContent.replace('/hari', '') || '0';
                
                // Get image URL
                const imgElement = this.querySelector('img');
                const imageUrl = imgElement ? imgElement.src : '';
                
                // Determine status color
                let statusColor = 'bg-emerald-100 text-emerald-700';
                let statusBg = 'bg-emerald-500';
                if (status.includes('Dipinjam')) {
                    statusColor = 'bg-blue-100 text-blue-700';
                    statusBg = 'bg-blue-500';
                } else if (status.includes('Perbaikan')) {
                    statusColor = 'bg-amber-100 text-amber-700';
                    statusBg = 'bg-amber-500';
                }
                
                // Create modal content
                const modalContent = `
                    <div class="flex flex-col md:flex-row">
                        <!-- Image Section -->
                        <div class="md:w-1/2 h-64 md:h-auto bg-slate-100 relative">
                            <img src="${imageUrl}" 
                                 alt="${toolName}" 
                                 class="w-full h-full object-cover"
                                 onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1581094794329-c8112a89af12?w=800&auto=format&fit=crop';">
                            <span class="absolute top-4 left-4 ${statusColor} px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider">
                                ${status}
                            </span>
                        </div>
                        
                        <!-- Details Section -->
                        <div class="md:w-1/2 p-6">
                            <div class="flex justify-between items-start mb-2">
                                <div>
                                    <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">${category}</p>
                                    <h3 class="text-xl font-bold text-slate-800 mt-1">${toolName}</h3>
                                </div>
                                <button onclick="closeQuickView()" class="p-2 hover:bg-slate-100 rounded-lg">
                                    <i data-lucide="x" class="w-5 h-5 text-slate-400"></i>
                                </button>
                            </div>
                            
                            <p class="text-slate-600 mb-4 line-clamp-3">${description}</p>
                            
                            <div class="grid grid-cols-2 gap-3 mb-6">
                                <div class="bg-slate-50 p-3 rounded-lg">
                                    <p class="text-xs text-slate-500">Kode Alat</p>
                                    <p class="font-semibold text-slate-800">${toolCode}</p>
                                </div>
                                <div class="bg-slate-50 p-3 rounded-lg">
                                    <p class="text-xs text-slate-500">Laboratorium</p>
                                    <p class="font-semibold text-slate-800">${lab}</p>
                                </div>
                                <div class="bg-slate-50 p-3 rounded-lg">
                                    <p class="text-xs text-slate-500">Stok Tersedia</p>
                                    <p class="font-semibold text-slate-800">${stock} unit</p>
                                </div>
                                <div class="bg-slate-50 p-3 rounded-lg">
                                    <p class="text-xs text-slate-500">Maks. Pinjam</p>
                                    <p class="font-semibold text-slate-800">${maxDays} hari</p>
                                </div>
                            </div>
                            
                            <div class="bg-blue-50 p-4 rounded-lg mb-6">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="text-sm text-slate-600">Tarif Sewa</p>
                                        <p class="text-lg font-bold text-blue-600">Rp ${dailyRate.replace(/\B(?=(\d{3})+(?!\d))/g, '.')}/hari</p>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-sm text-slate-600">Total untuk 3 hari</p>
                                        <p class="text-lg font-bold text-slate-800">
                                            Rp ${(parseInt(dailyRate.replace(/\./g, '')) * 3).toLocaleString('id-ID')}
                                        </p>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="flex gap-3">
                                ${status.includes('Tersedia') ? `
                                <a href="{{ route('loan') }}" 
                                   class="flex-1 bg-blue-600 text-white text-center py-3 rounded-xl font-bold hover:bg-blue-700 transition">
                                    Pinjam Sekarang
                                </a>
                                ` : `
                                <button class="flex-1 bg-slate-100 text-slate-400 py-3 rounded-xl font-bold cursor-not-allowed">
                                    ${status.includes('Dipinjam') ? 'Sedang Dipinjam' : 'Dalam Perbaikan'}
                                </button>
                                `}
                                
                                <button class="px-4 py-3 border border-slate-200 rounded-xl hover:bg-slate-50 transition">
                                    <i data-lucide="share-2" class="w-5 h-5 text-slate-600"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                `;
                
                // Display modal
                document.getElementById('quickViewModal').innerHTML = modalContent;
                document.getElementById('quickViewModal').classList.remove('hidden');
                
                // Re-initialize icons
                lucide.createIcons();
            });
        });
    });
    
    function closeQuickView() {
        document.getElementById('quickViewModal').classList.add('hidden');
    }
    
    // Close modal on outside click
    document.getElementById('quickViewModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeQuickView();
        }
    });
    
    // Keyboard shortcut to close modal
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeQuickView();
        }
    });
</script>
@endsection