<h1>Tambah Alat</h1>

<form method="POST" action="/admin/tools">
@csrf

<label>Kategori</label><br>
<select name="category_id">
@foreach($categories as $category)
<option value="{{ $category->id }}">{{ $category->name }}</option>
@endforeach
</select><br><br>

<label>Nama Alat</label><br>
<input type="text" name="name"><br><br>

<label>Stok</label><br>
<input type="number" name="stock"><br><br>

<button>Simpan</button>
</form>

<a href="/admin/tools">Kembali</a>
