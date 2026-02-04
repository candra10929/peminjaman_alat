<h1>Edit Kategori</h1>

<form method="POST" action="/admin/categories/{{ $category->id }}">
    @csrf
    @method('PUT')

    <label>Nama Kategori</label><br>
    <input type="text" name="name" value="{{ $category->name }}"><br><br>

    <label>Deskripsi</label><br>
    <textarea name="description">{{ $category->description }}</textarea><br><br>

    <button>Update</button>
</form>

<a href="/admin/categories">Kembali</a>
