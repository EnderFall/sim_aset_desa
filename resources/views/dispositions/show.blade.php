@extends('layouts.app')

@section('title', 'Detail Disposisi - SIM Aset Desa')
@section('page-title', 'Detail Disposisi')

@section('page-actions')
    <a href="{{ route('dispositions.index') }}" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left me-2"></i>
        Kembali
    </a>
    @if(auth()->user()->hasPermission('disposition.update') && $disposition->status == 'pending')
    <a href="{{ route('dispositions.edit', $disposition) }}" class="btn btn-warning">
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
                <h6 class="m-0 font-weight-bold text-primary">Informasi Disposisi</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <th width="40%">Aset:</th>
                                <td>
                                    <strong>{{ $disposition->transaction->asset->name }}</strong>
                                    <br><small class="text-muted">{{ $disposition->transaction->asset->asset_code }} - {{ $disposition->transaction->asset->category->name }}</small>
                                </td>
                            </tr>
                            <tr>
                                <th>Kode Transaksi:</th>
                                <td><span class="badge bg-primary">{{ $disposition->transaction->transaction_code }}</span></td>
                            </tr>
                            <tr>
                                <th>Penerima:</th>
                                <td>
                                    <strong>{{ $disposition->recipient_name }}</strong>
                                    @if($disposition->recipient_position)
                                        <br><small class="text-muted">{{ $disposition->recipient_position }}</small>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th>Departemen:</th>
                                <td>{{ $disposition->department->name }}</td>
                            </tr>
                            <tr>
                                <th>Tanggal Disposisi:</th>
                                <td>{{ $disposition->disposition_date->format('d/m/Y') }}</td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <th width="40%">Status:</th>
                                <td>
                                    <span class="badge {{ $disposition->status == 'approved' ? 'bg-success' : ($disposition->status == 'rejected' ? 'bg-danger' : 'bg-warning') }}">
                                        {{ ucfirst($disposition->status) }}
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <th>Dibuat Oleh:</th>
                                <td>{{ $disposition->creator->name }}</td>
                            </tr>
                            <tr>
                                <th>Tanggal Dibuat:</th>
                                <td>{{ $disposition->created_at->format('d/m/Y H:i') }}</td>
                            </tr>
                            @if($disposition->approved_by)
                            <tr>
                                <th>Disetujui Oleh:</th>
                                <td>{{ $disposition->approver->name }}</td>
                            </tr>
                            <tr>
                                <th>Tanggal Disetujui:</th>
                                <td>{{ $disposition->approved_at->format('d/m/Y H:i') }}</td>
                            </tr>
                            @endif
                        </table>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-12">
                        <h6>Tujuan Penggunaan:</h6>
                        <p>{{ $disposition->purpose }}</p>
                    </div>
                </div>
                
                @if($disposition->notes)
                <div class="row">
                    <div class="col-12">
                        <h6>Catatan:</h6>
                        <p>{{ $disposition->notes }}</p>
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
                @if(auth()->user()->hasPermission('disposition.approve') && $disposition->status == 'pending')
                <div class="d-grid gap-2">
                    <form method="POST" action="{{ route('dispositions.approve', $disposition) }}">
                        @csrf
                        <button type="submit" class="btn btn-success w-100" 
                                onclick="return confirm('Apakah Anda yakin ingin menyetujui disposisi ini?')">
                            <i class="fas fa-check me-2"></i>
                            Setujui Disposisi
                        </button>
                    </form>
                    <form method="POST" action="{{ route('dispositions.reject', $disposition) }}">
                        @csrf
                        <button type="submit" class="btn btn-danger w-100" 
                                onclick="return confirm('Apakah Anda yakin ingin menolak disposisi ini?')">
                            <i class="fas fa-times me-2"></i>
                            Tolak Disposisi
                        </button>
                    </form>
                </div>
                @else
                <div class="text-center">
                    <i class="fas fa-info-circle fa-2x text-muted mb-3"></i>
                    <p class="text-muted">
                        @if($disposition->status == 'approved')
                            Disposisi sudah disetujui
                        @elseif($disposition->status == 'rejected')
                            Disposisi sudah ditolak
                        @else
                            Menunggu persetujuan
                        @endif
                    </p>
                </div>
                @endif
            </div>
        </div>
        
        <!-- Informasi Aset -->
        <div class="card mt-3">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">Informasi Aset</h6>
            </div>
            <div class="card-body">
                <table class="table table-sm table-borderless">
                    <tr>
                        <th>Brand:</th>
                        <td>{{ $disposition->transaction->asset->brand ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Model:</th>
                        <td>{{ $disposition->transaction->asset->model ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Serial Number:</th>
                        <td>{{ $disposition->transaction->asset->serial_number ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Kondisi:</th>
                        <td>
                            <span class="badge {{ $disposition->transaction->asset->condition == 'baik' ? 'bg-success' : ($disposition->transaction->asset->condition == 'rusak' ? 'bg-warning' : 'bg-danger') }}">
                                {{ ucfirst($disposition->transaction->asset->condition) }}
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <th>Lokasi:</th>
                        <td>{{ $disposition->transaction->asset->location ?? '-' }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
