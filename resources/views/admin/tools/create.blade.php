@extends('layouts.admin')

@section('title', 'Tambah Alat - Admin')

@section('content')
<div class="animate-fade space-y-8">
    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h2 class="text-3xl font-extrabold">Tambah Alat Baru</h2>
            <p class="text-slate-500">Tambahkan alat baru ke inventaris laboratorium</p>
        </div>
        <div>
            <a href="{{ route('admin.tools') }}" 
               class="px-4 py-2 border border-slate-200 rounded-lg hover:bg-slate-50 transition flex items-center gap-2">
                <i data-lucide="arrow-left" class="w-4 h-4"></i>
                Kembali
            </a>
        </div>
    </div>

    <!-- Form -->
    <div class="bg-white p-8 rounded-2xl border border-slate-100 shadow-sm">
        <form action="{{ route('admin.tools.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Nama Alat -->
                <div>
                    <label for="name" class="block text-sm font-medium text-slate-700 mb-2">Nama Alat *</label>
                    <input type="text" 
                           id="name" 
                           name="name" 
                           required
                           class="w-full px-4 py-3 border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                </div>
                
                <!-- Kode Alat -->
                <div>
                    <label for="code" class="block text-sm font-medium text-slate-700 mb-2">Kode Alat *</label>
                    <input type="text" 
                           id="code" 
                           name="code" 
                           required
                           placeholder="Contoh: LAB-001"
                           class="w-full px-4 py-3 border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                </div>
                
                <!-- Kategori -->
                <div>
                    <label for="category_id" class="block text-sm font-medium text-slate-700 mb-2">Kategori *</label>
                    <select id="category_id" 
                            name="category_id" 
                            required
                            class="w-full px-4 py-3 border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                        <option value="">Pilih Kategori</option>
                        @foreach($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
                
                <!-- Laboratorium -->
                <div>
                    <label for="laboratory_id" class="block text-sm font-medium text-slate-700 mb-2">Laboratorium *</label>
                    <select id="laboratory_id" 
                            name="laboratory_id" 
                            required
                            class="w-full px-4 py-3 border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                        <option value="">Pilih Laboratorium</option>
                        @foreach($laboratories as $lab)
                        <option value="{{ $lab->id }}">{{ $lab->name }}</option>
                        @endforeach
                    </select>
                </div>
                
                <!-- Stok -->
                <div>
                    <label for="stock" class="block text-sm font-medium text-slate-700 mb-2">Stok *</label>
                    <input type="number" 
                           id="stock" 
                           name="stock" 
                           min="1"
                           required
                           value="1"
                           class="w-full px-4 py-3 border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                </div>
                
                <!-- Max Loan Days -->
                <div>
                    <label for="max_loan_days" class="block text-sm font-medium text-slate-700 mb-2">Maks. Hari Pinjam *</label>
                    <input type="number" 
                           id="max_loan_days" 
                           name="max_loan_days" 
                           min="1"
                           max="30"
                           required
                           value="7"
                           class="w-full px-4 py-3 border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                </div>
                
                <!-- Status -->
                <div>
                    <label for="status" class="block text-sm font-medium text-slate-700 mb-2">Status *</label>
                    <select id="status" 
                            name="status" 
                            required
                            class="w-full px-4 py-3 border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                        <option value="available">Tersedia</option>
                        <option value="borrowed">Dipinjam</option>
                        <option value="maintenance">Perbaikan</option>
                        <option value="reserved">Dipesan</option>
                    </select>
                </div>
                
                <!-- Daily Rate -->
                <div>
                    <label for="daily_rate" class="block text-sm font-medium text-slate-700 mb-2">Tarif Harian (Rp)</label>
                    <input type="number" 
                           id="daily_rate" 
                           name="daily_rate" 
                           min="0"
                           step="1000"
                           placeholder="0"
                           class="w-full px-4 py-3 border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                </div>
            </div>
            
            <!-- Deskripsi -->
            <div>
                <label for="description" class="block text-sm font-medium text-slate-700 mb-2">Deskripsi *</label>
                <textarea id="description" 
                          name="description" 
                          rows="4"
                          required
                          class="w-full px-4 py-3 border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                          placeholder="Deskripsi alat..."></textarea>
            </div>
            
            <!-- Gambar -->
            <div>
                <label for="image" class="block text-sm font-medium text-slate-700 mb-2">Gambar Alat</label>
                <div class="border-2 border-dashed border-slate-200 rounded-xl p-6 text-center hover:border-slate-300 transition">
                    <div class="max-w-xs mx-auto">
                        <i data-lucide="upload" class="w-12 h-12 text-slate-400 mx-auto mb-4"></i>
                        <p class="text-slate-600 mb-2">Drag & drop atau klik untuk upload</p>
                        <p class="text-xs text-slate-500 mb-4">Format: JPG, PNG, GIF. Maks: 2MB</p>
                        <input type="file" 
                               id="image" 
                               name="image"
                               accept="image/*"
                               class="hidden"
                               onchange="previewImage(this)">
                        <label for="image" 
                               class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition inline-block cursor-pointer">
                            Pilih File
                        </label>
                    </div>
                    <div id="imagePreview" class="mt-4 hidden">
                        <img id="preview" class="w-32 h-32 object-cover rounded-lg mx-auto">
                    </div>
                </div>
            </div>
            
            <!-- Submit Button -->
            <div class="pt-6 border-t border-slate-100">
                <button type="submit" 
                        class="px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition font-medium flex items-center gap-2">
                    <i data-lucide="save" class="w-5 h-5"></i>
                    Simpan Alat
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    lucide.createIcons();
    
    function previewImage(input) {
        const preview = document.getElementById('preview');
        const previewContainer = document.getElementById('imagePreview');
        
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            
            reader.onload = function(e) {
                preview.src = e.target.result;
                previewContainer.classList.remove('hidden');
            }
            
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endsection