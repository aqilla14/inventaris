<?php

namespace App\Http\Controllers;

use App\Barang;
use App\Kategori;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    // INDEX
    public function index()
    {
        // Ambil semua data barang dengan relasi kategori, 5 per halaman
        $barang = Barang::with('kategori')->paginate(5);

        return view('barang.index', compact('barang'));
    }

    // CREATE
    public function create()
    {
        $kategori = Kategori::all();
        return view('barang.create', compact('kategori'));
    }

    // STORE
    public function store(Request $request)
    {
        $request->validate([
            'nama_barang' => 'required',
            'kategori_id' => 'required|exists:kategori,id',
            'stok'        => 'required|numeric|min:0'
        ]);

        Barang::create([
            'nama_barang' => $request->nama_barang,
            'kategori_id' => $request->kategori_id,
            'stok'        => $request->stok
        ]);

        return redirect()->route('barang.index')
            ->with('success', 'Data barang berhasil ditambahkan');
    }

    // EDIT
    public function edit($id)
    {
        $barang = Barang::findOrFail($id);
        $kategori = Kategori::all();

        return view('barang.edit', compact('barang', 'kategori'));
    }

    // UPDATE
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_barang' => 'required',
            'kategori_id' => 'required|exists:kategori,id',
            'stok'        => 'required|numeric|min:0'
        ]);

        $barang = Barang::findOrFail($id);
        $barang->update([
            'nama_barang' => $request->nama_barang,
            'kategori_id' => $request->kategori_id,
            'stok'        => $request->stok
        ]);

        return redirect()->route('barang.index')
            ->with('success', 'Data barang berhasil diupdate');
    }

    // DESTROY
    public function destroy($id)
    {
        $barang = Barang::findOrFail($id);

        if ($barang->barangMasuk()->count() > 0 || $barang->barangKeluar()->count() > 0) {
            return redirect()->route('barang.index')
                ->with('error', 'Barang tidak bisa dihapus karena ada transaksi.');
        }

        $barang->delete();

        return redirect()->route('barang.index')
            ->with('success', 'Data barang berhasil dihapus');
    }
}
