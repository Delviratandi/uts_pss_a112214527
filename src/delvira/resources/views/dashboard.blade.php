@extends('layouts.app')

@section('content')
<div class="row mb-4">
    <div class="col">
        <h1 class="fw-bold">Dashboard</h1>
        <p class="text-muted">Selamat datang di panel admin produk skincare 💄</p>
    </div>
</div>

<div class="row g-3">
    <div class="col-md-3">
        <div class="card shadow-sm border-0">
            <div class="card-body text-center">
                <h5 class="card-title text-secondary">Jumlah Produk</h5>
                <h2 class="fw-bold text-primary">{{ $productCount }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow-sm border-0">
            <div class="card-body text-center">
                <h5 class="card-title text-secondary">Total Stok</h5>
                <h2 class="fw-bold text-success">{{ $totalStock }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow-sm border-0">
            <div class="card-body text-center">
                <h5 class="card-title text-secondary">Harga Rata-rata</h5>
                <h2 class="fw-bold text-info">Rp {{ number_format($averagePrice, 0, ',', '.') }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow-sm border-0">
            <div class="card-body text-center">
                <h5 class="card-title text-secondary">Produk Termahal</h5>
                @if ($mostExpensive)
                    <h6 class="fw-bold">{{ $mostExpensive->name }}</h6>
                    <p class="text-danger fw-semibold mb-0">Rp {{ number_format($mostExpensive->price, 0, ',', '.') }}</p>
                @else
                    <p>-</p>
                @endif
            </div>
        </div>
    </div>
</div>

<hr class="my-4">

<div class="text-center">
    <a href="{{ route('products.index') }}" class="btn btn-primary btn-lg">Lihat Daftar Produk</a>
</div>
@endsection
