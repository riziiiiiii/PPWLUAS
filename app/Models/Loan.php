<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Loan extends Model
{
    use HasFactory;

    protected $fillable = [
        'loan_code', 'user_id', 'tool_id', 'quantity', 'start_date', 'end_date',
        'duration_days', 'purpose', 'supervisor', 'status', 'admin_notes',
        'approved_at', 'returned_at', 'total_cost', 'rating', 'review',
        'approval_history', 'approved_by', 'approval_notes' // tambahkan ini
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'approved_at' => 'datetime',
        'returned_at' => 'datetime',
        'approval_history' => 'array' // cast sebagai array
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function tool()
    {
        return $this->belongsTo(Tool::class);
    }

    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    // Method untuk approve peminjaman dengan riwayat
    public function approve($adminId, $notes = null)
    {
        // Dapatkan riwayat saat ini
        $history = $this->approval_history ?? [];
        
        // Tambahkan entri approval baru
        $history[] = [
            'action' => 'approved',
            'by' => $adminId,
            'notes' => $notes ?? 'Peminjaman disetujui',
            'status_before' => $this->status,
            'status_after' => 'active',
            'timestamp' => now()->toDateTimeString()
        ];

        $this->update([
            'status' => 'active',
            'approved_at' => now(),
            'approved_by' => $adminId,
            'approval_notes' => $notes,
            'approval_history' => $history,
            'admin_notes' => $notes ?? 'Peminjaman telah disetujui'
        ]);

        // Update stok alat
        $this->tool->decrement('stock', $this->quantity);
        if ($this->tool->stock <= 0) {
            $this->tool->update(['status' => 'borrowed']);
        }

        return $this;
    }

    // Method untuk reject peminjaman dengan riwayat
    public function reject($adminId, $notes)
    {
        $history = $this->approval_history ?? [];
        
        $history[] = [
            'action' => 'rejected',
            'by' => $adminId,
            'notes' => $notes,
            'status_before' => $this->status,
            'status_after' => 'rejected',
            'timestamp' => now()->toDateTimeString()
        ];

        $this->update([
            'status' => 'rejected',
            'admin_notes' => $notes,
            'approval_notes' => $notes,
            'approval_history' => $history
        ]);

        return $this;
    }

    // Method untuk menandai pengembalian dengan riwayat
    public function markAsReturned($userId = null)
    {
        $history = $this->approval_history ?? [];
        
        $history[] = [
            'action' => 'returned',
            'by' => $userId,
            'notes' => 'Alat dikembalikan',
            'status_before' => $this->status,
            'status_after' => 'completed',
            'timestamp' => now()->toDateTimeString()
        ];

        $this->update([
            'status' => 'completed',
            'returned_at' => now(),
            'approval_history' => $history
        ]);

        // Kembalikan stok alat
        $this->tool->increment('stock', $this->quantity);
        if ($this->tool->stock > 0 && $this->tool->status == 'borrowed') {
            $this->tool->update(['status' => 'available']);
        }

        return $this;
    }

    // Method untuk membatalkan peminjaman dengan riwayat
    public function cancel($userId = null, $notes = 'Peminjaman dibatalkan oleh pengguna')
    {
        $history = $this->approval_history ?? [];
        
        $history[] = [
            'action' => 'cancelled',
            'by' => $userId,
            'notes' => $notes,
            'status_before' => $this->status,
            'status_after' => 'cancelled',
            'timestamp' => now()->toDateTimeString()
        ];

        $this->update([
            'status' => 'cancelled',
            'approval_history' => $history
        ]);

        return $this;
    }

    // Method untuk menambahkan riwayat saat membuat peminjaman
    public function addHistoryEntry($action, $userId, $notes = null)
    {
        $history = $this->approval_history ?? [];
        
        $history[] = [
            'action' => $action,
            'by' => $userId,
            'notes' => $notes,
            'status_before' => $this->getOriginal('status') ?? null,
            'status_after' => $this->status,
            'timestamp' => now()->toDateTimeString()
        ];

        $this->update(['approval_history' => $history]);
        
        return $this;
    }

    // Helper method untuk mendapatkan riwayat approval
    public function getApprovalHistory()
    {
        $history = $this->approval_history ?? [];
        
        // Urutkan berdasarkan timestamp terbaru
        usort($history, function($a, $b) {
            return strtotime($b['timestamp']) <=> strtotime($a['timestamp']);
        });
        
        return $history;
    }

    // Helper method untuk mendapatkan riwayat terbaru
    public function getLatestHistory($limit = 5)
    {
        $history = $this->getApprovalHistory();
        return array_slice($history, 0, $limit);
    }

    // Helper method untuk mendapatkan admin yang approve
    public function getApprovedByUser()
    {
        if ($this->approved_by) {
            return User::find($this->approved_by);
        }
        return null;
    }
}