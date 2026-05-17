<h3>Laporan Barang Keluar</h3>
<table border="1" width="100%" cellpadding="5">
<tr>
    <th>No</th><th>Barang</th><th>Jumlah</th><th>Tanggal</th>
</tr>
@foreach($data as $d)
<tr>
    <td>{{ $loop->iteration }}</td>
    <td>{{ $d->barang->nama_barang }}</td>
    <td>{{ $d->jumlah }}</td>
    <td>{{ $d->tanggal_keluar }}</td>
</tr>
@endforeach
</table>
