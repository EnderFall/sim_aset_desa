@extends('layouts.app')

@section('title', 'Disposisi Aset - SIM Aset Desa')
@section('page-title', 'Disposisi Aset')

@section('page-actions')
    @if(auth()->user()->hasPermission('disposition.create'))
    <a href="{{ route('dispositions.create') }}" class="btn btn-primary">
        <i class="fas fa-plus me-2"></i>
        Tambah Disposisi
    </a>
    @endif
@endsection

@section('content')
<!-- Filter Form -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('dispositions.index') }}" class="row g-3">
            <div class="col-md-3">
                <label for="search" class="form-label">Pencarian</label>
                <input type="text" class="form-control" id="search" name="search" 
                       value="{{ request('search') }}" placeholder="Cari nama penerima atau aset...">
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
                <label for="department_id" class="form-label">Departemen</label>
                <select class="form-select" id="department_id" name="department_id">
                    <option value="">Semua Departemen</option>
                    @foreach($departments as $department)
                        <option value="{{ $department->id }}" {{ request('department_id') == $department->id ? 'selected' : '' }}>
                            {{ $department->name }}
                        </option>
                    @endforeach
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

<!-- Dispositions Table -->
<div class="card">
    <div class="card-header">
        <h6 class="m-0 font-weight-bold text-primary">Daftar Disposisi</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Aset</th>
                        <th>Penerima</th>
                        <th>Departemen</th>
                        <th>Tujuan</th>
                        <th>Tanggal Disposisi</th>
                        <th>Status</th>
                        <th>Tanggal Dibuat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($dispositions as $disposition)
                    <tr>
                        <td>{{ $dispositions->firstItem() + $loop->index }}</td>
                        <td>
                            <strong>{{ $disposition->transaction->asset->name }}</strong>
                            <br><small class="text-muted">{{ $disposition->transaction->asset->asset_code }}</small>
                        </td>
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
                        <td>{{ $disposition->created_at->format('d/m/Y H:i') }}</td>
                        <td>
                            <div class="btn-group" role="group">
                                <a href="{{ route('dispositions.show', $disposition) }}" class="btn btn-sm btn-outline-info" title="Lihat Detail">
                                    <i class="fas fa-eye"></i>
                                </a>
                                @if(auth()->user()->hasPermission('disposition.update') && $disposition->status == 'pending')
                                <a href="{{ route('dispositions.edit', $disposition) }}" class="btn btn-sm btn-outline-warning" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                @endif
                                @if(auth()->user()->hasPermission('disposition.approve') && $disposition->status == 'pending')
                                <form method="POST" action="{{ route('dispositions.approve', $disposition) }}" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-outline-success" title="Setujui" 
                                            onclick="return confirm('Apakah Anda yakin ingin menyetujui disposisi ini?')">
                                        <i class="fas fa-check"></i>
                                    </button>
                                </form>
                                <form method="POST" action="{{ route('dispositions.reject', $disposition) }}" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Tolak" 
                                            onclick="return confirm('Apakah Anda yakin ingin menolak disposisi ini?')">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </form>
                                @endif
                                @if(auth()->user()->hasPermission('disposition.delete'))
                                <form method="POST" action="{{ route('dispositions.destroy', $disposition) }}" class="d-inline" 
                                      onsubmit="return confirm('Apakah Anda yakin ingin menghapus disposisi ini?')">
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
                            <i class="fas fa-handshake fa-3x text-muted mb-3"></i>
                            <p class="text-muted">Tidak ada disposisi ditemukan</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        @if($dispositions->hasPages())
        <div class="d-flex justify-content-between align-items-center mt-3">
            <div>
                <p class="text-muted mb-0">
                    Menampilkan {{ $dispositions->firstItem() }} sampai {{ $dispositions->lastItem() }} 
                    dari {{ $dispositions->total() }} data
                </p>
            </div>
            <div>
                {{ $dispositions->links() }}
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
