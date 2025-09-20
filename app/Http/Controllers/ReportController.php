<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\Transaction;
use App\Models\Disposition;
use App\Models\Department;
use App\Models\AssetCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        return view('reports.index');
    }

    public function transactions(Request $request)
    {
        $query = Transaction::with(['asset.category', 'user', 'department']);
        
        // Filter berdasarkan tanggal
        if ($request->has('date_from') && $request->date_from) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        
        if ($request->has('date_to') && $request->date_to) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }
        
        // Filter berdasarkan jenis
        if ($request->has('type') && $request->type) {
            $query->where('type', $request->type);
        }
        
        $transactions = $query->latest()->get();
        
        // Chart data
        $monthlyData = Transaction::select(
                DB::raw('MONTH(created_at) as month'),
                DB::raw('COUNT(*) as count'),
                'type'
            )
            ->whereYear('created_at', $request->year ?? date('Y'))
            ->groupBy('month', 'type')
            ->get();
            
        $categoryData = Transaction::with('asset.category')
            ->select('assets.category_id', DB::raw('COUNT(*) as count'))
            ->join('assets', 'transactions.asset_id', '=', 'assets.id')
            ->groupBy('assets.category_id')
            ->get();
        
        $departments = Department::where('is_active', true)->get();
        $categories = AssetCategory::where('is_active', true)->get();
        
        return view('reports.transactions', compact(
            'transactions', 
            'monthlyData', 
            'categoryData', 
            'departments', 
            'categories'
        ));
    }

    public function assets(Request $request)
    {
        $query = Asset::with('category');
        
        // Filter berdasarkan kategori
        if ($request->has('category_id') && $request->category_id) {
            $query->where('category_id', $request->category_id);
        }
        
        // Filter berdasarkan kondisi
        if ($request->has('condition') && $request->condition) {
            $query->where('condition', $request->condition);
        }
        
        $assets = $query->get();
        
        // Chart data
        $conditionData = Asset::select('condition', DB::raw('COUNT(*) as count'))
            ->groupBy('condition')
            ->get();
            
        $categoryData = Asset::with('category')
            ->select('category_id', DB::raw('COUNT(*) as count'))
            ->groupBy('category_id')
            ->get();
            
        $monthlyPurchase = Asset::select(
                DB::raw('MONTH(purchase_date) as month'),
                DB::raw('COUNT(*) as count')
            )
            ->whereYear('purchase_date', $request->year ?? date('Y'))
            ->whereNotNull('purchase_date')
            ->groupBy('month')
            ->get();
        
        $categories = AssetCategory::where('is_active', true)->get();
        
        return view('reports.assets', compact(
            'assets', 
            'conditionData', 
            'categoryData', 
            'monthlyPurchase', 
            'categories'
        ));
    }

    public function dispositions(Request $request)
    {
        $query = Disposition::with(['transaction.asset.category', 'department', 'creator']);
        
        // Filter berdasarkan tanggal
        if ($request->has('date_from') && $request->date_from) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        
        if ($request->has('date_to') && $request->date_to) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }
        
        // Filter berdasarkan status
        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }
        
        // Filter berdasarkan departemen
        if ($request->has('department_id') && $request->department_id) {
            $query->where('department_id', $request->department_id);
        }
        
        $dispositions = $query->latest()->get();
        
        // Chart data
        $statusData = Disposition::select('status', DB::raw('COUNT(*) as count'))
            ->groupBy('status')
            ->get();
            
        $departmentData = Disposition::with('department')
            ->select('department_id', DB::raw('COUNT(*) as count'))
            ->groupBy('department_id')
            ->get();
            
        $monthlyData = Disposition::select(
                DB::raw('MONTH(created_at) as month'),
                DB::raw('COUNT(*) as count')
            )
            ->whereYear('created_at', $request->year ?? date('Y'))
            ->groupBy('month')
            ->get();
        
        $departments = Department::where('is_active', true)->get();
        
        return view('reports.dispositions', compact(
            'dispositions', 
            'statusData', 
            'departmentData', 
            'monthlyData', 
            'departments'
        ));
    }
}
