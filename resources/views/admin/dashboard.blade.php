<!DOCTYPE html>
<html>

<head>
    <title>Dashboard Admin</title>
</head>

<body>
    @extends('layouts.admin')

    @section('title','Dashboard')

    @section('content')
    <h2>Dashboard Persewaan Peralatan Outdoor</h2>

    <div style="
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(200px,1fr));
    gap:15px;
    margin-bottom:25px;
">

        <div class="card">
            <h3>{{ $totalBarang }}</h3>
            <p>Total Barang</p>
        </div>

        <div class="card">
            <h3>{{ $totalKategori }}</h3>
            <p>Total Kategori</p>
        </div>

        <div class="card">
            <h3>{{ $persewaanAktif }}</h3>
            <p>Persewaan Aktif</p>
        </div>
        
    </div>

    <h3>Persewaan Aktif Terbaru</h3>

    <table class="table">
        <tr>
            <th>No</th>
            <th>Nama Penyewa</th>
            <th>Barang</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>

        @forelse($persewaanTerbaru as $p)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $p->nama_penyewa }}</td>
            <td>
                @foreach($p->details as $d)
                {{ $d->barang->nama_barang ?? '-' }} ({{ $d->qty }})<br>
                @endforeach
            </td>
            <td>{{ $p->status }}</td>
            <td>
                <a href="/admin/persewaan/{{ $p->id }}" class="btn btn-edit">
                    Detail
                </a>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="5" style="text-align:center;">
                Tidak ada persewaan aktif
            </td>
        </tr>
        @endforelse
    </table>
    @endsection


</body>

</html>

