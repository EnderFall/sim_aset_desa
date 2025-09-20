<?php

namespace App\Http\Controllers;

use App\Models\Disposition;
use App\Models\Transaction;
use App\Models\Department;
use Illuminate\Http\Request;

class DispositionController extends Controller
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
        $query = Disposition::with(['transaction.asset', 'department', 'creator', 'approver']);
        
        // Filter berdasarkan pencarian
        if ($request->has('search') && $request->search) {
            $query->where(function($q) use ($request) {
                $q->where('recipient_name', 'like', '%' . $request->search . '%')
                  ->orWhereHas('transaction.asset', function($assetQuery) use ($request) {
                      $assetQuery->where('name', 'like', '%' . $request->search . '%');
                  });
            });
        }
        
        // Filter berdasarkan status
        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }
        
        // Filter berdasarkan departemen
        if ($request->has('department_id') && $request->department_id) {
            $query->where('department_id', $request->department_id);
        }
        
        // Filter berdasarkan tanggal
        if ($request->has('date_from') && $request->date_from) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        
        if ($request->has('date_to') && $request->date_to) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }
        
        $dispositions = $query->latest()->paginate(15);
        $departments = Department::where('is_active', true)->get();
        
        return view('dispositions.index', compact('dispositions', 'departments'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $transactions = Transaction::where('status', 'approved')
            ->where('type', 'keluar')
            ->with('asset')
            ->get();
        $departments = Department::where('is_active', true)->get();
        
        return view('dispositions.create', compact('transactions', 'departments'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'transaction_id' => 'required|exists:transactions,id',
            'department_id' => 'required|exists:departments,id',
            'recipient_name' => 'required|string|max:255',
            'recipient_position' => 'nullable|string|max:255',
            'purpose' => 'required|string',
            'disposition_date' => 'required|date',
            'notes' => 'nullable|string'
        ]);

        $disposition = Disposition::create([
            'transaction_id' => $request->transaction_id,
            'department_id' => $request->department_id,
            'recipient_name' => $request->recipient_name,
            'recipient_position' => $request->recipient_position,
            'purpose' => $request->purpose,
            'disposition_date' => $request->disposition_date,
            'notes' => $request->notes,
            'created_by' => auth()->id(),
        ]);

        return redirect()->route('dispositions.index')->with('success', 'Disposisi berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(Disposition $disposition)
    {
        $disposition->load(['transaction.asset.category', 'department', 'creator', 'approver']);
        
        return view('dispositions.show', compact('disposition'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Disposition $disposition)
    {
        $transactions = Transaction::where('status', 'approved')
            ->where('type', 'keluar')
            ->with('asset')
            ->get();
        $departments = Department::where('is_active', true)->get();
        
        return view('dispositions.edit', compact('disposition', 'transactions', 'departments'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Disposition $disposition)
    {
        $request->validate([
            'transaction_id' => 'required|exists:transactions,id',
            'department_id' => 'required|exists:departments,id',
            'recipient_name' => 'required|string|max:255',
            'recipient_position' => 'nullable|string|max:255',
            'purpose' => 'required|string',
            'disposition_date' => 'required|date',
            'notes' => 'nullable|string'
        ]);

        $disposition->update($request->all());

        return redirect()->route('dispositions.index')->with('success', 'Disposisi berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Disposition $disposition)
    {
        $disposition->delete();
        return redirect()->route('dispositions.index')->with('success', 'Disposisi berhasil dihapus');
    }

    /**
     * Approve disposition
     */
    public function approve(Disposition $disposition)
    {
        $disposition->update([
            'status' => 'approved',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Disposisi berhasil disetujui');
    }

    /**
     * Reject disposition
     */
    public function reject(Disposition $disposition)
    {
        $disposition->update([
            'status' => 'rejected',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Disposisi berhasil ditolak');
    }

    /**
     * Restore the specified resource from storage.
     */
    public function restore($id)
    {
        $disposition = Disposition::withTrashed()->findOrFail($id);
        $disposition->restore();
        
        return redirect()->route('dispositions.index')->with('success', 'Disposisi berhasil dipulihkan');
    }
}
