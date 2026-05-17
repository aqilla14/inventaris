<?php

namespace App\Http\Controllers;

use App\Barang;
use App\BarangKeluar;
use Illuminate\Http\Request;

class BarangKeluarController extends Controller
{
    /**
     * Menampilkan data barang keluar
     */
    public function index()
    {
        $data = BarangKeluar::with('barang')
                ->orderBy('tanggal_keluar', 'desc')
                ->paginate(5);

        return view('barang_keluar.index', compact('data'));
    }

    /**
     * Form tambah barang keluar
     */
    public function create()
    {
        $barang = Barang::all();
        return view('barang_keluar.create', compact('barang'));
    }

    /**
     * Simpan data barang keluar
     */
    public function store(Request $request)
    {
        $request->validate([
            'barang_id' => 'required|exists:barang,id',
            'jumlah_keluar'    => 'required|numeric|min:1',
            'tanggal_keluar'   => 'required|date'
        ]);

        $barang = Barang::findOrFail($request->barang_id);

        // validasi stok
        if ($barang->stok < $request->jumlah_keluar) {
            return back()->with('error', 'Stok tidak mencukupi');
        }

        // simpan transaksi
        BarangKeluar::create([
            'barang_id' => $request->barang_id,
            'jumlah_keluar'    => $request->jumlah_keluar,
            'tanggal_keluar'   => $request->tanggal_keluar
        ]);

        // kurangi stok
        $barang->stok -= $request->jumlah_keluar;
        $barang->save();

        return redirect()->route('barang-keluar.index')
            ->with('success', 'Barang keluar berhasil disimpan');
    }

    /**
     * Hapus data barang keluar
     * (stok dikembalikan)
     */
    public function destroy($id)
    {
        $data = BarangKeluar::findOrFail($id);

        $barang = Barang::find($data->barang_id);
        $barang->stok += $data->jumlah_keluar;
        $barang->save();

        $data->delete();

        return redirect()->route('barang-keluar.index')
            ->with('success', 'Data berhasil dihapus');
    }
}
