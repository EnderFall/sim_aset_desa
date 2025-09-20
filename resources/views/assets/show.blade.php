@extends('layouts.app')

@section('title', 'Detail Aset - SIM Aset Desa')
@section('page-title', 'Detail Aset')

@section('page-actions')
    <a href="{{ route('assets.index') }}" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left me-2"></i>
        Kembali
    </a>
    @if(auth()->user()->hasPermission('asset.update'))
    <a href="{{ route('assets.edit', $asset) }}" class="btn btn-warning">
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
                <h6 class="m-0 font-weight-bold text-primary">Informasi Aset</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <th width="40%">Nama Aset:</th>
                                <td>{{ $asset->name }}</td>
                            </tr>
                            <tr>
                                <th>Kode Aset:</th>
                                <td><span class="badge bg-primary">{{ $asset->asset_code }}</span></td>
                            </tr>
                            <tr>
                                <th>Kategori:</th>
                                <td>{{ $asset->category->name }}</td>
                            </tr>
                            <tr>
                                <th>Brand:</th>
                                <td>{{ $asset->brand ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Model:</th>
                                <td>{{ $asset->model ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Serial Number:</th>
                                <td>{{ $asset->serial_number ?? '-' }}</td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <th width="40%">Kondisi:</th>
                                <td>
                                    <span class="badge {{ $asset->condition == 'baik' ? 'bg-success' : ($asset->condition == 'rusak' ? 'bg-warning' : 'bg-danger') }}">
                                        {{ ucfirst($asset->condition) }}
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <th>Lokasi:</th>
                                <td>{{ $asset->location ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Harga Beli:</th>
                                <td>
                                    @if($asset->purchase_price)
                                        Rp {{ number_format($asset->purchase_price, 0, ',', '.') }}
                                    @else
                                        -
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th>Tanggal Beli:</th>
                                <td>{{ $asset->purchase_date ? $asset->purchase_date->format('d/m/Y') : '-' }}</td>
                            </tr>
                            <tr>
                                <th>Supplier:</th>
                                <td>{{ $asset->supplier ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Status:</th>
                                <td>
                                    <span class="badge {{ $asset->is_active ? 'bg-success' : 'bg-secondary' }}">
                                        {{ $asset->is_active ? 'Aktif' : 'Tidak Aktif' }}
                                    </span>
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
                
                @if($asset->description)
                <div class="row">
                    <div class="col-12">
                        <h6>Deskripsi:</h6>
                        <p>{{ $asset->description }}</p>
                    </div>
                </div>
                @endif
                
                @if($asset->notes)
                <div class="row">
                    <div class="col-12">
                        <h6>Catatan:</h6>
                        <p>{{ $asset->notes }}</p>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">Statistik</h6>
            </div>
            <div class="card-body">
                <div class="text-center">
                    <h4 class="text-primary">{{ $asset->transactions->count() }}</h4>
                    <p class="text-muted">Total Transaksi</p>
                </div>
                <hr>
                <div class="row text-center">
                    <div class="col-6">
                        <h5 class="text-success">{{ $asset->transactions->where('type', 'masuk')->count() }}</h5>
                        <small class="text-muted">Masuk</small>
                    </div>
                    <div class="col-6">
                        <h5 class="text-warning">{{ $asset->transactions->where('type', 'keluar')->count() }}</h5>
                        <small class="text-muted">Keluar</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Transaksi Terkait -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">Riwayat Transaksi</h6>
            </div>
            <div class="card-body">
                @if($asset->transactions->count() > 0)
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Kode Transaksi</th>
                                <th>Jenis</th>
                                <th>Jumlah</th>
                                <th>Harga Satuan</th>
                                <th>Total Harga</th>
                                <th>Departemen</th>
                                <th>Status</th>
                                <th>Tanggal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($asset->transactions as $transaction)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    <span class="badge bg-primary">{{ $transaction->transaction_code }}</span>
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
                                        -
                                    @endif
                                </td>
                                <td>
                                    @if($transaction->total_price)
                                        Rp {{ number_format($transaction->total_price, 0, ',', '.') }}
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>{{ $transaction->department->name ?? '-' }}</td>
                                <td>
                                    <span class="badge {{ $transaction->status == 'approved' ? 'bg-success' : ($transaction->status == 'rejected' ? 'bg-danger' : 'bg-warning') }}">
                                        {{ ucfirst($transaction->status) }}
                                    </span>
                                </td>
                                <td>{{ $transaction->created_at->format('d/m/Y H:i') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="text-center py-4">
                    <i class="fas fa-exchange-alt fa-3x text-muted mb-3"></i>
                    <p class="text-muted">Belum ada transaksi untuk aset ini</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
