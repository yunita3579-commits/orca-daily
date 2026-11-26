@extends('layouts.app')

@section('title', 'Lacak Pesanan')

@section('content')
<h3 class="mb-4">Lacak Pesanan</h3>

<div class="row g-4">
    <div class="col-md-5">
        <div class="card shadow-sm">
            <div class="card-header fw-semibold">Cari Pesanan</div>
            <div class="card-body">
                <form action="/lacak-pesanan" method="GET">
                    <div class="mb-3">
                        <label class="form-label">No. Invoice</label>
                        <input type="text" name="invoice" value="{{ request('invoice') }}"
                               class="form-control" placeholder="INV-20261126-0001" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">No. HP / WhatsApp</label>
                        <input type="text" name="phone" value="{{ request('phone') }}"
                               class="form-control" placeholder="08xxxxxxxxxx" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-search me-1"></i> Lacak
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-7">
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-warning">{{ session('error') }}</div>
        @endif
        @if ($searched && !$order)
            <div class="alert alert-danger">
                <i class="bi bi-exclamation-circle me-1"></i>
                Pesanan tidak ditemukan. Cek lagi nomor invoice dan No. HP-nya.
            </div>
        @endif

        @if ($order)
            @php
                $badge = [
                    'pending'    => 'bg-secondary',
                    'diproses'   => 'bg-warning text-dark',
                    'dikirim'    => 'bg-info text-dark',
                    'selesai'    => 'bg-success',
                    'dibatalkan' => 'bg-danger',
                ];
                $steps = [
                    'pending'  => 'Pesanan dibuat',
                    'diproses' => 'Diproses',
                    'dikirim'  => 'Dikirim',
                    'selesai'  => 'Selesai',
                ];
                $keys = array_keys($steps);
                $current = array_search($order->status, $keys);
            @endphp

            <div class="card shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span class="fw-semibold">{{ $order->invoice_number }}</span>
                    <span class="badge {{ $badge[$order->status] }}">{{ ucfirst($order->status) }}</span>
                </div>
                <div class="card-body">
                    <p class="mb-1"><strong>Nama:</strong> {{ $order->customer_name }}</p>
                    <p class="mb-1"><strong>Alamat:</strong> {{ $order->customer_address }}</p>
                    <p class="mb-3"><strong>Tanggal:</strong> {{ $order->created_at->format('d M Y, H:i') }}</p>

                    <table class="table table-sm">
                        <thead>
                            <tr><th>Produk</th><th class="text-center">Qty</th><th class="text-end">Subtotal</th></tr>
                        </thead>
                        <tbody>
                            @foreach ($order->items as $item)
                            <tr>
                                <td>{{ $item->product_name }}</td>
                                <td class="text-center">{{ $item->quantity }}</td>
                                <td class="text-end">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr class="fw-bold">
                                <td colspan="2">Total</td>
                                <td class="text-end">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                            </tr>
                        </tfoot>
                    </table>

                    <h6 class="mt-4 mb-3">Status Pesanan</h6>

                    @if ($order->status === 'dibatalkan')
                        <div class="alert alert-danger mb-0">Pesanan ini sudah dibatalkan.</div>
                    @else
                        <ul class="list-unstyled mb-0">
                            @foreach ($steps as $key => $label)
                                @php $done = array_search($key, $keys) <= $current; @endphp
                                <li class="mb-2 {{ $done ? 'text-success' : 'text-muted' }}">
                                    <i class="bi {{ $done ? 'bi-check-circle-fill' : 'bi-circle' }} me-2"></i>{{ $label }}
                                </li>
                            @endforeach
                        </ul>
                    @endif
                                        @if ($order->status === 'pending')
                        <form action="{{ route('orders.cancel', $order) }}" method="POST" class="mt-4"
                              onsubmit="return confirm('Yakin batalkan pesanan ini?')">
                            @csrf
                            <input type="hidden" name="phone" value="{{ $order->customer_phone }}">
                            <button type="submit" class="btn btn-outline-danger w-100">
                                <i class="bi bi-x-circle me-1"></i> Batalkan Pesanan
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        @endif
    </div>
</div>
@endsection