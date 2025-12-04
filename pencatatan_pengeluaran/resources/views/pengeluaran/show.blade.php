@extends('layouts.app')

@section('title', 'Detail Pengeluaran')

@push('styles')
<style>
    .detail-container {
        max-width: 700px;
        margin: 0 auto;
    }

    .detail-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 25px;
        border-radius: 10px 10px 0 0;
        margin-bottom: 0;
    }

    .detail-header h2 {
        margin: 0;
        font-size: 1.8em;
    }

    .detail-body {
        background: #f8f9fa;
        padding: 30px;
        border-radius: 0 0 10px 10px;
        border: 1px solid #e0e0e0;
        border-top: none;
    }

    .detail-row {
        display: flex;
        margin-bottom: 20px;
        padding-bottom: 20px;
        border-bottom: 1px solid #e0e0e0;
    }

    .detail-row:last-child {
        border-bottom: none;
        margin-bottom: 0;
        padding-bottom: 0;
    }

    .detail-label {
        font-weight: 600;
        color: #555;
        width: 150px;
        flex-shrink: 0;
    }

    .detail-value {
        color: #333;
        flex: 1;
    }

    .amount-display {
        font-size: 1.5em;
        font-weight: bold;
        color: #dc3545;
    }

    .category-badge {
        display: inline-block;
        padding: 5px 15px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-radius: 20px;
        font-size: 0.9em;
    }

    .catatan-box {
        background: white;
        padding: 15px;
        border-radius: 8px;
        border-left: 4px solid #667eea;
        line-height: 1.6;
        white-space: pre-wrap;
    }

    .action-buttons {
        display: flex;
        gap: 10px;
        margin-top: 30px;
    }

    .action-buttons a,
    .action-buttons button {
        flex: 1;
        text-align: center;
    }

    @media (max-width: 768px) {
        .detail-row {
            flex-direction: column;
        }

        .detail-label {
            width: 100%;
            margin-bottom: 5px;
        }
    }
</style>
@endpush

@section('content')
<div class="detail-container">
    <div class="detail-header">
        <h2>📋 Detail Pengeluaran</h2>
    </div>

    <div class="detail-body">
        <div class="detail-row">
            <div class="detail-label">Tanggal</div>
            <div class="detail-value">{{ \Carbon\Carbon::parse($pengeluaran->tanggal)->format('d F Y') }}</div>
        </div>

        <div class="detail-row">
            <div class="detail-label">Kategori</div>
            <div class="detail-value">
                <span class="category-badge">{{ $pengeluaran->kategori }}</span>
            </div>
        </div>

        <div class="detail-row">
            <div class="detail-label">Jumlah</div>
            <div class="detail-value">
                <span class="amount-display">Rp {{ number_format($pengeluaran->jumlah, 0, ',', '.') }}</span>
            </div>
        </div>

        <div class="detail-row">
            <div class="detail-label">Deskripsi Singkat</div>
            <div class="detail-value">{{ $pengeluaran->deskripsi ?? '-' }}</div>
        </div>

        <div class="detail-row">
            <div class="detail-label">Catatan Lengkap</div>
            <div class="detail-value">
                @if($pengeluaran->catatan)
                    <div class="catatan-box">{{ $pengeluaran->catatan }}</div>
                @else
                    <span style="color: #999;">Tidak ada catatan</span>
                @endif
            </div>
        </div>
    </div>

    <div class="action-buttons">
        <a href="{{ route('pengeluaran.index') }}" class="btn btn-secondary">Kembali</a>
        <a href="{{ route('pengeluaran.edit', $pengeluaran->id) }}" class="btn btn-warning">Edit</a>
        <form action="{{ route('pengeluaran.destroy', $pengeluaran->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data ini?')" style="flex: 1;">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger" style="width: 100%;">Hapus</button>
        </form>
    </div>
</div>
@endsection