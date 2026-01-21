<x-app-layout>

<x-slot name="header">
    <h2 class="text-xl font-bold">Tambah Data Pasien</h2>
</x-slot>

<div class="p-6">

<form action="{{ route('pasien.store') }}" method="POST">
@csrf

<div class="grid grid-cols-2 gap-4">

    <div>
        <label>Nama Pasien</label>
        <input type="text" name="nama_pasien" class="w-full border p-2" required>
    </div>

    <div>
        <label>NIK</label>
        <input type="text" name="nik" class="w-full border p-2">
    </div>

    <div>
        <label>Jenis Kelamin</label>
        <select name="jenis_kelamin" class="w-full border p-2" required>
            <option value="L">Laki-laki</option>
            <option value="P">Perempuan</option>
        </select>
    </div>

    <div>
        <label>Tanggal Lahir</label>
        <input type="date" name="tanggal_lahir" class="w-full border p-2">
    </div>

    <div>
        <label>Berat Badan (kg)</label>
        <input type="number" name="berat_badan" step="0.1" class="w-full border p-2">
    </div>

    <div>
        <label>Tinggi Badan (cm)</label>
        <input type="number" name="tinggi_badan" step="0.1" class="w-full border p-2">
    </div>

    <div>
        <label>Email</label>
        <input type="email" name="email" class="w-full border p-2">
    </div>

    <div>
        <label>No. Telp</label>
        <input type="text" name="no_telp" class="w-full border p-2">
    </div>

    <div class="col-span-2">
        <label>Riwayat Penyakit</label>
        <textarea name="riwayat_penyakit" class="w-full border p-2"></textarea>
    </div>

    <div class="col-span-2">
        <label>Alergi Obat</label>
        <textarea name="alergi_obat" class="w-full border p-2"></textarea>
    </div>

</div>

<button class="mt-4 bg-blue-600 text-white px-4 py-2 rounded">Simpan</button>

</form>

</div>
</x-app-layout>
