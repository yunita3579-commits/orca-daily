@extends('layouts.app')

@section('title', 'Detail Pesanan')

@section('content')
@php
    $badge = [
        'pending'    => 'bg-secondary',
        'diproses'   => 'bg-warning text-dark',
        'dikirim'    => 'bg-info text-dark',
        'selesai'    => 'bg-success',
        'dibatalkan' => 'bg-danger',
    ];
@endphp

@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <a href="/admin/orders" class="text-decoration-none small">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke daftar
        </a>
                        <form action="{{ route('admin.orders.destroy', $order) }}" method="POST"
                      onsubmit="return confirm('Yakin hapus pesanan {{ $order->invoice_number }}? Data tidak bisa dikembalikan.')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger w-100">
                        <i class="bi bi-trash me-1"></i> Hapus Pesanan
                    </button>
                </form>
        <h3 class="mb-0 mt-1">{{ $order->invoice_number }}</h3>
    </div>
    <span class="badge {{ $badge[$order->status] }} fs-6">{{ ucfirst($order->status) }}</span>
</div>

<div class="row g-4">
    <div class="col-md-8">
        <div class="card shadow-sm mb-4">
            <div class="card-header fw-semibold">Data Pemesan</div>
            <div class="card-body">
                <div class="row">
                    <div class="col-sm-6 mb-2">
                        <small class="text-muted d-block">Nama</small>
                        {{ $order->customer_name }}
                    </div>
                    <div class="col-sm-6 mb-2">
                        <small class="text-muted d-block">No. HP</small>
                        {{ $order->customer_phone }}
                    </div>
                    <div class="col-sm-6 mb-2">
                        <small class="text-muted d-block">Tanggal Pesan</small>
                        {{ $order->created_at->format('d M Y, H:i') }}
                    </div>
                    <div class="col-sm-6 mb-2">
                        <small class="text-muted d-block">Catatan</small>
                        {{ $order->notes ?: '-' }}
                    </div>
                    <div class="col-12">
                        <small class="text-muted d-block">Alamat Pengiriman</small>
                        {{ $order->customer_address }}
                    </div>
                </div>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-header fw-semibold">Item Pesanan</div>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Produk</th>
                            <th class="text-end">Harga</th>
                            <th class="text-center">Qty</th>
                            <th class="text-end">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($order->items as $item)
                        <tr>
                            <td>{{ $item->product_name }}</td>
                            <td class="text-end">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                            <td class="text-center">{{ $item->quantity }}</td>
                            <td class="text-end">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr class="fw-bold">
                            <td colspan="3" class="text-end">Total</td>
                            <td class="text-end">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow-sm mb-4">
            <div class="card-header fw-semibold">Ubah Status</div>
            <div class="card-body">
                <form action="{{ route('admin.orders.status', $order) }}" method="POST">
                    @csrf
                    <select name="status" class="form-select mb-3">
                        @foreach (['pending', 'diproses', 'dikirim', 'selesai', 'dibatalkan'] as $s)
                            <option value="{{ $s }}" @selected($order->status === $s)>{{ ucfirst($s) }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-check2-circle me-1"></i> Simpan Status
                    </button>
                </form>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-header fw-semibold">Aksi Lain</div>
            <div class="card-body d-grid gap-2">
                <a href="/admin/orders/{{ $order->id }}/nota" class="btn btn-outline-secondary">
                    <i class="bi bi-printer me-1"></i> Cetak Nota
                </a>
            </div>
        </div>
    </div>
</div>
@endsection