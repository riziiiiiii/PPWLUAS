<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\Tool;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoanController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Get user's loans
        $activeLoans = $user->loans()
                           ->with(['tool.category', 'tool.laboratory'])
                           ->where('status', 'active')
                           ->orderBy('start_date', 'asc')
                           ->get();

        $pendingLoans = $user->loans()
                            ->with(['tool.category', 'tool.laboratory'])
                            ->where('status', 'pending')
                            ->orderBy('created_at', 'desc')
                            ->get();

        $historyLoans = $user->loans()
                            ->with(['tool.category', 'tool.laboratory'])
                            ->whereIn('status', ['completed', 'rejected', 'cancelled'])
                            ->orderBy('created_at', 'desc')
                            ->limit(10)
                            ->get();

        // Get user stats
        $totalLoans = $user->loans()->count();
        $activeCount = $activeLoans->count();
        $pendingCount = $pendingLoans->count();
        $completedCount = $user->loans()->where('status', 'completed')->count();
        $rating = $user->loans()->whereNotNull('rating')->avg('rating') ?? 0;

        // Get available tools for loan form
        $availableTools = Tool::where('is_active', true)
                            ->where('status', 'available')
                            ->orderBy('name')
                            ->get(['id', 'name', 'code', 'max_loan_days']);

        return view('pages.loan', compact(
            'activeLoans', 
            'pendingLoans', 
            'historyLoans',
            'availableTools',
            'totalLoans',
            'activeCount',
            'pendingCount',
            'completedCount',
            'rating'
        ));
    }

  public function store(Request $request)
{
    $request->validate([
        'tool_id' => 'required|exists:tools,id',
        'quantity' => 'required|integer|min:1|max:10',
        'start_date' => 'required|date|after_or_equal:today',
        'end_date' => 'required|date|after:start_date',
        'purpose' => 'required|string|min:10|max:1000',
        'supervisor' => 'nullable|string|max:255',
        'phone' => 'required|string|max:20',
        'terms' => 'required|accepted'
    ]);

    $user = Auth::user();
    $tool = Tool::findOrFail($request->tool_id);

    // Check tool availability
    if ($tool->status !== 'available') {
        return back()->with('error', 'Alat sedang tidak tersedia untuk dipinjam.');
    }

    if ($tool->stock < $request->quantity) {
        return back()->with('error', 'Stok alat tidak mencukupi. Stok tersedia: ' . $tool->stock);
    }

    // Check max loan days
    $startDate = new \DateTime($request->start_date);
    $endDate = new \DateTime($request->end_date);
    $duration = $startDate->diff($endDate)->days;

    if ($duration > $tool->max_loan_days) {
        return back()->with('error', 'Durasi peminjaman melebihi batas maksimum (' . $tool->max_loan_days . ' hari).');
    }

    if ($duration < 1) {
        return back()->with('error', 'Durasi peminjaman minimal 1 hari.');
    }

    // Calculate total cost
    $totalCost = $tool->daily_rate * $duration * $request->quantity;

    // Create loan
    $loan = Loan::create([
        'loan_code' => 'LN' . date('Ymd') . strtoupper(substr(md5(uniqid()), 0, 6)),
        'user_id' => $user->id,
        'tool_id' => $tool->id,
        'quantity' => $request->quantity,
        'start_date' => $request->start_date,
        'end_date' => $request->end_date,
        'duration_days' => $duration,
        'purpose' => $request->purpose,
        'supervisor' => $request->supervisor,
        'status' => 'pending',
        'total_cost' => $totalCost,
        'approval_history' => [[
            'action' => 'created',
            'by' => $user->id,
            'notes' => 'Peminjaman diajukan',
            'status_before' => null,
            'status_after' => 'pending',
            'timestamp' => now()->toDateTimeString()
        ]]
    ]);

    // Update user phone if provided
    if ($request->phone && $request->phone !== $user->phone) {
        $user->update(['phone' => $request->phone]);
    }

    // Create notification for user
    Notification::create([
        'user_id' => $user->id,
        'title' => 'Peminjaman Diajukan',
        'message' => "Peminjaman {$tool->name} (Kode: {$loan->loan_code}) berhasil diajukan. Menunggu persetujuan admin.",
        'type' => 'success',
        'data' => json_encode(['loan_id' => $loan->id])
    ]);

    // Notify admins
    $admins = \App\Models\User::where('role', 'admin')->where('is_active', true)->get();
    foreach ($admins as $admin) {
        Notification::create([
            'user_id' => $admin->id,
            'title' => 'Peminjaman Baru',
            'message' => "{$user->name} mengajukan peminjaman {$tool->name}",
            'type' => 'info',
            'data' => json_encode(['loan_id' => $loan->id, 'user_id' => $user->id])
        ]);
    }

    return redirect()->route('loan')
           ->with('success', 'Peminjaman berhasil diajukan. Kode peminjaman: ' . $loan->loan_code);
}

   public function cancel($id)
{
    $user = Auth::user();
    $loan = $user->loans()
                ->where('id', $id)
                ->where('status', 'pending')
                ->firstOrFail();

    // Cancel dengan riwayat
    $loan->cancel($user->id, 'Peminjaman dibatalkan oleh pengguna');

    // Create notification
    Notification::create([
        'user_id' => $user->id,
        'title' => 'Peminjaman Dibatalkan',
        'message' => "Peminjaman {$loan->tool->name} (Kode: {$loan->loan_code}) telah dibatalkan.",
        'type' => 'info',
        'data' => json_encode(['loan_id' => $loan->id])
    ]);

    return back()->with('success', 'Peminjaman berhasil dibatalkan.');
}
public function return($id)
{
    $user = Auth::user();
    $loan = $user->loans()
                ->where('id', $id)
                ->where('status', 'active')
                ->firstOrFail();

    // Return dengan riwayat
    $loan->markAsReturned($user->id);

    // Update tool stock
    $loan->tool->increment('stock', $loan->quantity);
    if ($loan->tool->stock > 0) {
        $loan->tool->update(['status' => 'available']);
    }

    // Create notification
    Notification::create([
        'user_id' => $user->id,
        'title' => 'Alat Dikembalikan',
        'message' => "Alat {$loan->tool->name} telah berhasil dikembalikan. Terima kasih!",
        'type' => 'success',
        'data' => json_encode(['loan_id' => $loan->id])
    ]);

    // Notify admin
    $admins = \App\Models\User::where('role', 'admin')->where('is_active', true)->get();
    foreach ($admins as $admin) {
        Notification::create([
            'user_id' => $admin->id,
            'title' => 'Pengembalian Alat',
            'message' => "{$user->name} telah mengembalikan {$loan->tool->name}",
            'type' => 'info',
            'data' => json_encode(['loan_id' => $loan->id])
        ]);
    }

    return back()->with('success', 'Alat berhasil dikembalikan. Terima kasih!');
}

public function getHistory($id)
{
    $user = Auth::user();
    $loan = $user->loans()->findOrFail($id);
    
    // Pastikan hanya user pemilik atau admin yang bisa melihat
    if ($loan->user_id !== $user->id && !$user->isAdmin()) {
        abort(403);
    }
    
    $history = $loan->getApprovalHistory();
    
    return response()->json([
        'success' => true,
        'history' => $history
    ]);
}
}