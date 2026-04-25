@extends('layouts.app')

@section('title', 'Pengelolaan Produk — Kopi Nusantara')
@section('page-title', 'Pengelolaan Produk Biji Kopi')

@section('styles')
<style>
    .table-wrapper {
        background: #fff;
        border-radius: 12px;
        border: 1px solid #e8ddd5;
        overflow: hidden;
    }

    .table {
        margin: 0;
        font-size: 0.86rem;
    }

    .table thead th {
        background: #6B3A2A;
        color: #fff;
        font-weight: 600;
        border: none;
        padding: 0.75rem 1rem;
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 0.04em;
    }

    .table tbody td {
        padding: 0.75rem 1rem;
        vertical-align: middle;
        border-color: #f0e8df;
        color: #3a2518;
    }

    .table tbody tr:hover {
        background: #fdf7f2;
    }

    .badge-jenis {
        border-radius: 50px;
        padding: 0.25rem 0.7rem;
        font-size: 0.74rem;
        font-weight: 600;
    }

    .badge-arabika  { background: #E8F4EA; color: #2a6b3a; }
    .badge-robusta  { background: #FFF3E0; color: #a05a00; }
    .badge-liberika { background: #EDE7F6; color: #5e35b1; }
    .badge-excelsa  { background: #FCE4EC; color: #b5215a; }

    .status-tersedia  { color: #2a6b3a; font-weight: 600; }
    .status-menipis   { color: #c0392b; font-weight: 600; }

    .info-bar {
        background: #fff;
        border: 1px solid #e8ddd5;
        border-radius: 10px;
        padding: 0.85rem 1.1rem;
        margin-bottom: 1rem;
        font-size: 0.84rem;
        color: #6B3A2A;
    }
</style>
@endsection

@section('content')

    <div class="info-bar">
        ☕ Menampilkan <strong>{{ count($produk) }} produk</strong> biji kopi — dikelola oleh <strong>{{ $username }}</strong>
    </div>

    <div class="table-wrapper">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nama Produk</th>
                    <th>Jenis</th>
                    <th>Asal Daerah</th>
                    <th>Proses</th>
                    <th>Harga/kg</th>
                    <th>Stok (kg)</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($produk as $item)
                <tr>
                    <td>{{ $item['id'] }}</td>
                    <td><strong>{{ $item['nama'] }}</strong></td>
                    <td>
                        <span class="badge-jenis badge-{{ strtolower($item['jenis']) }}">
                            {{ $item['jenis'] }}
                        </span>
                    </td>
                    <td>{{ $item['asal'] }}</td>
                    <td>{{ $item['proses'] }}</td>
                    <td>Rp {{ number_format($item['harga'], 0, ',', '.') }}</td>
                    <td>{{ $item['stok'] }} kg</td>
                    <td>
                        @if ($item['status'] === 'Tersedia')
                            <span class="status-tersedia">✔ Tersedia</span>
                        @else
                            <span class="status-menipis">⚠ Stok Menipis</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

@endsection
