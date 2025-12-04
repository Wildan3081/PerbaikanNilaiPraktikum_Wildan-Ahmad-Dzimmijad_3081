<?php

namespace App\Http\Controllers;

use App\Models\Pengeluaran;
use Illuminate\Http\Request;

class PengeluaranController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $search = $request->get('search');
            
            $pengeluarans = Pengeluaran::query()
                ->when($search, function ($query, $search) {
                    return $query->where('kategori', 'like', "%{$search}%")
                                ->orWhere('deskripsi', 'like', "%{$search}%")
                                ->orWhere('tanggal', 'like', "%{$search}%");
                })
                ->orderBy('tanggal', 'desc')
                ->paginate(10);

            return response()->json([
                'data' => $pengeluarans->items(),
                'pagination' => [
                    'current_page' => $pengeluarans->currentPage(),
                    'last_page' => $pengeluarans->lastPage(),
                    'per_page' => $pengeluarans->perPage(),
                    'total' => $pengeluarans->total(),
                    'from' => $pengeluarans->firstItem(),
                    'to' => $pengeluarans->lastItem()
                ]
            ]);
        }

        $pengeluarans = Pengeluaran::orderBy('tanggal', 'desc')->paginate(10);
        return view('pengeluaran.index', compact('pengeluarans'));
    }

    public function create()
    {
        return view('pengeluaran.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tanggal' => 'required|date',
            'kategori' => 'required|string|max:255',
            'jumlah' => 'required|numeric|min:0',
            'deskripsi' => 'nullable|string|max:255',
            'catatan' => 'nullable|string'
        ]);

        Pengeluaran::create($validated);

        return redirect()->route('pengeluaran.index')
            ->with('success', 'Data pengeluaran berhasil ditambahkan!');
    }

    public function show(Pengeluaran $pengeluaran)
    {
        return view('pengeluaran.show', compact('pengeluaran'));
    }

    public function edit(Pengeluaran $pengeluaran)
    {
        return view('pengeluaran.edit', compact('pengeluaran'));
    }

    public function update(Request $request, Pengeluaran $pengeluaran)
    {
        $validated = $request->validate([
            'tanggal' => 'required|date',
            'kategori' => 'required|string|max:255',
            'jumlah' => 'required|numeric|min:0',
            'deskripsi' => 'nullable|string'
        ]);

        $pengeluaran->update($validated);

        return redirect()->route('pengeluaran.index')
            ->with('success', 'Data pengeluaran berhasil diupdate!');
    }

    public function destroy(Pengeluaran $pengeluaran)
    {
        $pengeluaran->delete();

        return redirect()->route('pengeluaran.index')
            ->with('success', 'Data pengeluaran berhasil dihapus!');
    }
}