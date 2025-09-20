@extends('layouts.app')

@section('title', 'Manajemen Aset - SIM Aset Desa')
@section('page-title', 'Manajemen Aset')

@section('page-actions')
    @if(auth()->user()->hasPermission('asset.create'))
    <a href="{{ route('assets.create') }}" class="btn btn-primary">
        <i class="fas fa-plus me-2"></i>
        Tambah Aset
    </a>
    @endif
@endsection

@section('content')
<!-- Filter Form -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('assets.index') }}" class="row g-3">
            <div class="col-md-4">
                <label for="search" class="form-label">Pencarian</label>
                <input type="text" class="form-control" id="search" name="search" 
                       value="{{ request('search') }}" placeholder="Cari nama, kode, brand, atau model...">
            </div>
            <div class="col-md-3">
                <label for="category_id" class="form-label">Kategori</label>
                <select class="form-select" id="category_id" name="category_id">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label for="condition" class="form-label">Kondisi</label>
                <select class="form-select" id="condition" name="condition">
                    <option value="">Semua Kondisi</option>
                    <option value="baik" {{ request('condition') == 'baik' ? 'selected' : '' }}>Baik</option>
                    <option value="rusak" {{ request('condition') == 'rusak' ? 'selected' : '' }}>Rusak</option>
                    <option value="hilang" {{ request('condition') == 'hilang' ? 'selected' : '' }}>Hilang</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">&nbsp;</label>
                <div class="d-grid">
                    <button type="submit" class="btn btn-outline-primary">
                        <i class="fas fa-search me-1"></i>
                        Filter
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Assets Table -->
<div class="card">
    <div class="card-header">
        <h6 class="m-0 font-weight-bold text-primary">Daftar Aset</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Kode Aset</th>
                        <th>Nama Aset</th>
                        <th>Kategori</th>
                        <th>Brand/Model</th>
                        <th>Kondisi</th>
                        <th>Lokasi</th>
                        <th>Harga</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($assets as $asset)
                    <tr>
                        <td>{{ $assets->firstItem() + $loop->index }}</td>
                        <td>
                            <span class="badge bg-primary">{{ $asset->asset_code }}</span>
                        </td>
                        <td>
                            <strong>{{ $asset->name }}</strong>
                            @if($asset->description)
                                <br><small class="text-muted">{{ Str::limit($asset->description, 50) }}</small>
                            @endif
                        </td>
                        <td>{{ $asset->category->name }}</td>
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
                            <div class="btn-group" role="group">
                                <a href="{{ route('assets.show', $asset) }}" class="btn btn-sm btn-outline-info" title="Lihat Detail">
                                    <i class="fas fa-eye"></i>
                                </a>
                                @if(auth()->user()->hasPermission('asset.update'))
                                <a href="{{ route('assets.edit', $asset) }}" class="btn btn-sm btn-outline-warning" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                @endif
                                @if(auth()->user()->hasPermission('asset.delete'))
                                <form method="POST" action="{{ route('assets.destroy', $asset) }}" class="d-inline" 
                                      onsubmit="return confirm('Apakah Anda yakin ingin menghapus aset ini?')">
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
                        <td colspan="9" class="text-center py-4">
                            <i class="fas fa-box-open fa-3x text-muted mb-3"></i>
                            <p class="text-muted">Tidak ada aset ditemukan</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        @if($assets->hasPages())
        <div class="d-flex justify-content-between align-items-center mt-3">
            <div>
                <p class="text-muted mb-0">
                    Menampilkan {{ $assets->firstItem() }} sampai {{ $assets->lastItem() }} 
                    dari {{ $assets->total() }} data
                </p>
            </div>
            <div>
                {{ $assets->links() }}
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
