@extends('layouts.admin')

@section('title', 'LabConnect - Admin Dashboard')

@section('content')
<div class="animate-fade space-y-8">
    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h2 class="text-3xl font-extrabold">Admin Dashboard</h2>
            <p class="text-slate-500">Kelola sistem LabConnect secara keseluruhan</p>
        </div>
        <div class="flex items-center gap-3">
            <span class="text-sm text-slate-500">Terakhir diperbarui:</span>
            <span class="font-medium">{{ now()->format('d M Y, H:i') }}</span>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Total Users -->
        <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm hover:shadow-md transition">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-blue-50 rounded-xl flex items-center justify-center">
                    <i data-lucide="users" class="w-6 h-6 text-blue-600"></i>
                </div>
                <a href="{{ route('admin.users') }}" class="text-sm font-semibold text-blue-600 bg-blue-50 px-3 py-1 rounded-full hover:bg-blue-100">
                    Kelola →
                </a>
            </div>
            <h3 class="text-2xl font-bold text-slate-900 mb-1">{{ $stats['totalUsers'] }}</h3>
            <p class="text-slate-500">Total Pengguna</p>
        </div>

        <!-- Total Tools -->
        <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm hover:shadow-md transition">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-emerald-50 rounded-xl flex items-center justify-center">
                    <i data-lucide="package" class="w-6 h-6 text-emerald-600"></i>
                </div>
                <a href="{{ route('admin.tools') }}" class="text-sm font-semibold text-emerald-600 bg-emerald-50 px-3 py-1 rounded-full hover:bg-emerald-100">
                    Kelola →
                </a>
            </div>
            <h3 class="text-2xl font-bold text-slate-900 mb-1">{{ $stats['totalTools'] }}</h3>
            <p class="text-slate-500">Total Alat</p>
            <p class="text-xs text-slate-400 mt-1">{{ $stats['availableTools'] }} tersedia • {{ $stats['borrowedTools'] }} dipinjam</p>
        </div>

        <!-- Pending Loans -->
        <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm hover:shadow-md transition">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-amber-50 rounded-xl flex items-center justify-center">
                    <i data-lucide="clock" class="w-6 h-6 text-amber-600"></i>
                </div>
                <a href="{{ route('admin.loans') }}" class="text-sm font-semibold text-amber-600 bg-amber-50 px-3 py-1 rounded-full hover:bg-amber-100">
                    Review →
                </a>
            </div>
            <h3 class="text-2xl font-bold text-slate-900 mb-1">{{ $stats['pendingLoans'] }}</h3>
            <p class="text-slate-500">Menunggu Persetujuan</p>
            <p class="text-xs text-slate-400 mt-1">{{ $stats['activeLoans'] }} peminjaman aktif</p>
        </div>

        <!-- Today Loans -->
        <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm hover:shadow-md transition">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-purple-50 rounded-xl flex items-center justify-center">
                    <i data-lucide="calendar" class="w-6 h-6 text-purple-600"></i>
                </div>
                <span class="text-sm font-semibold text-purple-600 bg-purple-50 px-3 py-1 rounded-full">Hari ini</span>
            </div>
            <h3 class="text-2xl font-bold text-slate-900 mb-1">{{ $stats['todayLoans'] }}</h3>
            <p class="text-slate-500">Peminjaman Hari Ini</p>
            <p class="text-xs text-slate-400 mt-1">{{ $stats['totalLoans'] }} total peminjaman</p>
        </div>
    </div>

    <!-- Main Content -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Recent Loans -->
        <div class="lg:col-span-2">
            <div class="bg-white p-8 rounded-2xl border border-slate-100 shadow-sm">
                <div class="flex items-center justify-between mb-6">
                    <h4 class="text-xl font-bold text-slate-900">Peminjaman Terbaru</h4>
                    <a href="{{ route('admin.loans') }}" class="text-blue-600 text-sm font-medium hover:text-blue-700 flex items-center gap-1">
                        Lihat semua <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    </a>
                </div>
                
                @if($recentLoans->count() > 0)
                <div class="overflow-x-auto rounded-xl border border-slate-100">
                    <table class="w-full min-w-full divide-y divide-slate-200">
                        <thead class="bg-slate-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Kode</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Pengguna</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Alat</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Tanggal</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-slate-100">
                            @foreach($recentLoans as $loan)
                            <tr class="hover:bg-slate-50 transition">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="font-mono text-sm font-semibold text-blue-600">{{ $loan->loan_code }}</span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 bg-slate-100 rounded-full flex items-center justify-center">
                                            <i data-lucide="user" class="w-4 h-4 text-slate-600"></i>
                                        </div>
                                        <div>
                                            <span class="text-sm font-medium text-slate-900">{{ $loan->user->name }}</span>
                                            <p class="text-xs text-slate-500">{{ $loan->user->email }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center gap-2">
                                        <div class="w-8 h-8 bg-blue-50 rounded-lg flex items-center justify-center">
                                            <i data-lucide="package" class="w-4 h-4 text-blue-600"></i>
                                        </div>
                                        <span class="text-sm">{{ Str::limit($loan->tool->name, 20) }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @php
                                        $statusColors = [
                                            'pending' => 'bg-amber-100 text-amber-700',
                                            'approved' => 'bg-blue-100 text-blue-700',
                                            'active' => 'bg-emerald-100 text-emerald-700',
                                            'completed' => 'bg-slate-100 text-slate-700',
                                            'rejected' => 'bg-rose-100 text-rose-700'
                                        ];
                                    @endphp
                                    <span class="px-3 py-1 text-xs font-semibold rounded-full {{ $statusColors[$loan->status] ?? 'bg-slate-100 text-slate-700' }}">
                                        {{ ucfirst($loan->status) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="text-sm text-slate-500">{{ $loan->created_at->format('d/m/Y') }}</span>
                                    <p class="text-xs text-slate-400">{{ $loan->created_at->format('H:i') }}</p>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="text-center py-12">
                    <div class="w-16 h-16 bg-slate-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i data-lucide="clipboard-list" class="w-8 h-8 text-slate-400"></i>
                    </div>
                    <h5 class="text-lg font-medium text-slate-700 mb-2">Belum ada peminjaman</h5>
                    <p class="text-slate-500">Belum ada data peminjaman yang tercatat</p>
                </div>
                @endif
            </div>
        </div>

        <!-- Recent Users & Quick Actions -->
        <div class="space-y-8">
            <!-- Recent Users -->
            <div class="bg-white p-8 rounded-2xl border border-slate-100 shadow-sm">
                <div class="flex items-center justify-between mb-6">
                    <h4 class="text-xl font-bold text-slate-900">Pengguna Terbaru</h4>
                    <a href="{{ route('admin.users') }}" class="text-blue-600 text-sm font-medium hover:text-blue-700 flex items-center gap-1">
                        Lihat semua <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    </a>
                </div>
                
                @if($recentUsers->count() > 0)
                <div class="space-y-4">
                    @foreach($recentUsers as $user)
                    <div class="flex items-center gap-3 p-3 bg-slate-50 rounded-xl hover:bg-slate-100 transition">
                        <div class="w-10 h-10 {{ $user->role == 'admin' ? 'bg-purple-100' : ($user->role == 'lab_staff' ? 'bg-blue-100' : 'bg-slate-100') }} rounded-xl flex items-center justify-center">
                            <i data-lucide="user" class="w-5 h-5 {{ $user->role == 'admin' ? 'text-purple-600' : ($user->role == 'lab_staff' ? 'text-blue-600' : 'text-slate-600') }}"></i>
                        </div>
                        <div class="flex-1">
                            <h5 class="font-medium text-slate-800">{{ $user->name }}</h5>
                            <p class="text-xs text-slate-500 truncate">{{ $user->email }}</p>
                            <div class="flex items-center gap-2 mt-1">
                                <span class="text-xs px-2 py-0.5 {{ $user->role == 'admin' ? 'bg-purple-100 text-purple-600' : ($user->role == 'lab_staff' ? 'bg-blue-100 text-blue-600' : 'bg-slate-100 text-slate-600') }} rounded">
                                    {{ ucfirst(str_replace('_', ' ', $user->role)) }}
                                </span>
                                <span class="text-xs px-2 py-0.5 {{ $user->is_active ? 'bg-emerald-100 text-emerald-600' : 'bg-rose-100 text-rose-600' }} rounded">
                                    {{ $user->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                @else
                <div class="text-center py-8">
                    <div class="w-12 h-12 bg-slate-100 rounded-full flex items-center justify-center mx-auto mb-3">
                        <i data-lucide="users" class="w-6 h-6 text-slate-400"></i>
                    </div>
                    <p class="text-slate-500">Belum ada pengguna</p>
                </div>
                @endif
            </div>

            <!-- Quick Actions -->
            <div class="bg-white p-8 rounded-2xl border border-slate-100 shadow-sm">
                <h4 class="text-xl font-bold text-slate-900 mb-6">Aksi Cepat</h4>
                <div class="space-y-4">
                    <a href="{{ route('admin.tools.create') }}" 
                       class="flex items-center gap-3 p-3 bg-blue-50 rounded-xl hover:bg-blue-100 transition group">
                        <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center group-hover:bg-blue-200">
                            <i data-lucide="plus" class="w-5 h-5 text-blue-600"></i>
                        </div>
                        <div>
                            <span class="font-medium text-slate-700 block">Tambah Alat Baru</span>
                            <span class="text-sm text-slate-500">Tambahkan alat ke inventaris</span>
                        </div>
                    </a>
                    
                    <a href="{{ route('admin.loans') }}" 
                       class="flex items-center gap-3 p-3 bg-emerald-50 rounded-xl hover:bg-emerald-100 transition group">
                        <div class="w-10 h-10 bg-emerald-100 rounded-lg flex items-center justify-center group-hover:bg-emerald-200">
                            <i data-lucide="check-circle" class="w-5 h-5 text-emerald-600"></i>
                        </div>
                        <div>
                            <span class="font-medium text-slate-700 block">Review Peminjaman</span>
                            <span class="text-sm text-slate-500">Setujui/tolak permintaan</span>
                        </div>
                    </a>
                    
                    <a href="{{ route('admin.users') }}" 
                       class="flex items-center gap-3 p-3 bg-purple-50 rounded-xl hover:bg-purple-100 transition group">
                        <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center group-hover:bg-purple-200">
                            <i data-lucide="user-cog" class="w-5 h-5 text-purple-600"></i>
                        </div>
                        <div>
                            <span class="font-medium text-slate-700 block">Kelola Pengguna</span>
                            <span class="text-sm text-slate-500">Edit peran dan status</span>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    lucide.createIcons();
</script>
@endsection