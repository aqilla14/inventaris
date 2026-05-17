<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\BarangMasuk;
use App\BarangKeluar;
use PDF;

class LaporanController extends Controller
{
    public function barangMasuk(Request $request)
    {
        $query = BarangMasuk::with('barang');

        if ($request->tanggal_awal && $request->tanggal_akhir) {
            $query->whereBetween('tanggal_masuk', [
                $request->tanggal_awal,
                $request->tanggal_akhir
            ]);
        }

        $data = $query->get();

        return view('laporan.barang_masuk', compact('data'));
    }

   
public function laporanBarangKeluar(Request $request)
{
    $query = BarangKeluar::with('barang');

    if ($request->tanggal_awal && $request->tanggal_akhir) {
        $query->whereBetween(
            'tanggal_keluar',
            [$request->tanggal_awal, $request->tanggal_akhir]
        );
    }

    $data = $query->get();

    return view('laporan.barang_keluar', compact('data'));
}


    public function barangMasukPdf(Request $request)
    {
        $data = BarangMasuk::with('barang')->get();
        $pdf = PDF::loadView('laporan.pdf_barang_masuk', compact('data'));
        return $pdf->download('laporan-barang-masuk.pdf');
    }

    public function barangKeluarPdf(Request $request)
    {
        $data = BarangKeluar::with('barang')->get();
        $pdf = PDF::loadView('laporan.pdf_barang_keluar', compact('data'));
        return $pdf->download('laporan-barang-keluar.pdf');
    }
}
