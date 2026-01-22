@extends('layouts.admin')

@section('title', 'Kelola Peminjaman - Admin')

@section('content')
<div class="animate-fade space-y-8">
    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h2 class="text-3xl font-extrabold">Kelola Peminjaman</h2>
            <p class="text-slate-500">Kelola semua permintaan peminjaman alat</p>
        </div>
        <div class="flex items-center gap-3">
            <span class="text-sm text-slate-500">Total: {{ $loans->total() }} peminjaman</span>
        </div>
    </div>

    <!-- Stats Tabs -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <a href="{{ route('admin.loans') }}?status=pending"
        class="bg-white p-4 rounded-xl border border-slate-100 shadow-sm hover:shadow-md transition text-center {{ request('status') == 'pending' ? 'ring-2 ring-amber-500' : '' }}">
            <div class="w-10 h-10 bg-amber-50 rounded-lg flex items-center justify-center mx-auto mb-2">
                <i data-lucide="clock" class="w-5 h-5 text-amber-600"></i>
            </div>
            <span class="text-2xl font-bold text-slate-900">{{ $loans->where('status', 'pending')->count() }}</span>
            <p class="text-sm text-slate-500">Menunggu</p>
        </a>
        
        <a href="{{ route('admin.loans') }}?status=active"
        class="bg-white p-4 rounded-xl border border-slate-100 shadow-sm hover:shadow-md transition text-center {{ request('status') == 'active' ? 'ring-2 ring-blue-500' : '' }}">
            <div class="w-10 h-10 bg-blue-50 rounded-lg flex items-center justify-center mx-auto mb-2">
                <i data-lucide="activity" class="w-5 h-5 text-blue-600"></i>
            </div>
            <span class="text-2xl font-bold text-slate-900">{{ $loans->where('status', 'active')->count() }}</span>
            <p class="text-sm text-slate-500">Aktif</p>
        </a>
        
        <a href="{{ route('admin.loans') }}?status=completed"
        class="bg-white p-4 rounded-xl border border-slate-100 shadow-sm hover:shadow-md transition text-center {{ request('status') == 'completed' ? 'ring-2 ring-emerald-500' : '' }}">
            <div class="w-10 h-10 bg-emerald-50 rounded-lg flex items-center justify-center mx-auto mb-2">
                <i data-lucide="check-circle" class="w-5 h-5 text-emerald-600"></i>
            </div>
            <span class="text-2xl font-bold text-slate-900">{{ $loans->where('status', 'completed')->count() }}</span>
            <p class="text-sm text-slate-500">Selesai</p>
        </a>
        
        <a href="{{ route('admin.loans') }}?status=rejected"
        class="bg-white p-4 rounded-xl border border-slate-100 shadow-sm hover:shadow-md transition text-center {{ request('status') == 'rejected' ? 'ring-2 ring-rose-500' : '' }}">
            <div class="w-10 h-10 bg-rose-50 rounded-lg flex items-center justify-center mx-auto mb-2">
                <i data-lucide="x-circle" class="w-5 h-5 text-rose-600"></i>
            </div>
            <span class="text-2xl font-bold text-slate-900">{{ $loans->where('status', 'rejected')->count() }}</span>
            <p class="text-sm text-slate-500">Ditolak</p>
        </a>
    </div>

    <!-- Filters -->
    <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div class="flex flex-wrap items-center gap-4">
                <div class="relative">
                    <i data-lucide="search" class="w-4 h-4 absolute left-3 top-1/2 transform -translate-y-1/2 text-slate-400"></i>
                    <input type="text" 
                        placeholder="Cari kode peminjaman..." 
                        class="pl-10 pr-4 py-2 border border-slate-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 w-full md:w-64">
                </div>
                
                <select class="border border-slate-200 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">Semua Status</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Menunggu</option>
                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Aktif</option>
                    <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Selesai</option>
                    <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Ditolak</option>
                </select>
                
                <input type="date" 
                    class="border border-slate-200 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                    placeholder="Dari tanggal">
                
                <input type="date" 
                    class="border border-slate-200 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                    placeholder="Sampai tanggal">
            </div>
            
            <button class="px-4 py-2 bg-slate-600 text-white rounded-lg hover:bg-slate-700 transition flex items-center gap-2">
                <i data-lucide="filter" class="w-4 h-4"></i>
                Filter
            </button>
        </div>
    </div>

    <!-- Loans Table -->
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full min-w-full divide-y divide-slate-200">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Kode</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Pengguna</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Alat</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Tanggal</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Riwayat</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-slate-100">
                    @foreach($loans as $loan)
                    <tr class="hover:bg-slate-50 transition">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="font-mono text-sm font-semibold text-blue-600">{{ $loan->loan_code }}</span>
                            <p class="text-xs text-slate-500 mt-1">Qty: {{ $loan->quantity }}</p>
                            @if($loan->approved_by)
                            <p class="text-xs text-slate-400 mt-1">
                                <i data-lucide="user-check" class="w-3 h-3 inline"></i>
                                {{ $loan->approvedBy ? $loan->approvedBy->name : 'Admin' }}
                            </p>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 bg-slate-100 rounded-full flex items-center justify-center">
                                    <i data-lucide="user" class="w-5 h-5 text-slate-600"></i>
                                </div>
                                <div>
                                    <span class="font-medium text-slate-900">{{ $loan->user->name }}</span>
                                    <p class="text-xs text-slate-500">{{ $loan->user->email }}</p>
                                    <p class="text-xs text-slate-400 mt-1">{{ $loan->user->role }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                @if($loan->tool->image)
                                <img src="{{ asset('storage/' . $loan->tool->image) }}" 
                                    alt="{{ $loan->tool->name }}"
                                    class="w-10 h-10 rounded-lg object-cover">
                                @else
                                <div class="w-10 h-10 bg-slate-100 rounded-lg flex items-center justify-center">
                                    <i data-lucide="package" class="w-5 h-5 text-slate-400"></i>
                                </div>
                                @endif
                                <div>
                                    <span class="font-medium text-slate-900">{{ $loan->tool->name }}</span>
                                    <p class="text-xs text-slate-500">{{ $loan->tool->code }}</p>
                                    <p class="text-xs text-slate-500">Stok: {{ $loan->tool->stock }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="space-y-1">
                                <div class="flex items-center gap-1">
                                    <i data-lucide="calendar" class="w-3 h-3 text-slate-400"></i>
                                    <span class="text-sm text-slate-600">{{ $loan->start_date->format('d/m/Y') }}</span>
                                </div>
                                <div class="flex items-center gap-1">
                                    <i data-lucide="calendar-check" class="w-3 h-3 text-slate-400"></i>
                                    <span class="text-sm text-slate-600">{{ $loan->end_date->format('d/m/Y') }}</span>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @php
                                $statusColors = [
                                    'pending' => 'bg-amber-100 text-amber-700',
                                    'approved' => 'bg-blue-100 text-blue-700',
                                    'active' => 'bg-emerald-100 text-emerald-700',
                                    'completed' => 'bg-slate-100 text-slate-700',
                                    'rejected' => 'bg-rose-100 text-rose-700',
                                    'cancelled' => 'bg-slate-100 text-slate-700'
                                ];
                            @endphp
                            <span class="px-3 py-1 text-xs font-semibold rounded-full {{ $statusColors[$loan->status] ?? 'bg-slate-100 text-slate-700' }}">
                                {{ ucfirst($loan->status) }}
                            </span>
                            @if($loan->admin_notes && in_array($loan->status, ['rejected', 'completed']))
                            <p class="text-xs text-slate-500 mt-1" title="{{ $loan->admin_notes }}">
                                {{ Str::limit($loan->admin_notes, 30) }}
                            </p>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            @if($loan->approval_history && count($loan->approval_history) > 0)
                            <div class="flex items-center gap-2">
                                <button onclick="showLoanHistory('{{ $loan->id }}')" 
                                        class="text-blue-600 text-xs font-medium hover:text-blue-700 inline-flex items-center gap-1">
                                    <i data-lucide="history" class="w-3 h-3"></i>
                                    Riwayat
                                </button>
                                <span class="text-xs text-slate-400">
                                    ({{ count($loan->approval_history) }})
                                </span>
                            </div>
                            @else
                            <span class="text-sm text-slate-400">-</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center gap-2">
                                @if($loan->status == 'pending')
                                <!-- Approve Button with Notes -->
                                <button onclick="openApproveModal({{ $loan->id }})"
                                        class="px-3 py-1 bg-emerald-50 text-emerald-600 rounded-lg text-sm hover:bg-emerald-100 transition flex items-center gap-1">
                                    <i data-lucide="check" class="w-3 h-3"></i>
                                    Setujui
                                </button>
                                
                                <button onclick="openRejectModal({{ $loan->id }})"
                                        class="px-3 py-1 bg-rose-50 text-rose-600 rounded-lg text-sm hover:bg-rose-100 transition flex items-center gap-1">
                                    <i data-lucide="x" class="w-3 h-3"></i>
                                    Tolak
                                </button>
                                @endif
                                
                                @if($loan->status == 'active')
                                <button onclick="returnLoan({{ $loan->id }})"
                                        class="px-3 py-1 bg-blue-50 text-blue-600 rounded-lg text-sm hover:bg-blue-100 transition flex items-center gap-1">
                                    <i data-lucide="package-check" class="w-3 h-3"></i>
                                    Kembalikan
                                </button>
                                @endif
                                
                                <button onclick="viewLoanDetails({{ $loan->id }})"
                                        class="p-2 bg-slate-50 text-slate-600 rounded-lg hover:bg-slate-100 transition">
                                    <i data-lucide="eye" class="w-4 h-4"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        @if($loans->hasPages())
        <div class="px-6 py-4 border-t border-slate-100">
            {{ $loans->links() }}
        </div>
        @endif
    </div>
</div>

<!-- Approve Modal -->
<div id="approveModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
    <div class="bg-white rounded-2xl p-8 max-w-md w-full mx-4">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-xl font-bold text-slate-900">Setujui Peminjaman</h3>
            <button onclick="closeApproveModal()" class="p-2 hover:bg-slate-100 rounded-lg">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>
        
        <form id="approveForm" method="POST">
            @csrf
            <div class="mb-6">
                <label for="approval_notes" class="block text-sm font-medium text-slate-700 mb-2">
                    Catatan Approval (Opsional)
                </label>
                <textarea id="approval_notes" 
                        name="approval_notes" 
                        rows="4"
                        class="w-full px-4 py-3 border border-slate-200 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition"
                        placeholder="Tambahkan catatan untuk user..."></textarea>
                <p class="text-xs text-slate-500 mt-2">Catatan ini akan ditampilkan di riwayat peminjaman user</p>
            </div>
            
            <div class="flex items-center justify-end gap-3">
                <button type="button" 
                        onclick="closeApproveModal()"
                        class="px-4 py-2 border border-slate-200 rounded-lg hover:bg-slate-50 transition">
                    Batal
                </button>
                <button type="submit" 
                        class="px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition">
                    Setujui Peminjaman
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Reject Modal -->
<div id="rejectModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
    <div class="bg-white rounded-2xl p-8 max-w-md w-full mx-4">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-xl font-bold text-slate-900">Tolak Peminjaman</h3>
            <button onclick="closeRejectModal()" class="p-2 hover:bg-slate-100 rounded-lg">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>
        
        <form id="rejectForm" method="POST">
            @csrf
            <div class="mb-6">
                <label for="admin_notes" class="block text-sm font-medium text-slate-700 mb-2">Alasan Penolakan *</label>
                <textarea id="admin_notes" 
                        name="admin_notes" 
                        rows="4"
                        required
                        class="w-full px-4 py-3 border border-slate-200 rounded-lg focus:ring-2 focus:ring-rose-500 focus:border-rose-500 transition"
                        placeholder="Berikan alasan penolakan yang jelas..."></textarea>
                <p class="text-xs text-slate-500 mt-2">Alasan ini akan dikirim ke user dan disimpan di riwayat</p>
            </div>
            
            <div class="flex items-center justify-end gap-3">
                <button type="button" 
                        onclick="closeRejectModal()"
                        class="px-4 py-2 border border-slate-200 rounded-lg hover:bg-slate-50 transition">
                    Batal
                </button>
                <button type="submit" 
                        class="px-4 py-2 bg-rose-600 text-white rounded-lg hover:bg-rose-700 transition">
                    Tolak Peminjaman
                </button>
            </div>
        </form>
    </div>
</div>

<!-- History Modal -->
<div id="historyModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
    <div class="bg-white rounded-2xl w-full max-w-lg mx-4 max-h-[80vh] overflow-hidden">
        <div class="p-6 border-b border-slate-100">
            <div class="flex items-center justify-between">
                <h3 class="text-xl font-bold text-slate-900">Riwayat Peminjaman</h3>
                <button onclick="closeHistoryModal()" class="p-2 hover:bg-slate-100 rounded-lg">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>
            <p id="modalLoanCode" class="text-sm text-slate-500 mt-1"></p>
        </div>
        <div class="p-6 overflow-y-auto" style="max-height: 60vh;" id="historyContent">
            <!-- Content will be loaded here -->
        </div>
    </div>
</div>

<!-- Return Modal -->
<div id="returnModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
    <div class="bg-white rounded-2xl p-8 max-w-md w-full mx-4">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-xl font-bold text-slate-900">Konfirmasi Pengembalian</h3>
            <button onclick="closeReturnModal()" class="p-2 hover:bg-slate-100 rounded-lg">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>
        
        <div class="mb-6">
            <p class="text-slate-600">Apakah Anda yakin ingin menandai peminjaman ini sebagai dikembalikan?</p>
            <p class="text-sm text-slate-500 mt-2">Status akan berubah menjadi "Selesai" dan stok alat akan dikembalikan.</p>
        </div>
        
        <form id="returnForm" method="POST">
            @csrf
            <div class="flex items-center justify-end gap-3">
                <button type="button" 
                        onclick="closeReturnModal()"
                        class="px-4 py-2 border border-slate-200 rounded-lg hover:bg-slate-50 transition">
                    Batal
                </button>
                <button type="submit" 
                        class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                    Konfirmasi Pengembalian
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    lucide.createIcons();
    
    let currentLoanId = null;
    
    function openApproveModal(loanId) {
        currentLoanId = loanId;
        const form = document.getElementById('approveForm');
        form.action = `/admin/loans/${loanId}/approve`;
        document.getElementById('approveModal').classList.remove('hidden');
    }
    
    function closeApproveModal() {
        currentLoanId = null;
        document.getElementById('approveModal').classList.add('hidden');
        document.getElementById('approval_notes').value = '';
    }
    
    function openRejectModal(loanId) {
        currentLoanId = loanId;
        const form = document.getElementById('rejectForm');
        form.action = `/admin/loans/${loanId}/reject`;
        document.getElementById('rejectModal').classList.remove('hidden');
    }
    
    function closeRejectModal() {
        currentLoanId = null;
        document.getElementById('rejectModal').classList.add('hidden');
        document.getElementById('admin_notes').value = '';
    }
    
    function returnLoan(loanId) {
        currentLoanId = loanId;
        const form = document.getElementById('returnForm');
        form.action = `/loan/${loanId}/return`;
        document.getElementById('returnModal').classList.remove('hidden');
    }
    
    function closeReturnModal() {
        currentLoanId = null;
        document.getElementById('returnModal').classList.add('hidden');
    }
    
    function viewLoanDetails(loanId) {
        window.location.href = `/admin/loans/${loanId}`;
    }
    
    function showLoanHistory(loanId) {
        fetch(`/admin/loans/${loanId}/history`)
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
                        
                        // Get user info
                        let userInfo = 'System';
                        if (history.by) {
                            fetch(`/admin/users/${history.by}/name`)
                                .then(res => res.json())
                                .then(userData => {
                                    if (userData.name) {
                                        document.querySelector(`[data-history-id="${history.timestamp}"] .user-name`).textContent = userData.name;
                                    }
                                })
                                .catch(() => {
                                    // Ignore error
                                });
                        }
                        
                        html += `
                        <div class="flex items-start gap-4 p-4 ${bgColor} rounded-xl" data-history-id="${history.timestamp}">
                            <div class="relative">
                                <div class="w-10 h-10 rounded-full flex items-center justify-center ${iconClass}">
                                    <i data-lucide="${icon}" class="w-5 h-5"></i>
                                </div>
                            </div>
                            <div class="flex-1">
                                <div class="flex justify-between items-start">
                                    <div>
                                        <p class="font-medium text-slate-800">${actionText}</p>
                                        <p class="text-xs text-slate-500 mt-1">
                                            Oleh: <span class="user-name font-medium">${userInfo}</span>
                                        </p>
                                        ${history.notes ? `<p class="text-sm text-slate-600 mt-2">${history.notes}</p>` : ''}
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
                document.getElementById('modalLoanCode').textContent = `Kode: ${data.loan_code || ''}`;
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
    
    // Close modals on outside click
    document.getElementById('approveModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeApproveModal();
        }
    });
    
    document.getElementById('rejectModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeRejectModal();
        }
    });
    
    document.getElementById('historyModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeHistoryModal();
        }
    });
    
    document.getElementById('returnModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeReturnModal();
        }
    });
</script>
@endsection