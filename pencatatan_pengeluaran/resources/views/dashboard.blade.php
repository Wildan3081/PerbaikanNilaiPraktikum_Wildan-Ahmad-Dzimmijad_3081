@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')
@section('page-subtitle', 'Ringkasan pengeluaran Anda')

@push('styles')
<style>
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
        margin-bottom: 30px;
    }

    .stat-card {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        padding: 25px;
        border-radius: 12px;
        color: white;
        box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
    }

    .stat-card h3 {
        font-size: 14px;
        font-weight: 500;
        margin-bottom: 10px;
        opacity: 0.9;
    }

    .stat-card .stat-value {
        font-size: 2em;
        font-weight: bold;
        margin-bottom: 5px;
    }

    .stat-card .stat-label {
        font-size: 12px;
        opacity: 0.8;
    }

    .section-title {
        font-size: 1.5em;
        color: #333;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .charts-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
        gap: 30px;
        margin-bottom: 30px;
    }

    .chart-card {
        background: #f8f9fa;
        padding: 25px;
        border-radius: 12px;
        border: 1px solid #e0e0e0;
    }

    .chart-card h3 {
        margin-bottom: 20px;
        color: #667eea;
    }

    .category-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 12px 0;
        border-bottom: 1px solid #e0e0e0;
    }

    .category-item:last-child {
        border-bottom: none;
    }

    .category-name {
        font-weight: 500;
    }

    .category-amount {
        color: #dc3545;
        font-weight: 600;
    }

    .pengeluaran-list {
        list-style: none;
    }

    .pengeluaran-item {
        background: white;
        padding: 15px;
        margin-bottom: 10px;
        border-radius: 8px;
        border-left: 4px solid #667eea;
        display: flex;
        justify-content: space-between;
        align-items: center;
        box-shadow: 0 2px 5px rgba(0,0,0,0.05);
    }

    .pengeluaran-info h4 {
        color: #333;
        margin-bottom: 5px;
    }

    .pengeluaran-info p {
        color: #666;
        font-size: 14px;
    }

    .pengeluaran-amount {
        font-size: 1.2em;
        font-weight: bold;
        color: #dc3545;
    }

    .quick-actions {
        display: flex;
        gap: 10px;
        margin-top: 20px;
    }

    .quick-actions a {
        flex: 1;
        text-align: center;
    }

    @media (max-width: 768px) {
        .charts-grid {
            grid-template-columns: 1fr;
        }

        .stats-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

@section('content')
<div class="stats-grid">
    <div class="stat-card">
        <h3>Total Pengeluaran</h3>
        <div class="stat-value">Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</div>
        <div class="stat-label">Semua transaksi</div>
    </div>

    <div class="stat-card" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
        <h3>Jumlah Transaksi</h3>
        <div class="stat-value">{{ $jumlahTransaksi }}</div>
        <div class="stat-label">Total pengeluaran tercatat</div>
    </div>

    <div class="stat-card" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
        <h3>Rata-rata</h3>
        <div class="stat-value">Rp {{ number_format($jumlahTransaksi > 0 ? $totalPengeluaran / $jumlahTransaksi : 0, 0, ',', '.') }}</div>
        <div class="stat-label">Per transaksi</div>
    </div>
</div>

<div class="charts-grid">
    <div class="chart-card">
        <h3>📊 Pengeluaran per Kategori</h3>
        <div>
            @forelse($pengeluaranPerKategori as $kategori)
            <div class="category-item">
                <span class="category-name">{{ $kategori->kategori }}</span>
                <span class="category-amount">Rp {{ number_format($kategori->total, 0, ',', '.') }}</span>
            </div>
            @empty
            <p style="text-align: center; color: #999;">Belum ada data</p>
            @endforelse
        </div>
    </div>

    <div class="chart-card">
        <h3>Top 5 Pengeluaran Terbesar</h3>
        <ul class="pengeluaran-list">
            @forelse($pengeluaranTerbesar as $pengeluaran)
            <li class="pengeluaran-item">
                <div class="pengeluaran-info">
                    <h4>{{ $pengeluaran->kategori }}</h4>
                    <p>{{ $pengeluaran->deskripsi }}</p>
                    <p style="font-size: 12px; color: #999;">{{ \Carbon\Carbon::parse($pengeluaran->tanggal)->format('d M Y') }}</p>
                </div>
                <div class="pengeluaran-amount">
                    Rp {{ number_format($pengeluaran->jumlah, 0, ',', '.') }}
                </div>
            </li>
            @empty
            <p style="text-align: center; color: #999;">Belum ada data</p>
            @endforelse
        </ul>
    </div>
</div>

<div class="section-title">Aksi Cepat</div>
<div class="quick-actions">
    <a href="{{ route('pengeluaran.create') }}" class="btn btn-primary">+ Tambah Pengeluaran Baru</a>
    <a href="{{ route('pengeluaran.index') }}" class="btn btn-secondary">📋 Lihat Semua Pengeluaran</a>
</div>
@endsection