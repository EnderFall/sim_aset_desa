@extends('layouts.app')

@section('title', 'Detail Transaksi - SIM Aset Desa')
@section('page-title', 'Detail Transaksi')

@section('page-actions')
    <a href="{{ route('transactions.index') }}" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left me-2"></i>
        Kembali
    </a>
    @if(auth()->user()->hasPermission('transaction.update') && $transaction->status == 'pending')
    <a href="{{ route('transactions.edit', $transaction) }}" class="btn btn-warning">
        <i class="fas fa-edit me-2"></i>
        Edit
    </a>
    @endif
@endsection

@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">Informasi Transaksi</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <th width="40%">Kode Transaksi:</th>
                                <td><span class="badge bg-primary">{{ $transaction->transaction_code }}</span></td>
                            </tr>
                            <tr>
                                <th>Jenis Transaksi:</th>
                                <td>
                                    <span class="badge {{ $transaction->type == 'masuk' ? 'bg-success' : 'bg-warning' }}">
                                        {{ ucfirst($transaction->type) }}
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <th>Aset:</th>
                                <td>
                                    <strong>{{ $transaction->asset->name }}</strong>
                                    <br><small class="text-muted">{{ $transaction->asset->asset_code }} - {{ $transaction->asset->category->name }}</small>
                                </td>
                            </tr>
                            <tr>
                                <th>Jumlah:</th>
                                <td>{{ $transaction->quantity }}</td>
                            </tr>
                            <tr>
                                <th>Harga Satuan:</th>
                                <td>
                                    @if($transaction->unit_price)
                                        Rp {{ number_format($transaction->unit_price, 0, ',', '.') }}
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <th width="40%">Total Harga:</th>
                                <td>
                                    @if($transaction->total_price)
                                        <strong>Rp {{ number_format($transaction->total_price, 0, ',', '.') }}</strong>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th>Departemen:</th>
                                <td>{{ $transaction->department->name ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Status:</th>
                                <td>
                                    <span class="badge {{ $transaction->status == 'approved' ? 'bg-success' : ($transaction->status == 'rejected' ? 'bg-danger' : 'bg-warning') }}">
                                        {{ ucfirst($transaction->status) }}
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <th>Dibuat Oleh:</th>
                                <td>{{ $transaction->user->name }}</td>
                            </tr>
                            <tr>
                                <th>Tanggal Dibuat:</th>
                                <td>{{ $transaction->created_at->format('d/m/Y H:i') }}</td>
                            </tr>
                            @if($transaction->approved_by)
                            <tr>
                                <th>Disetujui Oleh:</th>
                                <td>{{ $transaction->approver->name }}</td>
                            </tr>
                            <tr>
                                <th>Tanggal Disetujui:</th>
                                <td>{{ $transaction->approved_at->format('d/m/Y H:i') }}</td>
                            </tr>
                            @endif
                        </table>
                    </div>
                </div>
                
                @if($transaction->notes)
                <div class="row">
                    <div class="col-12">
                        <h6>Catatan:</h6>
                        <p>{{ $transaction->notes }}</p>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">Aksi</h6>
            </div>
            <div class="card-body">
                @if(auth()->user()->hasPermission('transaction.approve') && $transaction->status == 'pending')
                <div class="d-grid gap-2">
                    <form method="POST" action="{{ route('transactions.approve', $transaction) }}">
                        @csrf
                        <button type="submit" class="btn btn-success w-100" 
                                onclick="return confirm('Apakah Anda yakin ingin menyetujui transaksi ini?')">
                            <i class="fas fa-check me-2"></i>
                            Setujui Transaksi
                        </button>
                    </form>
                    <form method="POST" action="{{ route('transactions.reject', $transaction) }}">
                        @csrf
                        <button type="submit" class="btn btn-danger w-100" 
                                onclick="return confirm('Apakah Anda yakin ingin menolak transaksi ini?')">
                            <i class="fas fa-times me-2"></i>
                            Tolak Transaksi
                        </button>
                    </form>
                </div>
                @else
                <div class="text-center">
                    <i class="fas fa-info-circle fa-2x text-muted mb-3"></i>
                    <p class="text-muted">
                        @if($transaction->status == 'approved')
                            Transaksi sudah disetujui
                        @elseif($transaction->status == 'rejected')
                            Transaksi sudah ditolak
                        @else
                            Menunggu persetujuan
                        @endif
                    </p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Disposisi Terkait -->
@if($transaction->dispositions->count() > 0)
<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">Disposisi Terkait</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Penerima</th>
                                <th>Departemen</th>
                                <th>Tujuan</th>
                                <th>Tanggal Disposisi</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($transaction->dispositions as $disposition)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    <strong>{{ $disposition->recipient_name }}</strong>
                                    @if($disposition->recipient_position)
                                        <br><small class="text-muted">{{ $disposition->recipient_position }}</small>
                                    @endif
                                </td>
                                <td>{{ $disposition->department->name }}</td>
                                <td>
                                    <span class="text-truncate d-inline-block" style="max-width: 200px;" 
                                          title="{{ $disposition->purpose }}">
                                        {{ Str::limit($disposition->purpose, 50) }}
                                    </span>
                                </td>
                                <td>{{ $disposition->disposition_date->format('d/m/Y') }}</td>
                                <td>
                                    <span class="badge {{ $disposition->status == 'approved' ? 'bg-success' : ($disposition->status == 'rejected' ? 'bg-danger' : 'bg-warning') }}">
                                        {{ ucfirst($disposition->status) }}
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('dispositions.show', $disposition) }}" class="btn btn-sm btn-outline-info" title="Lihat Detail">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endif
@endsection
