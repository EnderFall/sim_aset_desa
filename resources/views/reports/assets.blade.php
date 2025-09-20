@extends('layouts.app')

@section('title', 'Laporan Aset - SIM Aset Desa')
@section('page-title', 'Laporan Aset')

@section('page-actions')
    <a href="{{ route('reports.index') }}" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left me-2"></i>
        Kembali
    </a>
@endsection

@section('content')
<!-- Filter Form -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('reports.assets') }}" class="row g-3">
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
            <div class="col-md-2">
                <label for="condition" class="form-label">Kondisi</label>
                <select class="form-select" id="condition" name="condition">
                    <option value="">Semua Kondisi</option>
                    <option value="baik" {{ request('condition') == 'baik' ? 'selected' : '' }}>Baik</option>
                    <option value="rusak" {{ request('condition') == 'rusak' ? 'selected' : '' }}>Rusak</option>
                    <option value="hilang" {{ request('condition') == 'hilang' ? 'selected' : '' }}>Hilang</option>
                </select>
            </div>
            <div class="col-md-2">
                <label for="year" class="form-label">Tahun</label>
                <select class="form-select" id="year" name="year">
                    @for($i = date('Y'); $i >= date('Y') - 5; $i--)
                        <option value="{{ $i }}" {{ (request('year') ?? date('Y')) == $i ? 'selected' : '' }}>
                            {{ $i }}
                        </option>
                    @endfor
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">&nbsp;</label>
                <div class="d-grid">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-filter me-1"></i>
                        Filter
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="row">
    <!-- Chart Kondisi Aset -->
    <div class="col-lg-4 mb-4">
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">Kondisi Aset</h6>
            </div>
            <div class="card-body">
                <canvas id="conditionChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Chart Kategori -->
    <div class="col-lg-4 mb-4">
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">Aset per Kategori</h6>
            </div>
            <div class="card-body">
                <canvas id="categoryChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Chart Pembelian Bulanan -->
    <div class="col-lg-4 mb-4">
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">Pembelian Bulanan</h6>
            </div>
            <div class="card-body">
                <canvas id="monthlyChart"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Data Aset -->
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold text-primary">Data Aset</h6>
        <span class="badge bg-primary">{{ $assets->count() }} aset</span>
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
                        <th>Tanggal Beli</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($assets as $asset)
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
                        <td>{{ $asset->purchase_date ? $asset->purchase_date->format('d/m/Y') : '-' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center py-4">
                            <i class="fas fa-boxes fa-3x text-muted mb-3"></i>
                            <p class="text-muted">Tidak ada data aset</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
// Chart Kondisi Aset
const conditionData = @json($conditionData);
const conditionLabels = conditionData.map(item => item.condition);
const conditionCounts = conditionData.map(item => item.count);

const conditionCtx = document.getElementById('conditionChart').getContext('2d');
new Chart(conditionCtx, {
    type: 'doughnut',
    data: {
        labels: conditionLabels,
        datasets: [{
            data: conditionCounts,
            backgroundColor: [
                '#28a745', // Baik - hijau
                '#ffc107', // Rusak - kuning
                '#dc3545'  // Hilang - merah
            ]
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false
    }
});

// Chart Kategori
const categoryData = @json($categoryData);
const categoryLabels = categoryData.map(item => item.category ? item.category.name : 'Unknown');
const categoryCounts = categoryData.map(item => item.count);

const categoryCtx = document.getElementById('categoryChart').getContext('2d');
new Chart(categoryCtx, {
    type: 'doughnut',
    data: {
        labels: categoryLabels,
        datasets: [{
            data: categoryCounts,
            backgroundColor: [
                '#FF6384',
                '#36A2EB',
                '#FFCE56',
                '#4BC0C0',
                '#9966FF',
                '#FF9F40'
            ]
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false
    }
});

// Chart Pembelian Bulanan
const monthlyData = @json($monthlyPurchase);
const monthlyLabels = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
const monthlyCounts = new Array(12).fill(0);

monthlyData.forEach(item => {
    monthlyCounts[item.month - 1] = item.count;
});

const monthlyCtx = document.getElementById('monthlyChart').getContext('2d');
new Chart(monthlyCtx, {
    type: 'bar',
    data: {
        labels: monthlyLabels,
        datasets: [{
            label: 'Jumlah Pembelian',
            data: monthlyCounts,
            backgroundColor: 'rgba(54, 162, 235, 0.8)',
            borderColor: 'rgba(54, 162, 235, 1)',
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});
</script>
@endsection
