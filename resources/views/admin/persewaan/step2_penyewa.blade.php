@extends('layouts.admin')

@section('title','Tambah Persewaan - Data Penyewa')

@section('content')
<h2>Tambah Persewaan</h2>
<h4>Step 2 : Data Penyewa</h4>

<form method="POST" action="/admin/persewaan/step-penyewa">
@csrf

<div class="card">

    <div class="form-group">
        <label>Nama Penyewa</label>
        <input type="text" name="nama_penyewa" required>
    </div>

    <div class="form-group">
        <label>No HP</label>
        <input type="text" name="no_hp" required>
    </div>

    <div class="form-group">
        <label>Tanggal Sewa</label>
        <input type="date" name="tgl_sewa" required>
    </div>

    <div class="form-group">
        <label>Tanggal Kembali</label>
        <input type="date" name="tgl_kembali" required>
    </div>

    <div class="form-group">
        <label>Jaminan Sewa</label>
        <select name="jaminan_sewa" required>
            <option value="">-- Pilih Jaminan --</option>
            <option value="KTP">KTP</option>
            <option value="SIM">SIM</option>
            <option value="STNK">STNK</option>
            <option value="KARTU PELAJAR">KARTU PELAJAR</option>
        </select>
    </div>

    <hr>

    <button class="btn btn-success">
        Berikutnya →
    </button>

    <a href="/admin/persewaan/create" class="btn btn-back">
        ← Kembali
    </a>
</div>
</form>
@endsection
