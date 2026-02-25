<h2>Tambah Data</h2>

<form action="/siswa" method="POST">
    @csrf
    <input type="text" name="nama" placeholder="Nama"><br>
    <input type="number" name="umur" placeholder="Umur"><br>
    <input type="text" name="nilai" placeholder="Nilai"><br>
    <button type="submit">Simpan</button>
</form>