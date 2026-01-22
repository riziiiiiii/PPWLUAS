@extends('layouts.app')

@section('title', 'LabConnect - Peminjaman Saya')

@section('content')
<div class="animate-fade space-y-8">
    <!-- Flash Messages -->
    @if(session('success'))
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-xl mb-4">
        <div class="flex items-center gap-2">
            <i data-lucide="check-circle" class="w-5 h-5"></i>
            <span>{{ session('success') }}</span>
        </div>
    </div>
    @endif

    @if(session('error'))
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-xl mb-4">
        <div class="flex items-center gap-2">
            <i data-lucide="alert-circle" class="w-5 h-5"></i>
            <span>{{ session('error') }}</span>
        </div>
    </div>
    @endif

    @if($errors->any())
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-xl mb-4">
        <ul class="list-disc list-inside">
            @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- FORM PEMINJAMAN -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Formulir Peminjaman Baru -->
            <div class="bg-white p-8 rounded-2xl border border-slate-100 shadow-sm" id="loan-form">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-2xl font-bold">Formulir Peminjaman Alat</h2>
                    <span class="text-xs font-semibold bg-blue-50 text-blue-600 px-3 py-1 rounded-full">Langkah 1 dari 3</span>
                </div>
                
                <form action="{{ route('loan.store') }}" method="POST" class="space-y-6">
                    @csrf
                    
                    <!-- Informasi Alat -->
                    <div class="space-y-4">
                        <h3 class="text-lg font-semibold text-slate-800 flex items-center gap-2">
                            <span class="w-6 h-6 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center text-sm">1</span>
                            Informasi Alat
                        </h3>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-2">Nama Alat *</label>
                                <select name="tool_id" required
                                        class="w-full px-4 py-3 bg-white border border-slate-200 rounded-xl text-slate-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                    <option value="">Pilih alat yang akan dipinjam</option>
                                    @foreach($availableTools as $tool)
                                    <option value="{{ $tool->id }}">
                                        {{ $tool->name }} ({{ $tool->code }}) - Stok: {{ $tool->stock }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-2">Jumlah Unit *</label>
                                <input type="number" name="quantity" min="1" max="10" value="1" required
                                       class="w-full px-4 py-3 bg-white border border-slate-200 rounded-xl text-slate-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            </div>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">Tujuan Penggunaan *</label>
                            <textarea name="purpose" rows="3" required
                                      placeholder="Jelaskan tujuan penggunaan alat untuk penelitian/eksperimen..." 
                                      class="w-full px-4 py-3 bg-white border border-slate-200 rounded-xl text-slate-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"></textarea>
                        </div>
                    </div>

                    <!-- Jadwal Peminjaman -->
                    <div class="space-y-4">
                        <h3 class="text-lg font-semibold text-slate-800 flex items-center gap-2">
                            <span class="w-6 h-6 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center text-sm">2</span>
                            Jadwal Peminjaman
                        </h3>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-2">Tanggal Mulai *</label>
                                <input type="date" name="start_date" required
                                       class="w-full px-4 py-3 bg-white border border-slate-200 rounded-xl text-slate-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-2">Tanggal Selesai *</label>
                                <input type="date" name="end_date" required
                                       class="w-full px-4 py-3 bg-white border border-slate-200 rounded-xl text-slate-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            </div>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">Supervisor/Pembimbing (Opsional)</label>
                            <input type="text" name="supervisor" placeholder="Nama dosen pembimbing" 
                                   class="w-full px-4 py-3 bg-white border border-slate-200 rounded-xl text-slate-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        </div>
                    </div>

                    <!-- Informasi Tambahan -->
                    <div class="space-y-4">
                        <h3 class="text-lg font-semibold text-slate-800 flex items-center gap-2">
                            <span class="w-6 h-6 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center text-sm">3</span>
                            Informasi Tambahan
                        </h3>
                        
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">No. HP/WhatsApp *</label>
                            <input type="tel" name="phone" placeholder="081234567890" required
                                   value="{{ Auth::user()->phone ?? '' }}"
                                   class="w-full px-4 py-3 bg-white border border-slate-200 rounded-xl text-slate-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        </div>
                        
                        <div class="flex items-start gap-3 p-4 bg-slate-50 rounded-xl">
                            <input type="checkbox" id="terms" name="terms" value="1" required class="mt-1">
                            <label for="terms" class="text-sm text-slate-600">
                                Saya menyetujui <a href="#" class="text-blue-600 font-semibold hover:underline">Syarat & Ketentuan</a> peminjaman alat laboratorium. Saya bertanggung jawab penuh atas alat yang dipinjam.
                            </label>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div class="pt-4">
                        <button type="submit" class="w-full bg-blue-600 text-white py-4 rounded-xl font-bold text-lg hover:bg-blue-700 transition shadow-lg shadow-blue-200">
                            <i data-lucide="send" class="w-5 h-5 inline mr-2"></i>
                            Ajukan Peminjaman
                        </button>
                        <p class="text-center text-sm text-slate-500 mt-3">
                            <i data-lucide="clock" class="w-4 h-4 inline mr-1"></i>
                            Permintaan akan diproses dalam 1-2 hari kerja
                        </p>
                    </div>
                </form>
            </div>

            <!-- Peminjaman Aktif -->
            @if($activeLoans->count() > 0)
            <div class="space-y-6">
                <h2 class="text-2xl font-bold text-slate-800">Peminjaman Aktif ({{ $activeCount }})</h2>
                
                @foreach($activeLoans as $loan)
                <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm hover:shadow-md transition-all">
                    <div class="flex flex-col md:flex-row gap-6">
                        <div class="w-full md:w-24 h-24 bg-blue-50 rounded-2xl shrink-0 flex items-center justify-center">
                            <i data-lucide="package" class="w-8 h-8 text-blue-600"></i>
                        </div>
                        <div class="flex-1">
                            <div class="flex flex-col md:flex-row md:items-start justify-between gap-4">
                                <div>
                                    <h4 class="font-bold text-lg text-slate-800">{{ $loan->tool->name }}</h4>
                                    <p class="text-sm text-slate-500">{{ $loan->tool->laboratory->name }} • Kode: {{ $loan->loan_code }}</p>
                                    <p class="text-sm text-slate-400 mt-1">Dipinjam: {{ $loan->start_date->format('d M Y') }}</p>
                                    @if($loan->approved_by && $loan->approvedBy)
                                    <p class="text-xs text-slate-500 mt-1">
                                        <i data-lucide="user-check" class="w-3 h-3 inline"></i>
                                        Disetujui oleh: {{ $loan->approvedBy->name }}
                                    </p>
                                    @endif
                                </div>
                                <div class="flex gap-3">
                                    <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-xs font-bold">
                                        Sisa {{ now()->diffInDays($loan->end_date) }} Hari
                                    </span>
                                    <span class="bg-emerald-100 text-emerald-700 px-3 py-1 rounded-full text-xs font-bold">Aktif</span>
                                </div>
                            </div>
                            
                            <div class="mt-4 space-y-2">
                                <div class="flex justify-between text-sm">
                                    <span class="text-slate-600">Progress Waktu</span>
                                    @php
                                        $totalDays = $loan->start_date->diffInDays($loan->end_date);
                                        $daysPassed = $loan->start_date->diffInDays(now());
                                        $progress = min(100, ($daysPassed / $totalDays) * 100);
                                    @endphp
                                    <span class="font-bold text-slate-800">{{ round($progress) }}%</span>
                                </div>
                                <div class="h-2 bg-slate-100 rounded-full overflow-hidden">
                                    <div class="h-full bg-blue-500" style="width: {{ $progress }}%"></div>
                                </div>
                            </div>
                            
                            <!-- Riwayat Approval (Tampilan Mini) -->
                            @if($loan->approval_history && count($loan->approval_history) > 0)
                            <div class="mt-4 pt-4 border-t border-slate-100">
                                <div class="flex items-center gap-2 mb-3">
                                    <i data-lucide="history" class="w-4 h-4 text-blue-600"></i>
                                    <span class="text-sm font-medium text-slate-700">Riwayat Approval</span>
                                </div>
                                <div class="space-y-2">
                                    @php
                                        // Ambil 2 riwayat terbaru
                                        $latestHistory = array_slice($loan->approval_history, -2);
                                    @endphp
                                    @foreach($latestHistory as $history)
                                    <div class="flex items-center gap-2">
                                        <div class="w-5 h-5 rounded-full flex items-center justify-center 
                                            {{ $history['action'] == 'approved' ? 'bg-emerald-100 text-emerald-600' : 
                                              ($history['action'] == 'rejected' ? 'bg-rose-100 text-rose-600' : 
                                              ($history['action'] == 'created' ? 'bg-blue-100 text-blue-600' : 
                                              'bg-slate-100 text-slate-600')) }}">
                                            @if($history['action'] == 'approved')
                                                <i data-lucide="check-circle" class="w-3 h-3"></i>
                                            @elseif($history['action'] == 'rejected')
                                                <i data-lucide="x-circle" class="w-3 h-3"></i>
                                            @elseif($history['action'] == 'created')
                                                <i data-lucide="plus-circle" class="w-3 h-3"></i>
                                            @endif
                                        </div>
                                        <div class="flex-1">
                                            <p class="text-xs text-slate-600">
                                                @if($history['action'] == 'approved')
                                                    Disetujui
                                                @elseif($history['action'] == 'rejected')
                                                    Ditolak
                                                @elseif($history['action'] == 'created')
                                                    Diajukan
                                                @else
                                                    {{ ucfirst($history['action']) }}
                                                @endif
                                            </p>
                                        </div>
                                        <span class="text-xs text-slate-400">
                                            @if(isset($history['timestamp']))
                                                {{ \Carbon\Carbon::parse($history['timestamp'])->format('d M H:i') }}
                                            @endif
                                        </span>
                                    </div>
                                    @endforeach
                                </div>
                                @if(count($loan->approval_history) > 2)
                                <div class="mt-2">
                                    <button onclick="showFullHistory('{{ $loan->id }}')" 
                                            class="text-blue-600 text-xs font-medium hover:text-blue-700">
                                        Lihat riwayat lengkap →
                                    </button>
                                </div>
                                @endif
                            </div>
                            @endif
                            
                            <div class="mt-6 flex flex-wrap gap-3">
                                <form action="{{ route('loan.return', $loan->id) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" 
                                            onclick="return confirm('Apakah Anda yakin ingin mengembalikan alat ini?')"
                                            class="px-4 py-2 bg-emerald-600 text-white rounded-lg text-sm font-semibold hover:bg-emerald-700 transition flex items-center gap-2">
                                        <i data-lucide="check-circle" class="w-4 h-4"></i>
                                        Konfirmasi Pengembalian
                                    </button>
                                </form>
                                <button class="px-4 py-2 bg-slate-100 text-slate-600 rounded-lg text-sm font-semibold hover:bg-slate-200 transition flex items-center gap-2">
                                    <i data-lucide="calendar-plus" class="w-4 h-4"></i>
                                    Minta Perpanjang
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            @endif

            <!-- Peminjaman Menunggu -->
            @if($pendingLoans->count() > 0)
            <div class="space-y-6">
                <h2 class="text-2xl font-bold text-slate-800">Menunggu Persetujuan ({{ $pendingCount }})</h2>
                
                @foreach($pendingLoans as $loan)
                <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm hover:shadow-md transition-all">
                    <div class="flex flex-col md:flex-row gap-6">
                        <div class="w-full md:w-24 h-24 bg-amber-50 rounded-2xl shrink-0 flex items-center justify-center">
                            <i data-lucide="clock" class="w-8 h-8 text-amber-600"></i>
                        </div>
                        <div class="flex-1">
                            <div class="flex flex-col md:flex-row md:items-start justify-between gap-4">
                                <div>
                                    <h4 class="font-bold text-lg text-slate-800">{{ $loan->tool->name }}</h4>
                                    <p class="text-sm text-slate-500">{{ $loan->tool->laboratory->name }} • Kode: {{ $loan->loan_code }}</p>
                                    <p class="text-sm text-slate-400 mt-1">Diajukan: {{ $loan->created_at->format('d M Y H:i') }}</p>
                                </div>
                                <div class="flex gap-3">
                                    <span class="bg-amber-100 text-amber-700 px-3 py-1 rounded-full text-xs font-bold">Menunggu</span>
                                    <span class="bg-slate-100 text-slate-700 px-3 py-1 rounded-full text-xs font-bold">Review</span>
                                </div>
                            </div>
                            
                            <div class="mt-4">
                                <p class="text-sm text-slate-600 mb-2">Tujuan: {{ $loan->purpose }}</p>
                                <p class="text-sm text-slate-500">Periode: {{ $loan->start_date->format('d M Y') }} - {{ $loan->end_date->format('d M Y') }}</p>
                                <p class="text-sm text-slate-500 mt-1">Jumlah: {{ $loan->quantity }} unit</p>
                            </div>
                            
                            <!-- Riwayat Awal (Hanya Created) -->
                            @if($loan->approval_history && count($loan->approval_history) > 0)
                            <div class="mt-4 pt-4 border-t border-slate-100">
                                <div class="flex items-center gap-2 mb-2">
                                    <i data-lucide="history" class="w-4 h-4 text-blue-600"></i>
                                    <span class="text-sm font-medium text-slate-700">Status</span>
                                </div>
                                @foreach($loan->approval_history as $history)
                                @if($history['action'] == 'created')
                                <div class="flex items-center gap-2 p-2 bg-blue-50 rounded-lg">
                                    <div class="w-6 h-6 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center">
                                        <i data-lucide="plus-circle" class="w-3 h-3"></i>
                                    </div>
                                    <div>
                                        <p class="text-xs font-medium text-slate-700">Diajukan</p>
                                        <p class="text-xs text-slate-500">
                                            @if(isset($history['timestamp']))
                                                {{ \Carbon\Carbon::parse($history['timestamp'])->format('d M Y H:i') }}
                                            @endif
                                        </p>
                                    </div>
                                </div>
                                @endif
                                @endforeach
                            </div>
                            @endif
                            
                            <div class="mt-6">
                                <form action="{{ route('loan.cancel', $loan->id) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" 
                                            onclick="return confirm('Apakah Anda yakin ingin membatalkan peminjaman ini?')"
                                            class="px-4 py-2 bg-rose-50 text-rose-600 rounded-lg text-sm font-semibold hover:bg-rose-100 transition">
                                        Batalkan Peminjaman
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            @endif

            <!-- Riwayat Peminjaman -->
            @if($historyLoans->count() > 0)
            <div class="space-y-6">
                <h2 class="text-2xl font-bold text-slate-800">Riwayat Peminjaman</h2>
                <div class="overflow-x-auto">
                    <table class="w-full bg-white rounded-2xl border border-slate-100 shadow-sm">
                        <thead>
                            <tr class="border-b border-slate-100">
                                <th class="px-6 py-3 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Kode</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Alat</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Tanggal</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Riwayat</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($historyLoans as $loan)
                            <tr class="hover:bg-slate-50 transition">
                                <td class="px-6 py-4">
                                    <span class="font-mono text-sm font-semibold text-blue-600">{{ $loan->loan_code }}</span>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 bg-slate-100 rounded-lg flex items-center justify-center">
                                            <i data-lucide="package" class="w-4 h-4 text-slate-600"></i>
                                        </div>
                                        <div>
                                            <span class="text-sm font-medium text-slate-800">{{ $loan->tool->name }}</span>
                                            <p class="text-xs text-slate-500">{{ $loan->tool->laboratory->name }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="text-sm text-slate-600">{{ $loan->created_at->format('d/m/Y') }}</span>
                                    <p class="text-xs text-slate-400">{{ $loan->start_date->format('d M') }} - {{ $loan->end_date->format('d M') }}</p>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @php
                                        $statusColors = [
                                            'completed' => 'bg-emerald-100 text-emerald-700',
                                            'rejected' => 'bg-rose-100 text-rose-700',
                                            'cancelled' => 'bg-slate-100 text-slate-700'
                                        ];
                                    @endphp
                                    <span class="px-3 py-1 text-xs font-semibold rounded-full {{ $statusColors[$loan->status] ?? 'bg-slate-100 text-slate-700' }}">
                                        {{ $loan->status == 'completed' ? 'Selesai' : ($loan->status == 'rejected' ? 'Ditolak' : 'Dibatalkan') }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($loan->approval_history && count($loan->approval_history) > 0)
                                    <button onclick="showFullHistory('{{ $loan->id }}')" 
                                            class="text-blue-600 text-xs font-medium hover:text-blue-700 inline-flex items-center gap-1">
                                        Lihat riwayat
                                        <i data-lucide="chevron-right" class="w-3 h-3"></i>
                                    </button>
                                    @else
                                    <span class="text-sm text-slate-400">-</span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @if($historyLoans->count() >= 10)
                <div class="mt-4 text-center">
                    <a href="#" class="text-blue-600 text-sm font-medium hover:text-blue-700">
                        Lihat riwayat lengkap →
                    </a>
                </div>
                @endif
            </div>
            @endif

            <!-- Jika tidak ada peminjaman -->
            @if($activeLoans->count() == 0 && $pendingLoans->count() == 0 && $historyLoans->count() == 0)
            <div class="text-center py-12 bg-white rounded-2xl border border-slate-100 shadow-sm">
                <div class="w-16 h-16 bg-slate-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i data-lucide="package" class="w-8 h-8 text-slate-400"></i>
                </div>
                <h5 class="text-lg font-medium text-slate-700 mb-2">Belum ada peminjaman</h5>
                <p class="text-slate-500 mb-6">Mulai dengan mengajukan peminjaman alat pertama Anda</p>
                <a href="#loan-form" class="px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition inline-block">
                    Ajukan Peminjaman
                </a>
            </div>
            @endif
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Status Akun -->
            <div class="bg-gradient-to-br from-slate-900 to-blue-900 rounded-2xl p-6 text-white">
                <h4 class="font-bold text-lg mb-6 flex items-center gap-2">
                    <i data-lucide="user-check" class="w-5 h-5"></i>
                    Status Akun Anda
                </h4>
                <div class="space-y-4">
                    <div class="flex items-center justify-between">
                        <span class="text-slate-300 text-sm">Sedang Dipinjam</span>
                        <span class="font-bold text-lg">{{ $activeCount }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-slate-300 text-sm">Menunggu Persetujuan</span>
                        <span class="font-bold text-lg text-amber-300">{{ $pendingCount }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-slate-300 text-sm">Riwayat Sukses</span>
                        <span class="font-bold text-lg">{{ $completedCount }}</span>
                    </div>
                    <div class="h-px bg-white/20 w-full my-2"></div>
                    <div class="flex items-center justify-between">
                        <span class="text-slate-300 text-sm">Total Peminjaman</span>
                        <span class="font-bold text-lg">{{ $totalLoans }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-slate-300 text-sm">Poin Reputasi</span>
                        <div class="flex items-center gap-2">
                            @php
                                $rating = $rating ? round($rating, 1) : 0;
                            @endphp
                            <div class="flex">
                                @for($i = 1; $i <= 5; $i++)
                                    <i data-lucide="star" class="w-4 h-4 {{ $i <= $rating ? 'text-amber-400 fill-amber-400' : 'text-slate-400' }}"></i>
                                @endfor
                            </div>
                            <span class="font-bold">{{ $rating }}/5</span>
                        </div>
                    </div>
                </div>
                <a href="{{ route('explore') }}" class="w-full bg-white text-slate-900 py-3 rounded-xl mt-6 font-bold text-sm hover:bg-slate-100 transition flex items-center justify-center gap-2">
                    <i data-lucide="search" class="w-4 h-4"></i>
                    Cari Alat Lain
                </a>
            </div>

            <!-- Notifikasi Terbaru -->
            @php
                // Ambil notifikasi terbaru
                $recentNotifications = Auth::user()->notifications()
                    ->where('is_read', false)
                    ->orderBy('created_at', 'desc')
                    ->limit(5)
                    ->get();
            @endphp
            
            @if($recentNotifications->count() > 0)
            <div class="bg-white rounded-2xl p-6 border border-slate-100 shadow-sm">
                <h4 class="font-bold text-slate-800 mb-4 flex items-center gap-2">
                    <i data-lucide="bell" class="w-5 h-5 text-blue-600"></i>
                    Notifikasi Terbaru
                </h4>
                <div class="space-y-3">
                    @foreach($recentNotifications as $notification)
                    <div class="p-3 bg-blue-50 rounded-lg border border-blue-100">
                        <div class="flex items-start gap-2">
                            <div class="w-6 h-6 rounded-full flex items-center justify-center 
                                {{ $notification->type == 'success' ? 'bg-emerald-100 text-emerald-600' : 
                                  ($notification->type == 'error' ? 'bg-rose-100 text-rose-600' : 
                                  'bg-blue-100 text-blue-600') }}">
                                @if($notification->type == 'success')
                                    <i data-lucide="check-circle" class="w-3 h-3"></i>
                                @elseif($notification->type == 'error')
                                    <i data-lucide="x-circle" class="w-3 h-3"></i>
                                @else
                                    <i data-lucide="info" class="w-3 h-3"></i>
                                @endif
                            </div>
                            <div class="flex-1">
                                <p class="text-sm font-medium text-slate-800">{{ $notification->title }}</p>
                                <p class="text-xs text-slate-600 mt-1">{{ $notification->message }}</p>
                                <p class="text-xs text-slate-400 mt-1">
                                    {{ $notification->created_at->diffForHumans() }}
                                </p>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- Panduan -->
            <div class="bg-white rounded-2xl p-6 border border-slate-100 shadow-sm">
                <h4 class="font-bold text-slate-800 mb-4 flex items-center gap-2">
                    <i data-lucide="book-open" class="w-5 h-5 text-blue-600"></i>
                    Panduan Peminjaman
                </h4>
                <ul class="space-y-3">
                    <li class="flex items-start gap-3">
                        <div class="w-6 h-6 bg-blue-100 text-blue-600 rounded-lg flex items-center justify-center text-xs font-bold shrink-0">1</div>
                        <p class="text-sm text-slate-600">Pastikan alat tersedia di halaman eksplorasi sebelum mengajukan</p>
                    </li>
                    <li class="flex items-start gap-3">
                        <div class="w-6 h-6 bg-blue-100 text-blue-600 rounded-lg flex items-center justify-center text-xs font-bold shrink-0">2</div>
                        <p class="text-sm text-slate-600">Isi formulir dengan data yang valid dan lengkap</p>
                    </li>
                    <li class="flex items-start gap-3">
                        <div class="w-6 h-6 bg-blue-100 text-blue-600 rounded-lg flex items-center justify-center text-xs font-bold shrink-0">3</div>
                        <p class="text-sm text-slate-600">Ajukan minimal 2 hari sebelum penggunaan untuk proses approval</p>
                    </li>
                    <li class="flex items-start gap-3">
                        <div class="w-6 h-6 bg-blue-100 text-blue-600 rounded-lg flex items-center justify-center text-xs font-bold shrink-0">4</div>
                        <p class="text-sm text-slate-600">Konfirmasi selesai setelah penggunaan untuk reputasi akun</p>
                    </li>
                </ul>
            </div>

            <!-- Quick Actions -->
            <div class="bg-white rounded-2xl p-6 border border-slate-100 shadow-sm">
                <h4 class="font-bold text-slate-800 mb-4">Aksi Cepat</h4>
                <div class="space-y-3">
                    <a href="{{ route('explore') }}" class="flex items-center gap-3 p-3 bg-slate-50 rounded-xl hover:bg-slate-100 transition">
                        <i data-lucide="search" class="w-5 h-5 text-blue-600"></i>
                        <span class="text-sm font-medium text-slate-700">Cari Alat Lain</span>
                    </a>
                    <a href="#loan-form" class="flex items-center gap-3 p-3 bg-blue-50 rounded-xl hover:bg-blue-100 transition">
                        <i data-lucide="plus" class="w-5 h-5 text-blue-600"></i>
                        <span class="text-sm font-medium text-slate-700">Ajukan Peminjaman Baru</span>
                    </a>
                    <a href="#" class="flex items-center gap-3 p-3 bg-slate-50 rounded-xl hover:bg-slate-100 transition">
                        <i data-lucide="help-circle" class="w-5 h-5 text-slate-600"></i>
                        <span class="text-sm font-medium text-slate-700">Bantuan & FAQ</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal untuk Riwayat Lengkap -->
<div id="historyModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="bg-white rounded-2xl w-full max-w-md max-h-[80vh] overflow-hidden">
            <div class="p-6 border-b border-slate-100">
                <div class="flex items-center justify-between">
                    <h3 class="font-bold text-lg text-slate-800">Riwayat Lengkap Peminjaman</h3>
                    <button onclick="closeHistoryModal()" class="text-slate-400 hover:text-slate-600">
                        <i data-lucide="x" class="w-5 h-5"></i>
                    </button>
                </div>
                <p id="loanCodeTitle" class="text-sm text-slate-500 mt-1"></p>
            </div>
            <div class="p-6 overflow-y-auto" id="historyContent" style="max-height: 60vh;">
                <!-- Konten akan dimuat di sini -->
            </div>
        </div>
    </div>
</div>

<script>
    // Inisialisasi Lucide icons
    lucide.createIcons();
    
    // Set min date untuk input tanggal
    document.addEventListener('DOMContentLoaded', function() {
        // Set today's date as min for start date
        const today = new Date().toISOString().split('T')[0];
        const startDateInput = document.querySelector('input[name="start_date"]');
        const endDateInput = document.querySelector('input[name="end_date"]');
        
        if (startDateInput) {
            startDateInput.min = today;
            startDateInput.value = today;
        }
        
        // Auto set end date to 3 days after start date
        if (startDateInput && endDateInput) {
            const tomorrow = new Date();
            tomorrow.setDate(tomorrow.getDate() + 3);
            endDateInput.min = today;
            endDateInput.value = tomorrow.toISOString().split('T')[0];
            
            startDateInput.addEventListener('change', function() {
                if (this.value) {
                    const startDate = new Date(this.value);
                    const endDate = new Date(startDate);
                    endDate.setDate(endDate.getDate() + 3);
                    endDateInput.min = this.value;
                    endDateInput.value = endDate.toISOString().split('T')[0];
                }
            });
        }
        
        // Phone number formatting
        const phoneInput = document.querySelector('input[name="phone"]');
        if (phoneInput) {
            phoneInput.addEventListener('input', function(e) {
                let value = e.target.value.replace(/\D/g, '');
                if (value.length > 12) value = value.substring(0, 12);
                
                // Format: 081234567890
                if (value.length > 8) {
                    value = value.substring(0, 4) + '-' + value.substring(4, 8) + '-' + value.substring(8);
                } else if (value.length > 4) {
                    value = value.substring(0, 4) + '-' + value.substring(4);
                }
                e.target.value = value;
            });
        }
    });
    
    function showFullHistory(loanId) {
        fetch(`/loan/${loanId}/history`)
            .then(response => response.json())
            .then(data => {
                if (!data.success) {
                    alert('Gagal memuat riwayat');
                    return;
                }
                
                let html = '<div class="space-y-4">';
                
                if (data.history.length === 0) {
                    html += `
                        <div class="text-center py-8">
                            <div class="w-12 h-12 bg-slate-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                <i data-lucide="history" class="w-5 h-5 text-slate-400"></i>
                            </div>
                            <p class="text-slate-500">Belum ada riwayat</p>
                        </div>
                    `;
                } else {
                    data.history.forEach(history => {
                        let iconClass = '';
                        let icon = '';
                        let actionText = '';
                        let bgColor = '';
                        
                        switch(history.action) {
                            case 'approved':
                                iconClass = 'bg-emerald-100 text-emerald-600';
                                icon = 'check-circle';
                                actionText = 'Disetujui';
                                bgColor = 'bg-emerald-50';
                                break;
                            case 'rejected':
                                iconClass = 'bg-rose-100 text-rose-600';
                                icon = 'x-circle';
                                actionText = 'Ditolak';
                                bgColor = 'bg-rose-50';
                                break;
                            case 'created':
                                iconClass = 'bg-blue-100 text-blue-600';
                                icon = 'plus-circle';
                                actionText = 'Diajukan';
                                bgColor = 'bg-blue-50';
                                break;
                            case 'returned':
                                iconClass = 'bg-blue-100 text-blue-600';
                                icon = 'package-check';
                                actionText = 'Dikembalikan';
                                bgColor = 'bg-blue-50';
                                break;
                            case 'cancelled':
                                iconClass = 'bg-slate-100 text-slate-600';
                                icon = 'ban';
                                actionText = 'Dibatalkan';
                                bgColor = 'bg-slate-50';
                                break;
                            default:
                                iconClass = 'bg-slate-100 text-slate-600';
                                icon = 'clock';
                                actionText = history.action;
                                bgColor = 'bg-slate-50';
                        }
                        
                        html += `
                        <div class="flex items-start gap-4 p-4 ${bgColor} rounded-xl">
                            <div class="relative">
                                <div class="w-10 h-10 rounded-full flex items-center justify-center ${iconClass}">
                                    <i data-lucide="${icon}" class="w-5 h-5"></i>
                                </div>
                            </div>
                            <div class="flex-1">
                                <div class="flex justify-between items-start">
                                    <div>
                                        <p class="font-medium text-slate-800">${actionText}</p>
                                        ${history.notes ? `<p class="text-sm text-slate-600 mt-1">${history.notes}</p>` : ''}
                                        <p class="text-xs text-slate-400 mt-2">
                                            ${history.timestamp ? new Date(history.timestamp).toLocaleDateString('id-ID', { 
                                                day: 'numeric', 
                                                month: 'long', 
                                                year: 'numeric',
                                                hour: '2-digit',
                                                minute: '2-digit'
                                            }) : ''}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        `;
                    });
                }
                
                html += '</div>';
                document.getElementById('historyContent').innerHTML = html;
                document.getElementById('loanCodeTitle').textContent = `Kode: ${data.loan_code || ''}`;
                lucide.createIcons();
                document.getElementById('historyModal').classList.remove('hidden');
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Gagal memuat riwayat');
            });
    }
    
    function closeHistoryModal() {
        document.getElementById('historyModal').classList.add('hidden');
    }
    
    // Tutup modal saat klik di luar
    document.getElementById('historyModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeHistoryModal();
        }
    });
</script>
@endsection