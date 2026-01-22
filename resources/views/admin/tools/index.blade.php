@extends('layouts.admin')

@section('title', 'Kelola Alat - Admin')

@section('content')
<div class="animate-fade space-y-8">
    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h2 class="text-3xl font-extrabold">Kelola Alat</h2>
            <p class="text-slate-500">Kelola semua alat laboratorium</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.tools.create') }}" 
               class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition flex items-center gap-2">
                <i data-lucide="plus" class="w-4 h-4"></i>
                Tambah Alat
            </a>
        </div>
    </div>

    <!-- Stats -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-emerald-50 rounded-xl flex items-center justify-center">
                    <i data-lucide="package-check" class="w-6 h-6 text-emerald-600"></i>
                </div>
                <div>
                    <p class="text-sm text-slate-500">Tersedia</p>
                    <h3 class="text-2xl font-bold text-slate-900">{{ $tools->where('status', 'available')->where('is_active', true)->count() }}</h3>
                </div>
            </div>
        </div>
        
        <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-blue-50 rounded-xl flex items-center justify-center">
                    <i data-lucide="package-open" class="w-6 h-6 text-blue-600"></i>
                </div>
                <div>
                    <p class="text-sm text-slate-500">Dipinjam</p>
                    <h3 class="text-2xl font-bold text-slate-900">{{ $tools->where('status', 'borrowed')->count() }}</h3>
                </div>
            </div>
        </div>
        
        <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-amber-50 rounded-xl flex items-center justify-center">
                    <i data-lucide="package-x" class="w-6 h-6 text-amber-600"></i>
                </div>
                <div>
                    <p class="text-sm text-slate-500">Perbaikan</p>
                    <h3 class="text-2xl font-bold text-slate-900">{{ $tools->where('status', 'maintenance')->count() }}</h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div class="flex flex-wrap items-center gap-4">
                <div class="relative">
                    <i data-lucide="search" class="w-4 h-4 absolute left-3 top-1/2 transform -translate-y-1/2 text-slate-400"></i>
                    <input type="text" 
                           placeholder="Cari nama alat..." 
                           class="pl-10 pr-4 py-2 border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 w-full md:w-64">
                </div>
                
                <select class="border border-slate-200 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $category)
                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </select>
                
                <select class="border border-slate-200 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">Semua Laboratorium</option>
                    @foreach($laboratories as $lab)
                    <option value="{{ $lab->id }}">{{ $lab->name }}</option>
                    @endforeach
                </select>
                
                <select class="border border-slate-200 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">Semua Status</option>
                    <option value="available">Tersedia</option>
                    <option value="borrowed">Dipinjam</option>
                    <option value="maintenance">Perbaikan</option>
                    <option value="reserved">Dipesan</option>
                </select>
            </div>
            
            <button class="px-4 py-2 bg-slate-600 text-white rounded-lg hover:bg-slate-700 transition flex items-center gap-2">
                <i data-lucide="filter" class="w-4 h-4"></i>
                Filter
            </button>
        </div>
    </div>

    <!-- Tools Table -->
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full min-w-full divide-y divide-slate-200">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Nama Alat</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Kode</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Kategori</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Laboratorium</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Stok</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-slate-100">
                    @foreach($tools as $tool)
                    <tr class="hover:bg-slate-50 transition">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                @if($tool->image)
                                <img src="{{ asset('storage/' . $tool->image) }}" 
                                     alt="{{ $tool->name }}"
                                     class="w-12 h-12 rounded-lg object-cover">
                                @else
                                <div class="w-12 h-12 bg-slate-100 rounded-lg flex items-center justify-center">
                                    <i data-lucide="package" class="w-6 h-6 text-slate-400"></i>
                                </div>
                                @endif
                                <div>
                                    <span class="font-medium text-slate-900">{{ $tool->name }}</span>
                                    <p class="text-xs text-slate-500 truncate max-w-xs">{{ Str::limit($tool->description, 50) }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="font-mono text-sm bg-slate-100 text-slate-600 px-2 py-1 rounded">{{ $tool->code }}</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 py-1 text-xs bg-blue-50 text-blue-600 rounded">{{ $tool->category->name ?? '-' }}</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="text-slate-600">{{ $tool->laboratory->name ?? '-' }}</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center gap-2">
                                <span class="font-medium {{ $tool->stock <= 2 ? 'text-rose-600' : 'text-slate-600' }}">
                                    {{ $tool->stock }}
                                </span>
                                <span class="text-xs text-slate-400">unit</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @php
                                $statusColors = [
                                    'available' => 'bg-emerald-100 text-emerald-600',
                                    'borrowed' => 'bg-blue-100 text-blue-600',
                                    'maintenance' => 'bg-amber-100 text-amber-600',
                                    'reserved' => 'bg-purple-100 text-purple-600'
                                ];
                            @endphp
                            <span class="px-3 py-1 text-xs font-semibold rounded-full {{ $statusColors[$tool->status] ?? 'bg-slate-100 text-slate-600' }}">
                                {{ ucfirst($tool->status) }}
                            </span>
                            @if(!$tool->is_active)
                            <span class="ml-2 px-2 py-1 text-xs bg-rose-100 text-rose-600 rounded">Nonaktif</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center gap-2">
                                <a href="{{ route('admin.tools.edit', $tool->id) }}" 
                                   class="p-2 bg-blue-50 text-blue-600 rounded-lg hover:bg-blue-100 transition">
                                    <i data-lucide="edit-2" class="w-4 h-4"></i>
                                </a>
                                <button class="p-2 bg-slate-50 text-slate-600 rounded-lg hover:bg-slate-100 transition">
                                    <i data-lucide="eye" class="w-4 h-4"></i>
                                </button>
                                <button class="p-2 bg-rose-50 text-rose-600 rounded-lg hover:bg-rose-100 transition">
                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        @if($tools->hasPages())
        <div class="px-6 py-4 border-t border-slate-100">
            {{ $tools->links() }}
        </div>
        @endif
    </div>
</div>

<script>
    lucide.createIcons();
</script>
@endsection