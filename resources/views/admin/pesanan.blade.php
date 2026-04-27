@extends('layouts.admin')

@section('title', 'Daftar Pesanan Pelanggan')

@section('content')

@if(session('success'))
    <div class="alert alert-success border-0 shadow-sm mb-4">
        <i class="fa-solid fa-circle-check me-2"></i> {{ session('success') }}
    </div>
@endif

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3">
        <h6 class="fw-bold mb-0"><i class="fa-solid fa-receipt me-2 text-primary"></i>Daftar Pesanan Masuk</h6>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="px-4">No. Order</th>
                        <th>Pelanggan</th>
                        <th>Rincian Pesanan</th>
                        <th>Total Harga</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                    <tr>
                        <td class="px-4">
                            <span class="fw-bold text-primary">#ORD-{{ str_pad($order->id, 4, '0', STR_PAD_LEFT) }}</span>
                        </td>
                        <td>
                            <strong>{{ $order->user->name }}</strong><br>
                            <small class="text-muted">{{ $order->user->email }}</small>
                        </td>
                        <td>
                            <span class="small">{{ $order->rincian_pesanan }}</span>
                            @if($order->catatan)
                                <div class="mt-1 small text-warning fw-bold">
                                    <i class="fa-solid fa-note-sticky me-1"></i> Note: {{ $order->catatan }}
                                </div>
                            @endif
                        </td>
                        <td>
                            <strong class="text-success">Rp {{ number_format($order->total_harga, 0, ',', '.') }}</strong>
                        </td>
                        <td>
                            @if($order->status == 'pending')
                                <span class="badge bg-warning text-dark px-3 rounded-pill">Pending</span>
                            @else
                                <span class="badge bg-success px-3 rounded-pill">Selesai</span>
                            @endif
                        </td>
                        <td>{{ $order->created_at->format('d M Y, H:i') }}</td>
                        <td class="text-center px-4">
                            @if($order->status == 'pending')
                                <form action="{{ url('/admin/orders/konfirmasi/' . $order->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-success rounded-pill px-3 shadow-sm">
                                        Konfirmasi Selesai
                                    </button>
                                </form>
                            @else
                                <span class="text-muted small"><i class="fa-solid fa-check-double me-1"></i> Terkonfirmasi</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            <i class="fa-solid fa-receipt fs-1 d-block mb-3 opacity-25"></i>
                            Belum ada pesanan masuk.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
