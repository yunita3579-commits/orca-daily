<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Nota {{ $order->invoice_number }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/vendor/bootstrap.min.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        body { font-family: 'Manrope', sans-serif; background: #f6f8f7; color: #111; }
        .nota {
            max-width: 720px; margin: 24px auto; background: #fff;
            border: 1px solid #e8eceb; border-radius: 12px; padding: 32px;
        }
        .nota-brand {
            display: flex; align-items: center; gap: 12px;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 800; font-size: 26px;
        }
        .nota-logo {
            width: 42px; height: 42px; border-radius: 12px;
            background: #0c6b58; color: #fff;
            display: inline-flex; align-items: center; justify-content: center;
        }
        .nota h5 { font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 800; color: #0c6b58; }
        .nota .table thead th { background: #0c6b58; color: #fff; border: 0; }
        .btn-primary {
            --bs-btn-bg: #0c6b58; --bs-btn-border-color: #0c6b58;
            --bs-btn-hover-bg: #095446; --bs-btn-hover-border-color: #095446;
        }

        @media print {
            body { background: #fff; }
            .no-print { display: none !important; }
            .nota { border: 0; margin: 0; padding: 0; max-width: 100%; }
            * { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        }
    </style>
</head>
<body>

    {{-- Tombol aksi (tidak ikut tercetak) --}}
    <div class="no-print text-center mt-3">
        <a href="/admin/orders/{{ $order->id }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
        <button onclick="window.print()" class="btn btn-primary">
            <i class="bi bi-printer me-1"></i> Cetak Nota
        </button>
    </div>

    <div class="nota">
        <div class="d-flex justify-content-between align-items-start mb-4">
            <div>
                <div class="nota-brand">
                    <span class="nota-logo"><i class="bi bi-bag"></i></span>
                    Orca Daily
                </div>
                <small class="text-muted">Frozen Food UMKM, Batam</small>
            </div>
            <div class="text-end">
                <h5 class="mb-1">NOTA PESANAN</h5>
                <div class="fw-semibold">{{ $order->invoice_number }}</div>
                <small class="text-muted">{{ $order->created_at->format('d M Y, H:i') }}</small>
            </div>
        </div>

        <hr>

        <div class="row mb-4">
            <div class="col-6">
                <small class="text-muted d-block">Dikirim kepada</small>
                <div class="fw-semibold">{{ $order->customer_name }}</div>
                <div>{{ $order->customer_phone }}</div>
                <div>{{ $order->customer_address }}</div>
            </div>
            <div class="col-6 text-end">
                <small class="text-muted d-block">Status</small>
                <div class="fw-semibold">{{ ucfirst($order->status) }}</div>
                <small class="text-muted d-block mt-2">Catatan</small>
                <div>{{ $order->notes ?: '-' }}</div>
            </div>
        </div>

        <table class="table align-middle">
            <thead>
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
                <tr class="fw-bold fs-5">
                    <td colspan="3" class="text-end">Total</td>
                    <td class="text-end">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                </tr>
            </tfoot>
        </table>

        <hr>

        <p class="text-center text-muted small mb-0">
            Terima kasih sudah berbelanja di Orca Daily.<br>
            Simpan nomor invoice untuk melacak pesananmu di halaman Lacak Pesanan.
        </p>
    </div>

</body>
</html>