@extends('layouts.app')

@section('title', 'Daftar Pesanan')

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
    <h3 class="mb-0">Daftar Pesanan</h3>
    <span class="badge bg-secondary">Admin</span>
</div>

{{-- Filter & pencarian --}}
<div class="card shadow-sm mb-4">
    <div class="card-body">
        <form action="/admin/orders" method="GET" class="row g-2">
            <div class="col-md-5">
                <input type="text" name="q" value="{{ request('q') }}" class="form-control"
                       placeholder="Cari invoice / nama / No. HP">
            </div>
            <div class="col-md-4">
                <select name="status" class="form-select">
                    <option value="">Semua status</option>
                    @foreach (['pending', 'diproses', 'dikirim', 'selesai', 'dibatalkan'] as $s)
                        <option value="{{ $s }}" @selected(request('status') === $s)>{{ ucfirst($s) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-search me-1"></i> Cari
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Tabel pesanan --}}
<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>No. Invoice</th>
                    <th>Pemesan</th>
                    <th>No. HP</th>
                    <th class="text-end">Total</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($orders as $order)
                <tr>
                    <td class="fw-semibold">{{ $order->invoice_number }}</td>
                    <td>{{ $order->customer_name }}</td>
                    <td>{{ $order->customer_phone }}</td>
                    <td class="text-end">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                    <td><span class="badge {{ $badge[$order->status] }}">{{ ucfirst($order->status) }}</span></td>
                    <td>{{ $order->created_at->format('d M Y') }}</td>
                    <td class="text-center">
                        <a href="/admin/orders/{{ $order->id }}" class="btn btn-sm btn-outline-primary">Detail</a>
                        <a href="/admin/orders/{{ $order->id }}/nota" class="btn btn-sm btn-outline-secondary">Nota</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center text-muted py-4">Belum ada pesanan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    {{ $orders->links() }}
</div>
@endsection