<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Tool;
use App\Models\Loan;
use App\Models\Category;
use App\Models\Laboratory;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    

    public function dashboard()
    {
        $stats = [
            'totalUsers' => User::count(),
            'totalTools' => Tool::count(),
            'totalLoans' => Loan::count(),
            'pendingLoans' => Loan::where('status', 'pending')->count(),
            'activeLoans' => Loan::where('status', 'active')->count(),
            'todayLoans' => Loan::whereDate('created_at', today())->count(),
            'availableTools' => Tool::where('status', 'available')->where('is_active', true)->count(),
            'borrowedTools' => Tool::where('status', 'borrowed')->where('is_active', true)->count(),
        ];

        $recentLoans = Loan::with(['user', 'tool'])
                          ->orderBy('created_at', 'desc')
                          ->limit(10)
                          ->get();

        $recentUsers = User::orderBy('created_at', 'desc')
                          ->limit(8)
                          ->get();

        // Chart data - loans per month
        $loansPerMonth = Loan::select(
            DB::raw('MONTH(created_at) as month'),
            DB::raw('COUNT(*) as count')
        )
        ->whereYear('created_at', date('Y'))
        ->groupBy('month')
        ->orderBy('month')
        ->get();

        return view('admin.dashboard', compact('stats', 'recentLoans', 'recentUsers', 'loansPerMonth'));
    }

    public function users()
    {
        $users = User::orderBy('created_at', 'desc')->paginate(20);
        return view('admin.users.index', compact('users'));
    }

   public function editUser($id)
{
    $user = User::findOrFail($id);
    return view('admin.users.edit', compact('user'));
}

    // Tambahkan method untuk update user
public function updateUser(Request $request, $id)
{
    $user = User::findOrFail($id);
    
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email,' . $id,
        'role' => 'required|in:user,admin,lab_staff',
        'is_active' => 'boolean'
    ]);

    $user->update($request->only(['name', 'email', 'role', 'is_active']));

    return redirect()->route('admin.users')->with('success', 'Data pengguna berhasil diperbarui.');
}

    public function tools()
{
    $tools = Tool::with(['category', 'laboratory'])
                ->orderBy('created_at', 'desc')
                ->paginate(20);
    $categories = Category::all();
    $laboratories = Laboratory::all();
    
    return view('admin.tools.index', compact('tools', 'categories', 'laboratories'));
}

    public function createTool()
    {
        $categories = Category::all();
        $laboratories = Laboratory::all();
        return view('admin.tools.create', compact('categories', 'laboratories'));
    }

    public function storeTool(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|unique:tools',
            'category_id' => 'required|exists:categories,id',
            'laboratory_id' => 'required|exists:laboratories,id',
            'description' => 'required|string',
            'stock' => 'required|integer|min:1',
            'max_loan_days' => 'required|integer|min:1|max:30',
            'status' => 'required|in:available,borrowed,maintenance,reserved',
            'daily_rate' => 'nullable|numeric|min:0',
            'image' => 'nullable|image|max:2048'
        ]);

        $data = $request->except('image');
        
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('tools', 'public');
            $data['image'] = $path;
        }

        Tool::create($data);

        return redirect()->route('admin.tools')
               ->with('success', 'Alat berhasil ditambahkan.');
    }

    public function editTool($id)
    {
        $tool = Tool::findOrFail($id);
        $categories = Category::all();
        $laboratories = Laboratory::all();
        
        return view('admin.tools.edit', compact('tool', 'categories', 'laboratories'));
    }

    public function updateTool(Request $request, $id)
    {
        $tool = Tool::findOrFail($id);
        
        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|unique:tools,code,' . $id,
            'category_id' => 'required|exists:categories,id',
            'laboratory_id' => 'required|exists:laboratories,id',
            'description' => 'required|string',
            'stock' => 'required|integer|min:1',
            'max_loan_days' => 'required|integer|min:1|max:30',
            'status' => 'required|in:available,borrowed,maintenance,reserved',
            'daily_rate' => 'nullable|numeric|min:0',
            'image' => 'nullable|image|max:2048',
            'is_active' => 'boolean'
        ]);

        $data = $request->except('image');
        
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('tools', 'public');
            $data['image'] = $path;
        }

        $tool->update($data);

        return back()->with('success', 'Data alat berhasil diperbarui.');
    }

    public function loans()
{
    $status = request('status');
    
    $loans = Loan::with(['user', 'tool'])
                ->when($status, function($query, $status) {
                    return $query->where('status', $status);
                })
                ->orderBy('created_at', 'desc')
                ->paginate(20);
    
    return view('admin.loans.index', compact('loans'));
}

  public function approveLoan(Request $request, $id)
{
    $request->validate([
        'approval_notes' => 'nullable|string|max:500'
    ]);

    $loan = Loan::with(['tool', 'user'])->findOrFail($id);
    
    if ($loan->tool->stock < $loan->quantity) {
        return back()->with('error', 'Stok alat tidak mencukupi.');
    }

    // Approve peminjaman dengan riwayat
    $loan->approve(auth()->id(), $request->approval_notes);

    // Buat notifikasi untuk user
    Notification::create([
        'user_id' => $loan->user_id,
        'title' => 'Peminjaman Disetujui! 🎉',
        'message' => "Peminjaman alat '{$loan->tool->name}' telah DISETUJUI. Kode: {$loan->loan_code}. Alat sudah bisa diambil.",
        'type' => 'success',
        'data' => json_encode([
            'loan_id' => $loan->id,
            'tool_name' => $loan->tool->name,
            'loan_code' => $loan->loan_code,
            'approved_at' => $loan->approved_at->format('d M Y H:i'),
            'approved_by' => auth()->user()->name
        ])
    ]);

    return back()->with('success', 'Peminjaman berhasil disetujui dan user telah diberitahu.');
}

   public function rejectLoan(Request $request, $id)
{
    $request->validate([
        'admin_notes' => 'required|string|min:10'
    ]);

    $loan = Loan::findOrFail($id);
    
    // Reject peminjaman dengan riwayat
    $loan->reject(auth()->id(), $request->admin_notes);

    // Buat notifikasi untuk user
    Notification::create([
        'user_id' => $loan->user_id,
        'title' => 'Peminjaman Ditolak',
        'message' => "Peminjaman {$loan->tool->name} ditolak. Alasan: {$request->admin_notes}",
        'type' => 'error',
        'data' => json_encode([
            'loan_id' => $loan->id,
            'tool_name' => $loan->tool->name,
            'rejection_reason' => $request->admin_notes,
            'rejected_by' => auth()->user()->name
        ])
    ]);

    return back()->with('success', 'Peminjaman berhasil ditolak.');
}

// Di AdminController.php
public function getLoanHistory($id)
{
    $loan = Loan::findOrFail($id);
    
    // Get approval history from JSON column
    $history = $loan->approval_history ?? [];
    
    // Sort by timestamp (newest first)
    usort($history, function($a, $b) {
        return strtotime($b['timestamp'] ?? '') <=> strtotime($a['timestamp'] ?? '');
    });
    
    return response()->json([
        'success' => true,
        'loan_code' => $loan->loan_code,
        'history' => $history
    ]);
}

public function getUserName($id)
{
    $user = User::find($id);
    
    return response()->json([
        'success' => true,
        'name' => $user ? $user->name : 'System'
    ]);
}
}