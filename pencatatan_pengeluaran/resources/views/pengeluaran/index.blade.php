@extends('layouts.app')

@section('title', 'Daftar Pengeluaran')
@section('page-title', 'Daftar Pengeluaran')
@section('page-subtitle', 'Kelola semua pengeluaran Anda')

@push('styles')
<style>
    .top-section {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
        flex-wrap: wrap;
        gap: 15px;
    }

    .search-box {
        flex: 1;
        min-width: 250px;
    }

    .search-box input {
        width: 100%;
        padding: 12px 20px;
        border: 2px solid #e0e0e0;
        border-radius: 8px;
        font-size: 14px;
        transition: all 0.3s;
    }

    .search-box input:focus {
        outline: none;
        border-color: #667eea;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    }

    .table-container {
        overflow-x: auto;
        margin-bottom: 20px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        background: white;
    }

    thead {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
    }

    th {
        padding: 15px;
        text-align: left;
        font-weight: 600;
    }

    td {
        padding: 15px;
        border-bottom: 1px solid #f0f0f0;
    }

    tbody tr {
        transition: background-color 0.2s;
    }

    tbody tr:hover {
        background-color: #f8f9ff;
    }

    .actions {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    }

    .btn-info {
        background-color: #17a2b8;
        color: white;
    }

    .btn-info:hover {
        background-color: #138496;
    }

    .pagination {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 10px;
        margin-top: 20px;
    }

    .pagination button {
        padding: 8px 15px;
        border: 1px solid #667eea;
        background: white;
        color: #667eea;
        border-radius: 5px;
        cursor: pointer;
        transition: all 0.3s;
    }

    .pagination button:hover:not(:disabled) {
        background: #667eea;
        color: white;
    }

    .pagination button:disabled {
        opacity: 0.5;
        cursor: not-allowed;
    }

    .pagination span {
        color: #666;
        font-size: 14px;
    }

    .no-data {
        text-align: center;
        padding: 40px;
        color: #999;
    }

    .loading {
        text-align: center;
        padding: 20px;
        color: #667eea;
    }

    .total-row {
        background-color: #f8f9ff;
        font-weight: bold;
        border-top: 2px solid #667eea;
    }

    .amount {
        font-weight: 600;
        color: #dc3545;
    }

    @media (max-width: 768px) {
        .top-section {
            flex-direction: column;
            align-items: stretch;
        }

        .search-box {
            min-width: 100%;
        }

        table {
            font-size: 14px;
        }

        th, td {
            padding: 10px;
        }

        .actions {
            flex-direction: column;
        }
    }
</style>
@endpush

@section('content')
<div class="top-section">
    <div class="search-box">
        <input type="text" id="searchInput" placeholder="Cari berdasarkan kategori, deskripsi, atau tanggal...">
    </div>
    <a href="{{ route('pengeluaran.create') }}" class="btn btn-primary">+ Tambah Pengeluaran</a>
</div>

<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Kategori</th>
                <th>Jumlah</th>
                <th>Deskripsi</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody id="tableBody">
            @forelse($pengeluarans as $index => $pengeluaran)
            <tr>
                <td>{{ $pengeluarans->firstItem() + $index }}</td>
                <td>{{ \Carbon\Carbon::parse($pengeluaran->tanggal)->format('d/m/Y') }}</td>
                <td>{{ $pengeluaran->kategori }}</td>
                <td class="amount">Rp {{ number_format($pengeluaran->jumlah, 0, ',', '.') }}</td>
                <td>{{ $pengeluaran->deskripsi ?? '-' }}</td>
                <td>
                    <div class="actions">
                        <a href="{{ route('pengeluaran.show', $pengeluaran->id) }}" class="btn btn-info">Lihat</a>
                        <a href="{{ route('pengeluaran.edit', $pengeluaran->id) }}" class="btn btn-warning">Edit</a>
                        <form action="{{ route('pengeluaran.destroy', $pengeluaran->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Hapus</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="no-data">Tidak ada data pengeluaran</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="pagination" id="paginationContainer">
    <button id="prevBtn" {{ $pengeluarans->onFirstPage() ? 'disabled' : '' }}>« Previous</button>
    <span id="pageInfo">
        Halaman {{ $pengeluarans->currentPage() }} dari {{ $pengeluarans->lastPage() }} 
        (Total: {{ $pengeluarans->total() }} data)
    </span>
    <button id="nextBtn" {{ $pengeluarans->hasMorePages() ? '' : 'disabled' }}>Next »</button>
</div>
@endsection

@push('scripts')
<script>
    let currentPage = 1;
    let searchTimeout;
    const searchInput = document.getElementById('searchInput');
    const tableBody = document.getElementById('tableBody');
    const pageInfo = document.getElementById('pageInfo');
    const prevBtn = document.getElementById('prevBtn');
    const nextBtn = document.getElementById('nextBtn');

    searchInput.addEventListener('input', function() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => {
            currentPage = 1;
            fetchData();
        }, 500);
    });

    prevBtn.addEventListener('click', () => {
        if (currentPage > 1) {
            currentPage--;
            fetchData();
        }
    });

    nextBtn.addEventListener('click', () => {
        currentPage++;
        fetchData();
    });

    function fetchData() {
        const searchQuery = searchInput.value;
        
        tableBody.innerHTML = '<tr><td colspan="6" class="loading">Memuat data...</td></tr>';

        const xhr = new XMLHttpRequest();
        const url = `{{ route('pengeluaran.index') }}?page=${currentPage}&search=${encodeURIComponent(searchQuery)}`;
        
        xhr.open('GET', url, true);
        xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
        
        xhr.onload = function() {
            if (xhr.status === 200) {
                const response = JSON.parse(xhr.responseText);
                renderTable(response.data, response.pagination);
                updatePagination(response.pagination);
            }
        };
        
        xhr.send();
    }

    function renderTable(data, pagination) {
        if (data.length === 0) {
            tableBody.innerHTML = '<tr><td colspan="6" class="no-data">Tidak ada data ditemukan</td></tr>';
            return;
        }

        let html = '';
        data.forEach((item, index) => {
            const rowNumber = (pagination.current_page - 1) * pagination.per_page + index + 1;
            const tanggal = formatDate(item.tanggal);
            const jumlah = formatCurrency(item.jumlah);
            const deskripsi = item.deskripsi || '-';

            html += `
                <tr>
                    <td>${rowNumber}</td>
                    <td>${tanggal}</td>
                    <td>${item.kategori}</td>
                    <td class="amount">${jumlah}</td>
                    <td>${deskripsi}</td>
                    <td>
                        <div class="actions">
                            <a href="/pengeluaran/${item.id}" class="btn btn-info">Lihat</a>
                            <a href="/pengeluaran/${item.id}/edit" class="btn btn-warning">Edit</a>
                            <form action="/pengeluaran/${item.id}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                <input type="hidden" name="_token" value="${document.querySelector('meta[name=csrf-token]').content}">
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit" class="btn btn-danger">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            `;
        });

        tableBody.innerHTML = html;
    }

    function updatePagination(pagination) {
        pageInfo.textContent = `Halaman ${pagination.current_page} dari ${pagination.last_page} (Total: ${pagination.total} data)`;
        
        prevBtn.disabled = pagination.current_page === 1;
        nextBtn.disabled = pagination.current_page === pagination.last_page;
        
        currentPage = pagination.current_page;
    }

    function formatDate(dateString) {
        const date = new Date(dateString);
        const day = String(date.getDate()).padStart(2, '0');
        const month = String(date.getMonth() + 1).padStart(2, '0');
        const year = date.getFullYear();
        return `${day}/${month}/${year}`;
    }

    function formatCurrency(amount) {
        return 'Rp ' + Number(amount).toLocaleString('id-ID');
    }
</script>
@endpush