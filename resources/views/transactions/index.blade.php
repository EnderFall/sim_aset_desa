@extends('layouts.app')

@section('title', 'Transaksi Aset - SIM Aset Desa')
@section('page-title', 'Transaksi Aset')

@section('page-actions')
    @if(auth()->user()->hasPermission('transaction.create'))
    <a href="{{ route('transactions.create') }}" class="btn btn-primary">
        <i class="fas fa-plus me-2"></i>
        Tambah Transaksi
    </a>
    @endif
@endsection

@section('content')
<!-- Filter Form -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('transactions.index') }}" class="row g-3">
            <div class="col-md-3">
                <label for="search" class="form-label">Pencarian</label>
                <input type="text" class="form-control" id="search" name="search" 
                       value="{{ request('search') }}" placeholder="Cari kode transaksi atau nama aset...">
            </div>
            <div class="col-md-2">
                <label for="type" class="form-label">Jenis</label>
                <select class="form-select" id="type" name="type">
                    <option value="">Semua Jenis</option>
                    <option value="masuk" {{ request('type') == 'masuk' ? 'selected' : '' }}>Masuk</option>
                    <option value="keluar" {{ request('type') == 'keluar' ? 'selected' : '' }}>Keluar</option>
                </select>
            </div>
            <div class="col-md-2">
                <label for="status" class="form-label">Status</label>
                <select class="form-select" id="status" name="status">
                    <option value="">Semua Status</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Approved</option>
                    <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                </select>
            </div>
            <div class="col-md-2">
                <label for="date_from" class="form-label">Dari Tanggal</label>
                <input type="date" class="form-control" id="date_from" name="date_from" 
                       value="{{ request('date_from') }}">
            </div>
            <div class="col-md-2">
                <label for="date_to" class="form-label">Sampai Tanggal</label>
                <input type="date" class="form-control" id="date_to" name="date_to" 
                       value="{{ request('date_to') }}">
            </div>
            <div class="col-md-1">
                <label class="form-label">&nbsp;</label>
                <div class="d-grid">
                    <button type="submit" class="btn btn-outline-primary">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Transactions Table -->
<div class="card">
    <div class="card-header">
        <h6 class="m-0 font-weight-bold text-primary">Daftar Transaksi</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Kode Transaksi</th>
                        <th>Aset</th>
                        <th>Jenis</th>
                        <th>Jumlah</th>
                        <th>Harga Satuan</th>
                        <th>Total Harga</th>
                        <th>Departemen</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transactions as $transaction)
                    <tr>
                        <td>{{ $transactions->firstItem() + $loop->index }}</td>
                        <td>
                            <span class="badge bg-primary">{{ $transaction->transaction_code }}</span>
                        </td>
                        <td>
                            <strong>{{ $transaction->asset->name }}</strong>
                            <br><small class="text-muted">{{ $transaction->asset->asset_code }}</small>
                        </td>
                        <td>
                            <span class="badge {{ $transaction->type == 'masuk' ? 'bg-success' : 'bg-warning' }}">
                                {{ ucfirst($transaction->type) }}
                            </span>
                        </td>
                        <td>{{ $transaction->quantity }}</td>
                        <td>
                            @if($transaction->unit_price)
                                Rp {{ number_format($transaction->unit_price, 0, ',', '.') }}
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            @if($transaction->total_price)
                                Rp {{ number_format($transaction->total_price, 0, ',', '.') }}
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>{{ $transaction->department->name ?? '-' }}</td>
                        <td>
                            <span class="badge {{ $transaction->status == 'approved' ? 'bg-success' : ($transaction->status == 'rejected' ? 'bg-danger' : 'bg-warning') }}">
                                {{ ucfirst($transaction->status) }}
                            </span>
                        </td>
                        <td>{{ $transaction->created_at->format('d/m/Y H:i') }}</td>
                        <td>
                            <div class="btn-group" role="group">
                                <a href="{{ route('transactions.show', $transaction) }}" class="btn btn-sm btn-outline-info" title="Lihat Detail">
                                    <i class="fas fa-eye"></i>
                                </a>
                                @if(auth()->user()->hasPermission('transaction.update') && $transaction->status == 'pending')
                                <a href="{{ route('transactions.edit', $transaction) }}" class="btn btn-sm btn-outline-warning" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                @endif
                                @if(auth()->user()->hasPermission('transaction.approve') && $transaction->status == 'pending')
                                <form method="POST" action="{{ route('transactions.approve', $transaction) }}" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menyetujui transaksi ini?')">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-success" title="Setujui">
                                        <i class="fas fa-check me-1"></i>Approve
                                    </button>
                                </form>
                                <form method="POST" action="{{ route('transactions.reject', $transaction) }}" class="d-inline ms-1" onsubmit="return confirm('Apakah Anda yakin ingin menolak transaksi ini?')">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-danger" title="Tolak">
                                        <i class="fas fa-times me-1"></i>Reject
                                    </button>
                                </form>
                                @endif
                                @if(auth()->user()->hasPermission('transaction.delete'))
                                <form method="POST" action="{{ route('transactions.destroy', $transaction) }}" class="d-inline" 
                                      onsubmit="return confirm('Apakah Anda yakin ingin menghapus transaksi ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="11" class="text-center py-4">
                            <i class="fas fa-exchange-alt fa-3x text-muted mb-3"></i>
                            <p class="text-muted">Tidak ada transaksi ditemukan</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        @if($transactions->hasPages())
        <div class="d-flex justify-content-between align-items-center mt-3">
            <div>
                <p class="text-muted mb-0">
                    Menampilkan {{ $transactions->firstItem() }} sampai {{ $transactions->lastItem() }} 
                    dari {{ $transactions->total() }} data
                </p>
            </div>
            <div>
                {{ $transactions->links() }}
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
