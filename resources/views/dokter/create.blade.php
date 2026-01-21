@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Tambah Dokter</h2>

    <form action="{{ route('dokter.store') }}" method="POST">
        @csrf

        <label>Nama Dokter:</label>
        <input type="text" name="nama" class="form-control" required>

        <label>Spesialis:</label>
        <input type="text" name="spesialis" class="form-control" required>

        <label>No. Telp:</label>
        <input type="text" name="no_telp" class="form-control">

        <label>Email:</label>
        <input type="email" name="email" class="form-control">

        <label>Alamat:</label>
        <textarea name="alamat" class="form-control"></textarea>

        <br>
        <button class="btn btn-success">Simpan</button>
        <a href="{{ route('dokter.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
