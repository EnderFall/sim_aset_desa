@extends('layouts.app')

@section('title', 'Laporan - SIM Aset Desa')
@section('page-title', 'Laporan')

@section('content')
<div class="row">
    <!-- Laporan Transaksi -->
    <div class="col-lg-4 mb-4">
        <div class="card h-100">
            <div class="card-body text-center">
                <i class="fas fa-exchange-alt fa-3x text-primary mb-3"></i>
                <h5 class="card-title">Laporan Transaksi</h5>
                <p class="card-text">Laporan transaksi barang masuk dan keluar dengan diagram dan statistik</p>
                <a href="{{ route('reports.transactions') }}" class="btn btn-primary">
                    <i class="fas fa-chart-line me-2"></i>
                    Lihat Laporan
                </a>
            </div>
        </div>
    </div>

    <!-- Laporan Aset -->
    <div class="col-lg-4 mb-4">
        <div class="card h-100">
            <div class="card-body text-center">
                <i class="fas fa-boxes fa-3x text-success mb-3"></i>
                <h5 class="card-title">Laporan Aset</h5>
                <p class="card-text">Laporan inventaris aset berdasarkan kategori dan kondisi</p>
                <a href="{{ route('reports.assets') }}" class="btn btn-success">
                    <i class="fas fa-chart-pie me-2"></i>
                    Lihat Laporan
                </a>
            </div>
        </div>
    </div>

    <!-- Laporan Disposisi -->
    <div class="col-lg-4 mb-4">
        <div class="card h-100">
            <div class="card-body text-center">
                <i class="fas fa-handshake fa-3x text-info mb-3"></i>
                <h5 class="card-title">Laporan Disposisi</h5>
                <p class="card-text">Laporan disposisi aset per departemen dan status</p>
                <a href="{{ route('reports.dispositions') }}" class="btn btn-info">
                    <i class="fas fa-chart-bar me-2"></i>
                    Lihat Laporan
                </a>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">Panduan Laporan</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4">
                        <h6><i class="fas fa-exchange-alt text-primary me-2"></i>Laporan Transaksi</h6>
                        <ul class="list-unstyled">
                            <li>• Grafik transaksi bulanan</li>
                            <li>• Distribusi transaksi per kategori</li>
                            <li>• Filter berdasarkan tanggal dan jenis</li>
                            <li>• Export data transaksi</li>
                        </ul>
                    </div>
                    <div class="col-md-4">
                        <h6><i class="fas fa-boxes text-success me-2"></i>Laporan Aset</h6>
                        <ul class="list-unstyled">
                            <li>• Grafik kondisi aset</li>
                            <li>• Distribusi aset per kategori</li>
                            <li>• Grafik pembelian bulanan</li>
                            <li>• Filter berdasarkan kategori dan kondisi</li>
                        </ul>
                    </div>
                    <div class="col-md-4">
                        <h6><i class="fas fa-handshake text-info me-2"></i>Laporan Disposisi</h6>
                        <ul class="list-unstyled">
                            <li>• Grafik status disposisi</li>
                            <li>• Distribusi per departemen</li>
                            <li>• Grafik disposisi bulanan</li>
                            <li>• Filter berdasarkan status dan departemen</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
