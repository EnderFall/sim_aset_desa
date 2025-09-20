@extends('layouts.app')

@section('title', 'Kategori Aset - SIM Aset Desa')
@section('page-title', 'Kategori Aset')

@section('page-actions')
    @if(auth()->user()->hasPermission('category.create'))
    <a href="{{ route('asset-categories.create') }}" class="btn btn-primary">
        <i class="fas fa-plus me-2"></i>
        Tambah Kategori
    </a>
    @endif
@endsection

@section('content')
<div class="card">
    <div class="card-header">
        <h6 class="m-0 font-weight-bold text-primary">Daftar Kategori Aset</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Kode</th>
                        <th>Nama Kategori</th>
                        <th>Deskripsi</th>
                        <th>Jumlah Aset</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($categories as $category)
                    <tr>
                        <td>{{ $categories->firstItem() + $loop->index }}</td>
                        <td>
                            <span class="badge bg-primary">{{ $category->code }}</span>
                        </td>
                        <td>
                            <strong>{{ $category->name }}</strong>
                        </td>
                        <td>
                            @if($category->description)
                                {{ Str::limit($category->description, 50) }}
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge bg-info">{{ $category->assets->count() }} aset</span>
                        </td>
                        <td>
                            <span class="badge {{ $category->is_active ? 'bg-success' : 'bg-secondary' }}">
                                {{ $category->is_active ? 'Aktif' : 'Tidak Aktif' }}
                            </span>
                        </td>
                        <td>
                            <div class="btn-group" role="group">
                                <a href="{{ route('asset-categories.show', $category) }}" class="btn btn-sm btn-outline-info" title="Lihat Detail">
                                    <i class="fas fa-eye"></i>
                                </a>
                                @if(auth()->user()->hasPermission('category.update'))
                                <a href="{{ route('asset-categories.edit', $category) }}" class="btn btn-sm btn-outline-warning" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                @endif
                                @if(auth()->user()->hasPermission('category.delete'))
                                <form method="POST" action="{{ route('asset-categories.destroy', $category) }}" class="d-inline" 
                                      onsubmit="return confirm('Apakah Anda yakin ingin menghapus kategori ini?')">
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
                        <td colspan="7" class="text-center py-4">
                            <i class="fas fa-tags fa-3x text-muted mb-3"></i>
                            <p class="text-muted">Tidak ada kategori aset</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        @if($categories->hasPages())
        <div class="d-flex justify-content-between align-items-center mt-3">
            <div>
                <p class="text-muted mb-0">
                    Menampilkan {{ $categories->firstItem() }} sampai {{ $categories->lastItem() }} 
                    dari {{ $categories->total() }} data
                </p>
            </div>
            <div>
                {{ $categories->links() }}
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
