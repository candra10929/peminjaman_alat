<h1>Tambah Kategori</h1>

<form method="POST" action="/admin/categories">
    @csrf

    <label>Nama Kategori</label><br>
    <input type="text" name="name"><br><br>

    <label>Deskripsi</label><br>
    <textarea name="description"></textarea><br><br>

    <button>Simpan</button>
</form>

<a href="/admin/categories">Kembali</a>
