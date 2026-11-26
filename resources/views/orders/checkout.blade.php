@extends('layouts.app')

@section('title', 'Checkout')

@push('styles')
<style>
    .co-card { background: #fff; border: 1px solid #e8eceb; border-radius: 16px; }
    .co-card .co-head {
        padding: 16px 20px; border-bottom: 1px solid #e8eceb;
        font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 700;
    }
    .co-card .co-body { padding: 20px; }

    .product-card {
        background: #fff; border: 1px solid #e8eceb; border-radius: 16px;
        overflow: hidden; height: 100%; transition: border-color .2s, box-shadow .2s;
    }
    .product-card.active { border-color: #0c6b58; box-shadow: 0 0 0 3px rgba(12, 107, 88, .12); }
    .product-thumb {
        height: 110px; display: flex; align-items: center; justify-content: center;
        background: linear-gradient(135deg, #e6f2ef, #f4f9f7); color: #0c6b58; font-size: 42px;
    }
    .product-name { font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 700; line-height: 1.3; }
    .product-price { color: #0c6b58; font-weight: 700; }

    .qty-box {
        display: inline-flex; align-items: center;
        border: 1px solid #d5e0dc; border-radius: 999px; overflow: hidden; background: #fff;
    }
    .qty-box button {
        border: 0; background: #fff; width: 36px; height: 36px;
        font-size: 18px; line-height: 1; color: #0c6b58;
    }
    .qty-box button:hover { background: #e6f2ef; }
    .qty-box input {
        width: 44px; border: 0; text-align: center; font-weight: 700;
        padding: 0; -moz-appearance: textfield; background: transparent;
    }
    .qty-box input::-webkit-outer-spin-button,
    .qty-box input::-webkit-inner-spin-button { -webkit-appearance: none; margin: 0; }
    .qty-box input:focus { outline: none; }

    .summary-card { position: sticky; top: 16px; }
    .summary-empty { color: #8a9a95; text-align: center; padding: 16px 0; }
    .summary-total { font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 800; font-size: 22px; color: #0c6b58; }
    .co-note { font-size: 13px; color: #6b7b76; }
</style>
@endpush

@section('content')
<div class="mb-4">
    <h3 class="mb-1">Checkout</h3>
    <div class="co-note">Tanpa perlu daftar akun. Pilih produk, isi data pengiriman, selesai.</div>
</div>

<form action="{{ route('orders.store') }}" method="POST" id="checkout-form">
    @csrf
    <div class="row g-4">

        {{-- KIRI --}}
        <div class="col-lg-8">

            {{-- 1. Pilih produk --}}
            <div class="co-card mb-4">
                <div class="co-head"><i class="bi bi-bag me-2"></i>1. Pilih Produk</div>
                <div class="co-body">
                    <div class="row g-3">
                        @foreach ($products as $id => $p)
                        <div class="col-sm-6">
                            <div class="product-card" data-name="{{ $p['name'] }}" data-price="{{ $p['price'] }}">
                                <div class="product-thumb"><i class="bi bi-snow2"></i></div>
                                <div class="p-3">
                                    <div class="product-name">{{ $p['name'] }}</div>
                                    <div class="product-price mb-3">Rp {{ number_format($p['price'], 0, ',', '.') }}</div>
                                    <div class="qty-box">
                                        <button type="button" data-step="-1" aria-label="Kurangi">&minus;</button>
                                        <input type="number" name="qty[{{ $id }}]" class="qty-input"
                                               value="{{ old('qty.' . $id, 0) }}" min="0" max="99">
                                        <button type="button" data-step="1" aria-label="Tambah">+</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @error('qty')
                        <div class="text-danger small mt-3">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            {{-- 2. Data pemesan --}}
            <div class="co-card">
                <div class="co-head"><i class="bi bi-person me-2"></i>2. Data Pemesan</div>
                <div class="co-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" name="customer_name" value="{{ old('customer_name') }}"
                                   class="form-control @error('customer_name') is-invalid @enderror"
                                   placeholder="Contoh: Budi Santoso">
                            @error('customer_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">No. HP / WhatsApp</label>
                            <input type="text" name="customer_phone" value="{{ old('customer_phone') }}"
                                   class="form-control @error('customer_phone') is-invalid @enderror"
                                   placeholder="08xxxxxxxxxx">
                            @error('customer_phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            <div class="co-note mt-1">Dipakai juga untuk melacak pesanan.</div>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Alamat Pengiriman</label>
                            <textarea name="customer_address" rows="3"
                                      class="form-control @error('customer_address') is-invalid @enderror"
                                      placeholder="Jalan, nomor rumah, kelurahan, Batam">{{ old('customer_address') }}</textarea>
                            @error('customer_address') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label">Catatan <span class="text-muted">(opsional)</span></label>
                            <textarea name="notes" rows="2" class="form-control"
                                      placeholder="Contoh: tolong dikemas pakai es batu">{{ old('notes') }}</textarea>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- KANAN: ringkasan --}}
        <div class="col-lg-4">
            <div class="co-card summary-card">
                <div class="co-head"><i class="bi bi-receipt me-2"></i>Ringkasan Pesanan</div>
                <div class="co-body">
                    <div id="summary-empty" class="summary-empty">
                        <i class="bi bi-cart3 d-block fs-2 mb-1"></i>
                        Belum ada produk dipilih
                    </div>
                    <div id="summary-items"></div>

                    <hr>
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <span class="text-muted">Jumlah item</span>
                        <span id="summary-count" class="fw-semibold">0</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="fw-semibold">Total</span>
                        <span id="total" class="summary-total">Rp 0</span>
                    </div>

                    <button type="submit" id="btn-submit" class="btn btn-primary w-100 rounded-pill py-2">
                        <i class="bi bi-bag-check me-1"></i> Buat Pesanan
                    </button>
                    <div class="co-note text-center mt-2">Pembayaran lewat transfer / QRIS setelah pesanan dibuat.</div>
                </div>
            </div>
        </div>

    </div>
</form>

<script>
    const cards = document.querySelectorAll('.product-card');
    const listEl = document.getElementById('summary-items');
    const emptyEl = document.getElementById('summary-empty');
    const totalEl = document.getElementById('total');
    const countEl = document.getElementById('summary-count');

    const rupiah = n => 'Rp ' + n.toLocaleString('id-ID');
    const clamp = n => Math.min(99, Math.max(0, n));

    function update() {
        let total = 0, count = 0;
        listEl.innerHTML = '';

        cards.forEach(card => {
            const qty = clamp(parseInt(card.querySelector('.qty-input').value) || 0);
            card.classList.toggle('active', qty > 0);
            if (qty < 1) return;

            const subtotal = qty * parseInt(card.dataset.price);
            total += subtotal;
            count += qty;

            const row = document.createElement('div');
            row.className = 'd-flex justify-content-between gap-2 mb-2';

            const left = document.createElement('span');
            left.textContent = card.dataset.name + ' × ' + qty;

            const right = document.createElement('span');
            right.className = 'fw-semibold text-nowrap';
            right.textContent = rupiah(subtotal);

            row.append(left, right);
            listEl.appendChild(row);
        });

        emptyEl.style.display = count ? 'none' : 'block';
        totalEl.textContent = rupiah(total);
        countEl.textContent = count;
    }

    cards.forEach(card => {
        const input = card.querySelector('.qty-input');

        card.querySelectorAll('[data-step]').forEach(btn => {
            btn.addEventListener('click', () => {
                input.value = clamp((parseInt(input.value) || 0) + parseInt(btn.dataset.step));
                update();
            });
        });

        input.addEventListener('input', update);
        input.addEventListener('change', () => {
            input.value = clamp(parseInt(input.value) || 0);
            update();
        });
    });

    // Kunci tombol setelah diklik, biar pesanan nggak dobel
    document.getElementById('checkout-form').addEventListener('submit', function () {
        const btn = document.getElementById('btn-submit');
        btn.disabled = true;
        btn.textContent = 'Memproses...';
    });

    update();
</script>
@endsection