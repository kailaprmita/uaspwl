@extends('layouts.admin')

@section('title', 'Dashboard Statistik')

@section('content')
<div class="row g-4">
    <!-- Card Total User -->
    <div class="col-md-3">
        <div class="card border-0 shadow-sm p-3">
            <div class="d-flex align-items-center">
                <div class="bg-primary bg-opacity-10 p-3 rounded-3 me-3 text-primary">
                    <i class="fa-solid fa-users fs-3"></i>
                </div>
                <div>
                    <h6 class="text-muted mb-1 small">Total Pelanggan</h6>
                    <h3 class="fw-bold mb-0">{{ $totalUser }}</h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Card Total Menu -->
    <div class="col-md-3">
        <div class="card border-0 shadow-sm p-3">
            <div class="d-flex align-items-center">
                <div class="bg-warning bg-opacity-10 p-3 rounded-3 me-3 text-warning">
                    <i class="fa-solid fa-mug-hot fs-3"></i>
                </div>
                <div>
                    <h6 class="text-muted mb-1 small">Total Menu</h6>
                    <h3 class="fw-bold mb-0">{{ $totalMenu }}</h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Card Total Pesanan -->
    <div class="col-md-3">
        <div class="card border-0 shadow-sm p-3">
            <div class="d-flex align-items-center">
                <div class="bg-success bg-opacity-10 p-3 rounded-3 me-3 text-success">
                    <i class="fa-solid fa-receipt fs-3"></i>
                </div>
                <div>
                    <h6 class="text-muted mb-1 small">Total Pesanan</h6>
                    <h3 class="fw-bold mb-0">{{ $totalOrder }}</h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Card Total Saran -->
    <div class="col-md-3">
        <div class="card border-0 shadow-sm p-3">
            <div class="d-flex align-items-center">
                <div class="bg-info bg-opacity-10 p-3 rounded-3 me-3 text-info">
                    <i class="fa-solid fa-envelope fs-3"></i>
                </div>
                <div>
                    <h6 class="text-muted mb-1 small">Saran Masuk</h6>
                    <h3 class="fw-bold mb-0">{{ $totalSaran }}</h3>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h6 class="fw-bold mb-0"><i class="fa-solid fa-comments me-2 text-primary"></i>5 Saran Terbaru</h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="px-4">Nama</th>
                                <th>Email</th>
                                <th>Pesan</th>
                                <th>Tanggal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($sarans as $saran)
                            <tr>
                                <td class="px-4 fw-bold">{{ $saran->nama }}</td>
                                <td>{{ $saran->email }}</td>
                                <td class="text-muted">{{ Str::limit($saran->pesan, 100) }}</td>
                                <td>{{ $saran->created_at->format('d M Y') }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center py-4 text-muted">Belum ada saran masuk.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
