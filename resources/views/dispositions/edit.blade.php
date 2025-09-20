@extends('layouts.app')

@section('title', 'Edit Disposisi - SIM Aset Desa')
@section('page-title', 'Edit Disposisi')

@section('page-actions')
    <a href="{{ route('dispositions.show', $disposition) }}" class="btn btn-outline-info">
        <i class="fas fa-eye me-2"></i>
        Lihat Detail
    </a>
    <a href="{{ route('dispositions.index') }}" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left me-2"></i>
        Kembali
    </a>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">Form Edit Disposisi</h6>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('dispositions.update', $disposition) }}">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-3">
                        <label for="transaction_id" class="form-label">Transaksi Aset <span class="text-danger">*</span></label>
                        <select class="form-select @error('transaction_id') is-invalid @enderror" 
                                id="transaction_id" name="transaction_id" required>
                            <option value="">Pilih Transaksi</option>
                            @foreach($transactions as $transaction)
                                <option value="{{ $transaction->id }}" {{ old('transaction_id', $disposition->transaction_id) == $transaction->id ? 'selected' : '' }}>
                                    {{ $transaction->asset->name }} ({{ $transaction->asset->asset_code }}) - 
                                    {{ $transaction->transaction_code }} - 
                                    Jumlah: {{ $transaction->quantity }}
                                </option>
                            @endforeach
                        </select>
                        @error('transaction_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Hanya menampilkan transaksi barang keluar yang sudah disetujui</small>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="department_id" class="form-label">Departemen <span class="text-danger">*</span></label>
                                <select class="form-select @error('department_id') is-invalid @enderror" 
                                        id="department_id" name="department_id" required>
                                    <option value="">Pilih Departemen</option>
                                    @foreach($departments as $department)
                                        <option value="{{ $department->id }}" {{ old('department_id', $disposition->department_id) == $department->id ? 'selected' : '' }}>
                                            {{ $department->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('department_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="disposition_date" class="form-label">Tanggal Disposisi <span class="text-danger">*</span></label>
                                <input type="date" class="form-control @error('disposition_date') is-invalid @enderror" 
                                       id="disposition_date" name="disposition_date" 
                                       value="{{ old('disposition_date', $disposition->disposition_date->format('Y-m-d')) }}" required>
                                @error('disposition_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="recipient_name" class="form-label">Nama Penerima <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('recipient_name') is-invalid @enderror" 
                                       id="recipient_name" name="recipient_name" 
                                       value="{{ old('recipient_name', $disposition->recipient_name) }}" required>
                                @error('recipient_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="recipient_position" class="form-label">Jabatan Penerima</label>
                                <input type="text" class="form-control @error('recipient_position') is-invalid @enderror" 
                                       id="recipient_position" name="recipient_position" 
                                       value="{{ old('recipient_position', $disposition->recipient_position) }}">
                                @error('recipient_position')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="purpose" class="form-label">Tujuan Penggunaan <span class="text-danger">*</span></label>
                        <textarea class="form-control @error('purpose') is-invalid @enderror" 
                                  id="purpose" name="purpose" rows="3" 
                                  placeholder="Jelaskan tujuan penggunaan aset..." required>{{ old('purpose', $disposition->purpose) }}</textarea>
                        @error('purpose')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="notes" class="form-label">Catatan</label>
                        <textarea class="form-control @error('notes') is-invalid @enderror" 
                                  id="notes" name="notes" rows="3" 
                                  placeholder="Masukkan catatan tambahan (opsional)">{{ old('notes', $disposition->notes) }}</textarea>
                        @error('notes')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('dispositions.show', $disposition) }}" class="btn btn-secondary">
                            <i class="fas fa-times me-2"></i>
                            Batal
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
