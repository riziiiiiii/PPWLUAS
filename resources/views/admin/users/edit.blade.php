@extends('layouts.admin')

@section('title', 'Edit Pengguna - Admin')

@section('content')
<div class="animate-fade space-y-8">
    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h2 class="text-3xl font-extrabold">Edit Pengguna</h2>
            <p class="text-slate-500">Edit data pengguna sistem</p>
        </div>
        <div>
            <a href="{{ route('admin.users') }}" 
               class="px-4 py-2 border border-slate-200 rounded-lg hover:bg-slate-50 transition flex items-center gap-2">
                <i data-lucide="arrow-left" class="w-4 h-4"></i>
                Kembali
            </a>
        </div>
    </div>

    <!-- User Info -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Form -->
        <div class="lg:col-span-2">
            <div class="bg-white p-8 rounded-2xl border border-slate-100 shadow-sm">
                <form action="{{ route('admin.users.update', $user->id) }}" method="POST" class="space-y-6">
                    @csrf
                    @method('PUT')
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Nama -->
                        <div>
                            <label for="name" class="block text-sm font-medium text-slate-700 mb-2">Nama Lengkap *</label>
                            <input type="text" 
                                   id="name" 
                                   name="name" 
                                   value="{{ old('name', $user->name) }}"
                                   required
                                   class="w-full px-4 py-3 border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                        </div>
                        
                        <!-- Email -->
                        <div>
                            <label for="email" class="block text-sm font-medium text-slate-700 mb-2">Email *</label>
                            <input type="email" 
                                   id="email" 
                                   name="email" 
                                   value="{{ old('email', $user->email) }}"
                                   required
                                   class="w-full px-4 py-3 border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                        </div>
                        
                        <!-- Role -->
                        <div>
                            <label for="role" class="block text-sm font-medium text-slate-700 mb-2">Role *</label>
                            <select id="role" 
                                    name="role" 
                                    required
                                    class="w-full px-4 py-3 border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                                <option value="user" {{ $user->role == 'user' ? 'selected' : '' }}>User</option>
                                <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Admin</option>
                                <option value="lab_staff" {{ $user->role == 'lab_staff' ? 'selected' : '' }}>Staff Lab</option>
                            </select>
                        </div>
                        
                        <!-- Status -->
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">Status Akun</label>
                            <div class="flex items-center gap-4">
                                <label class="flex items-center gap-2">
                                    <input type="radio" 
                                           name="is_active" 
                                           value="1"
                                           {{ $user->is_active ? 'checked' : '' }}
                                           class="text-blue-600 focus:ring-blue-500">
                                    <span class="text-sm text-slate-700">Aktif</span>
                                </label>
                                <label class="flex items-center gap-2">
                                    <input type="radio" 
                                           name="is_active" 
                                           value="0"
                                           {{ !$user->is_active ? 'checked' : '' }}
                                           class="text-blue-600 focus:ring-blue-500">
                                    <span class="text-sm text-slate-700">Nonaktif</span>
                                </label>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Submit Button -->
                    <div class="pt-6 border-t border-slate-100">
                        <button type="submit" 
                                class="px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition font-medium flex items-center gap-2">
                            <i data-lucide="save" class="w-5 h-5"></i>
                            Update Data
                        </button>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- User Stats -->
        <div class="space-y-6">
            <!-- User Card -->
            <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm">
                <div class="flex items-center gap-4 mb-6">
                    <div class="w-16 h-16 {{ $user->role == 'admin' ? 'bg-purple-100' : ($user->role == 'lab_staff' ? 'bg-blue-100' : 'bg-slate-100') }} rounded-xl flex items-center justify-center">
                        <i data-lucide="user" class="w-8 h-8 {{ $user->role == 'admin' ? 'text-purple-600' : ($user->role == 'lab_staff' ? 'text-blue-600' : 'text-slate-600') }}"></i>
                    </div>
                    <div>
                        <h4 class="font-bold text-slate-900">{{ $user->name }}</h4>
                        <p class="text-sm text-slate-500">{{ $user->email }}</p>
                    </div>
                </div>
                
                <div class="space-y-3">
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-slate-600">Role</span>
                        <span class="px-3 py-1 text-xs font-semibold rounded-full 
                            {{ $user->role == 'admin' ? 'bg-purple-100 text-purple-600' : 
                              ($user->role == 'lab_staff' ? 'bg-blue-100 text-blue-600' : 'bg-slate-100 text-slate-600') }}">
                            {{ ucfirst(str_replace('_', ' ', $user->role)) }}
                        </span>
                    </div>
                    
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-slate-600">Status</span>
                        <span class="px-3 py-1 text-xs font-semibold rounded-full 
                            {{ $user->is_active ? 'bg-emerald-100 text-emerald-600' : 'bg-rose-100 text-rose-600' }}">
                            {{ $user->is_active ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </div>
                    
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-slate-600">Bergabung</span>
                        <span class="text-sm text-slate-600">{{ $user->created_at->format('d/m/Y') }}</span>
                    </div>
                </div>
            </div>
            
            <!-- Quick Actions -->
            <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm">
                <h5 class="font-bold text-slate-900 mb-4">Aksi Cepat</h5>
                <div class="space-y-3">
                    <button class="w-full text-left px-4 py-3 bg-amber-50 text-amber-600 rounded-lg hover:bg-amber-100 transition flex items-center justify-between">
                        <span class="text-sm">Reset Password</span>
                        <i data-lucide="key" class="w-4 h-4"></i>
                    </button>
                    <button class="w-full text-left px-4 py-3 bg-blue-50 text-blue-600 rounded-lg hover:bg-blue-100 transition flex items-center justify-between">
                        <span class="text-sm">Riwayat Peminjaman</span>
                        <i data-lucide="clipboard-list" class="w-4 h-4"></i>
                    </button>
                    <button class="w-full text-left px-4 py-3 bg-rose-50 text-rose-600 rounded-lg hover:bg-rose-100 transition flex items-center justify-between">
                        <span class="text-sm">Hapus Akun</span>
                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    lucide.createIcons();
</script>
@endsection