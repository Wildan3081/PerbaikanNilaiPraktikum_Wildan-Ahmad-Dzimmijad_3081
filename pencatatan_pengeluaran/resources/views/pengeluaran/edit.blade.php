@extends('layouts.app')

@section('title', 'Edit Pengeluaran')

@push('styles')
<style>
    .form-container {
        max-width: 600px;
        margin: 0 auto;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-group label {
        display: block;
        margin-bottom: 8px;
        font-weight: 600;
        color: #333;
    }

    .form-group input,
    .form-group select,
    .form-group textarea {
        width: 100%;
        padding: 12px;
        border: 2px solid #e0e0e0;
        border-radius: 8px;
        font-size: 14px;
        transition: all 0.3s;
    }

    .form-group input:focus,
    .form-group select:focus,
    .form-group textarea:focus {
        outline: none;
        border-color: #667eea;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    }

    .form-group textarea {
        resize: vertical;
        min-height: 100px;
    }

    .error-message {
        color: #dc3545;
        font-size: 13px;
        margin-top: 5px;
    }

    .form-actions {
        display: flex;
        gap: 10px;
        margin-top: 30px;
    }

    .form-actions button,
    .form-actions a {
        flex: 1;
        text-align: center;
    }

    .required {
        color: #dc3545;
    }
</style>
@endpush

@section('content')
<div class="form-container">
    <h2 style="margin-bottom: 25px; color: #667eea;">Edit Pengeluaran</h2>

    <form action="{{ route('pengeluaran.update', $pengeluaran->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="tanggal">Tanggal <span class="required">*</span></label>
            <input type="date" id="tanggal" name="tanggal" value="{{ old('tanggal', $pengeluaran->tanggal->format('Y-m-d')) }}" required>
            @error('tanggal')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="kategori">Kategori <span class="required">*</span></label>
            <select id="kategori" name="kategori" required>
                <option value="">Pilih Kategori</option>
                <option value="Makanan & Minuman" {{ old('kategori', $pengeluaran->kategori) == 'Makanan & Minuman' ? 'selected' : '' }}>Makanan & Minuman</option>
                <option value="Transportasi" {{ old('kategori', $pengeluaran->kategori) == 'Transportasi' ? 'selected' : '' }}>Transportasi</option>
                <option value="Belanja" {{ old('kategori', $pengeluaran->kategori) == 'Belanja' ? 'selected' : '' }}>Belanja</option>
                <option value="Tagihan" {{ old('kategori', $pengeluaran->kategori) == 'Tagihan' ? 'selected' : '' }}>Tagihan</option>
                <option value="Hiburan" {{ old('kategori', $pengeluaran->kategori) == 'Hiburan' ? 'selected' : '' }}>Hiburan</option>
                <option value="Kesehatan" {{ old('kategori', $pengeluaran->kategori) == 'Kesehatan' ? 'selected' : '' }}>Kesehatan</option>
                <option value="Pendidikan" {{ old('kategori', $pengeluaran->kategori) == 'Pendidikan' ? 'selected' : '' }}>Pendidikan</option>
                <option value="Lainnya" {{ old('kategori', $pengeluaran->kategori) == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
            </select>
            @error('kategori')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="jumlah">Jumlah (Rp) <span class="required">*</span></label>
            <input type="number" id="jumlah" name="jumlah" value="{{ old('jumlah', $pengeluaran->jumlah) }}" min="0" step="0.01" required>
            @error('jumlah')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="deskripsi">Deskripsi Singkat</label>
            <input type="text" id="deskripsi" name="deskripsi" value="{{ old('deskripsi', $pengeluaran->deskripsi) }}" maxlength="255" placeholder="Deskripsi singkat untuk ditampilkan di tabel">
            @error('deskripsi')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="catatan">Catatan Lengkap</label>
            <textarea id="catatan" name="catatan" placeholder="Tambahkan catatan detail atau keterangan lengkap...">{{ old('catatan', $pengeluaran->catatan) }}</textarea>
            @error('catatan')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-actions">
            <a href="{{ route('pengeluaran.index') }}" class="btn btn-secondary">Batal</a>
            <button type="submit" class="btn btn-primary">Update</button>
        </div>
    </form>
</div>
@endsection