<?php

namespace App\Http\Controllers;

use App\Models\Pengeluaran;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalPengeluaran = Pengeluaran::sum('jumlah');
        $jumlahTransaksi = Pengeluaran::count();
        $pengeluaranTerbesar = Pengeluaran::orderBy('jumlah', 'desc')->take(5)->get();
        
        $pengeluaranPerKategori = Pengeluaran::selectRaw('kategori, SUM(jumlah) as total')
            ->groupBy('kategori')
            ->orderBy('total', 'desc')
            ->get();

        return view('dashboard', compact(
            'totalPengeluaran',
            'jumlahTransaksi',
            'pengeluaranTerbesar',
            'pengeluaranPerKategori'
        ));
    }
}