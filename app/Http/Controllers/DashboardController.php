<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\Transaction;
use App\Models\Disposition;
use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        // Statistik umum
        $totalAssets = Asset::count();
        $totalTransactions = Transaction::count();
        $totalDispositions = Disposition::count();
        $totalDepartments = Department::count();
        
        // Statistik berdasarkan role
        if ($user->hasRole('superadmin') || $user->hasRole('admin')) {
            $recentTransactions = Transaction::with(['asset', 'user', 'department'])
                ->latest()
                ->limit(10)
                ->get();
                
            $recentDispositions = Disposition::with(['transaction.asset', 'department', 'creator'])
                ->latest()
                ->limit(10)
                ->get();
        } else {
            $recentTransactions = Transaction::with(['asset', 'user', 'department'])
                ->where('user_id', $user->id)
                ->latest()
                ->limit(10)
                ->get();
                
            $recentDispositions = Disposition::with(['transaction.asset', 'department', 'creator'])
                ->where('created_by', $user->id)
                ->latest()
                ->limit(10)
                ->get();
        }
        
        // Chart data untuk transaksi bulanan
        $monthlyTransactions = Transaction::select(
                DB::raw('MONTH(created_at) as month'),
                DB::raw('COUNT(*) as count'),
                'type'
            )
            ->whereYear('created_at', date('Y'))
            ->groupBy('month', 'type')
            ->get();
            
        // Chart data untuk aset per kategori
        $assetsByCategory = Asset::with('category')
            ->select('category_id', DB::raw('COUNT(*) as count'))
            ->groupBy('category_id')
            ->get();
        
        return view('dashboard', compact(
            'totalAssets',
            'totalTransactions', 
            'totalDispositions',
            'totalDepartments',
            'recentTransactions',
            'recentDispositions',
            'monthlyTransactions',
            'assetsByCategory'
        ));
    }
}
