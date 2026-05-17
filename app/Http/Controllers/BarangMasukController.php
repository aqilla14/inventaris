<?php

namespace App\Http\Controllers;

use App\Barang;
use App\BarangMasuk;
use Illuminate\Http\Request;

class BarangMasukController extends Controller
{
    public function index()
    {
        $data = BarangMasuk::with('barang')
                ->orderBy('tanggal_masuk', 'desc')
                ->paginate(5);

        return view('barang_masuk.index', compact('data'));
    }

    public function create()
    {
        $barang = Barang::all();
        return view('barang_masuk.create', compact('barang'));
    }

    /**
     * Simpan data barang masuk
     */
    public function store(Request $request)
    {
        $request->validate([
            'barang_id' => 'required|exists:barang,id',
            'jumlah_masuk'    => 'required|numeric|min:1',
            'tanggal_masuk'   => 'required|date'
        ]);

        // simpan transaksi
        BarangMasuk::create([
            'barang_id' => $request->barang_id,
            'jumlah_masuk'    => $request->jumlah_masuk,
            'tanggal_masuk'   => $request->tanggal_masuk
        ]);

        // update stok barang
        $barang = Barang::findOrFail($request->barang_id);
        $barang->stok += $request->jumlah_masuk;
        $barang->save();

        return redirect()->route('barang-masuk.index')
            ->with('success', 'Barang masuk berhasil disimpan');
    }

    /**
     * Hapus data barang masuk
     * (stok otomatis dikurangi kembali)
     */
    public function destroy($id)
    {
        $data = BarangMasuk::findOrFail($id);

        $barang = Barang::find($data->barang_id);
        $barang->stok -= $data->jumlah;
        $barang->save();

        $data->delete();

        return redirect()->route('barang-masuk.index')
            ->with('success', 'Data berhasil dihapus');
    }
}
