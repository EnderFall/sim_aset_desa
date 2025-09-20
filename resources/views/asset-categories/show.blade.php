@extends('layouts.app')

@section('title', 'Detail Kategori Aset - SIM Aset Desa')
@section('page-title', 'Detail Kategori Aset')

@section('page-actions')
    <a href="{{ route('asset-categories.index') }}" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left me-2"></i>
        Kembali
    </a>
    @if(auth()->user()->hasPermission('category.update'))
    <a href="{{ route('asset-categories.edit', $assetCategory) }}" class="btn btn-warning">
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
                <h6 class="m-0 font-weight-bold text-primary">Informasi Kategori</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <th width="40%">Nama Kategori:</th>
                                <td><strong>{{ $assetCategory->name }}</strong></td>
                            </tr>
                            <tr>
                                <th>Kode:</th>
                                <td><span class="badge bg-primary">{{ $assetCategory->code }}</span></td>
                            </tr>
                            <tr>
                                <th>Status:</th>
                                <td>
                                    <span class="badge {{ $assetCategory->is_active ? 'bg-success' : 'bg-secondary' }}">
                                        {{ $assetCategory->is_active ? 'Aktif' : 'Tidak Aktif' }}
                                    </span>
                                </td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <th width="40%">Jumlah Aset:</th>
                                <td><span class="badge bg-info">{{ $assetCategory->assets->count() }} aset</span></td>
                            </tr>
                            <tr>
                                <th>Dibuat:</th>
                                <td>{{ $assetCategory->created_at->format('d/m/Y H:i') }}</td>
                            </tr>
                            <tr>
                                <th>Diperbarui:</th>
                                <td>{{ $assetCategory->updated_at->format('d/m/Y H:i') }}</td>
                            </tr>
                        </table>
                    </div>
                </div>
                
                @if($assetCategory->description)
                <div class="row">
                    <div class="col-12">
                        <h6>Deskripsi:</h6>
                        <p>{{ $assetCategory->description }}</p>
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
                    <h4 class="text-primary">{{ $assetCategory->assets->count() }}</h4>
                    <p class="text-muted">Total Aset</p>
                </div>
                <hr>
                <div class="row text-center">
                    <div class="col-4">
                        <h5 class="text-success">{{ $assetCategory->assets->where('condition', 'baik')->count() }}</h5>
                        <small class="text-muted">Baik</small>
                    </div>
                    <div class="col-4">
                        <h5 class="text-warning">{{ $assetCategory->assets->where('condition', 'rusak')->count() }}</h5>
                        <small class="text-muted">Rusak</small>
                    </div>
                    <div class="col-4">
                        <h5 class="text-danger">{{ $assetCategory->assets->where('condition', 'hilang')->count() }}</h5>
                        <small class="text-muted">Hilang</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Aset dalam Kategori -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">Aset dalam Kategori ini</h6>
            </div>
            <div class="card-body">
                @if($assetCategory->assets->count() > 0)
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Kode Aset</th>
                                <th>Nama Aset</th>
                                <th>Brand/Model</th>
                                <th>Kondisi</th>
                                <th>Lokasi</th>
                                <th>Harga</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($assetCategory->assets as $asset)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    <span class="badge bg-primary">{{ $asset->asset_code }}</span>
                                </td>
                                <td>
                                    <strong>{{ $asset->name }}</strong>
                                    @if($asset->description)
                                        <br><small class="text-muted">{{ Str::limit($asset->description, 50) }}</small>
                                    @endif
                                </td>
                                <td>
                                    @if($asset->brand || $asset->model)
                                        {{ $asset->brand }} {{ $asset->model }}
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge {{ $asset->condition == 'baik' ? 'bg-success' : ($asset->condition == 'rusak' ? 'bg-warning' : 'bg-danger') }}">
                                        {{ ucfirst($asset->condition) }}
                                    </span>
                                </td>
                                <td>{{ $asset->location ?? '-' }}</td>
                                <td>
                                    @if($asset->purchase_price)
                                        Rp {{ number_format($asset->purchase_price, 0, ',', '.') }}
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('assets.show', $asset) }}" class="btn btn-sm btn-outline-info" title="Lihat Detail">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="text-center py-4">
                    <i class="fas fa-box-open fa-3x text-muted mb-3"></i>
                    <p class="text-muted">Belum ada aset dalam kategori ini</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
