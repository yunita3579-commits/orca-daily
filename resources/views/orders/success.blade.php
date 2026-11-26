@extends('layouts.app')

@section('title', 'Pesanan Berhasil')

@section('content')
<div class="text-center py-5">
    <i class="bi bi-check-circle-fill text-success" style="font-size: 64px"></i>
    <h3 class="mt-3">Pesanan Berhasil Dibuat!</h3>
    <p class="text-muted">Simpan nomor invoice ini untuk melacak pesananmu:</p>
    <div class="display-6 fw-bold my-3">{{ $invoice }}</div>
    <a href="/lacak-pesanan?invoice={{ $invoice }}" class="btn btn-primary rounded-pill px-4">Lacak Pesanan</a>
    <a href="/checkout" class="btn btn-outline-secondary rounded-pill px-4">Pesan Lagi</a>
</div>
@endsection