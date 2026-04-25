@extends('layouts.app')

@section('title', 'Dashboard — Kopi Nusantara')
@section('page-title', 'Dashboard')

@section('styles')
<style>
    .stat-card {
        background: #fff;
        border-radius: 12px;
        padding: 1.2rem 1.3rem;
        border: 1px solid #e8ddd5;
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .stat-icon {
        font-size: 1.8rem;
        line-height: 1;
    }

    .stat-value {
        font-size: 1.5rem;
        font-weight: 700;
        color: #2C1A0E;
        line-height: 1.1;
    }

    .stat-label {
        font-size: 0.78rem;
        color: #9e8070;
        margin-top: 2px;
    }

    .welcome-banner {
        background: #6B3A2A;
        color: #fff;
        border-radius: 12px;
        padding: 1.3rem 1.5rem;
        margin-bottom: 1.5rem;
    }

    .welcome-banner h5 {
        margin: 0 0 0.2rem;
        font-size: 1.05rem;
    }

    .welcome-banner p {
        margin: 0;
        font-size: 0.82rem;
        opacity: 0.75;
    }

    .section-title {
        font-size: 0.85rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: #9e8070;
        margin-bottom: 0.75rem;
    }

    .produk-row {
        background: #fff;
        border-radius: 10px;
        border: 1px solid #e8ddd5;
        padding: 0.75rem 1rem;
        margin-bottom: 0.5rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 0.5rem;
    }

    .produk-nama {
        font-size: 0.88rem;
        font-weight: 600;
        color: #2C1A0E;
    }

    .produk-meta {
        font-size: 0.75rem;
        color: #9e8070;
    }

    .harga-badge {
        background: #F5EFE6;
        color: #6B3A2A;
        border-radius: 50px;
        padding: 0.25rem 0.75rem;
        font-size: 0.78rem;
        font-weight: 600;
    }
</style>
@endsection

@section('content')

    {{-- Welcome Banner --}}
    <div class="welcome-banner">
        <h5>Selamat datang, {{ $username }}! 👋</h5>
        <p>Ini adalah ringkasan aktivitas toko biji kopi Anda hari ini.</p>
    </div>

    {{-- Stat Cards --}}
    <div class="row g-3 mb-4">
        @foreach ($stats as $stat)
        <div class="col-6 col-md-3">
            <div class="stat-card">
                <div class="stat-icon">{{ $stat['icon'] }}</div>
                <div>
                    <div class="stat-value">{{ $stat['value'] }}</div>
                    <div class="stat-label">{{ $stat['label'] }}</div>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    {{-- Produk Terbaru --}}
    <p class="section-title">Produk Terbaru</p>

    @foreach ($produkTerbaru as $p)
    <div class="produk-row">
        <div>
            <div class="produk-nama">{{ $p['nama'] }}</div>
            <div class="produk-meta">Asal: {{ $p['asal'] }} &bull; Stok: {{ $p['stok'] }} kg</div>
        </div>
        <span class="harga-badge">Rp {{ number_format($p['harga'], 0, ',', '.') }}/kg</span>
    </div>
    @endforeach

@endsection
