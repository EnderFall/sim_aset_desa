<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Asset;
use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TransactionController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Transaction::with(['asset', 'user', 'department', 'approver']);
        
        // Filter berdasarkan pencarian
        if ($request->has('search') && $request->search) {
            $query->where(function($q) use ($request) {
                $q->where('transaction_code', 'like', '%' . $request->search . '%')
                  ->orWhereHas('asset', function($assetQuery) use ($request) {
                      $assetQuery->where('name', 'like', '%' . $request->search . '%');
                  });
            });
        }
        
        // Filter berdasarkan jenis transaksi
        if ($request->has('type') && $request->type) {
            $query->where('type', $request->type);
        }
        
        // Filter berdasarkan status
        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }
        
        // Filter berdasarkan tanggal
        if ($request->has('date_from') && $request->date_from) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        
        if ($request->has('date_to') && $request->date_to) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }
        
        $transactions = $query->latest()->paginate(15);
        
        return view('transactions.index', compact('transactions'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $assets = Asset::where('is_active', true)->with('category')->get();
        $departments = Department::where('is_active', true)->get();
        
        return view('transactions.create', compact('assets', 'departments'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'type' => 'required|in:masuk,keluar',
            'asset_id' => 'required|exists:assets,id',
            'quantity' => 'required|integer|min:1',
            'unit_price' => 'nullable|numeric|min:0',
            'department_id' => 'nullable|exists:departments,id',
            'notes' => 'nullable|string'
        ]);

        // Generate transaction code
        $count = Transaction::count() + 1;
        $transactionCode = 'TRX-' . str_pad($count, 6, '0', STR_PAD_LEFT);

        $transaction = Transaction::create([
            'transaction_code' => $transactionCode,
            'type' => $request->type,
            'asset_id' => $request->asset_id,
            'quantity' => $request->quantity,
            'unit_price' => $request->unit_price,
            'total_price' => $request->unit_price ? $request->unit_price * $request->quantity : null,
            'department_id' => $request->department_id,
            'user_id' => auth()->id(),
            'notes' => $request->notes,
        ]);

        return redirect()->route('transactions.index')->with('success', 'Transaksi berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(Transaction $transaction)
    {
        $transaction->load(['asset.category', 'user', 'department', 'approver', 'dispositions.department']);
        
        return view('transactions.show', compact('transaction'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Transaction $transaction)
    {
        $assets = Asset::where('is_active', true)->with('category')->get();
        $departments = Department::where('is_active', true)->get();
        
        return view('transactions.edit', compact('transaction', 'assets', 'departments'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Transaction $transaction)
    {
        $request->validate([
            'type' => 'required|in:masuk,keluar',
            'asset_id' => 'required|exists:assets,id',
            'quantity' => 'required|integer|min:1',
            'unit_price' => 'nullable|numeric|min:0',
            'department_id' => 'nullable|exists:departments,id',
            'notes' => 'nullable|string'
        ]);

        $transaction->update([
            'type' => $request->type,
            'asset_id' => $request->asset_id,
            'quantity' => $request->quantity,
            'unit_price' => $request->unit_price,
            'total_price' => $request->unit_price ? $request->unit_price * $request->quantity : null,
            'department_id' => $request->department_id,
            'notes' => $request->notes,
        ]);

        return redirect()->route('transactions.index')->with('success', 'Transaksi berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Transaction $transaction)
    {
        $transaction->delete();
        return redirect()->route('transactions.index')->with('success', 'Transaksi berhasil dihapus');
    }

    /**
     * Approve transaction
     */
    public function approve(Transaction $transaction)
    {
        $transaction->update([
            'status' => 'approved',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Transaksi berhasil disetujui');
    }

    /**
     * Reject transaction
     */
    public function reject(Transaction $transaction)
    {
        $transaction->update([
            'status' => 'rejected',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Transaksi berhasil ditolak');
    }

    /**
     * Restore the specified resource from storage.
     */
    public function restore($id)
    {
        $transaction = Transaction::withTrashed()->findOrFail($id);
        $transaction->restore();
        
        return redirect()->route('transactions.index')->with('success', 'Transaksi berhasil dipulihkan');
    }
}
