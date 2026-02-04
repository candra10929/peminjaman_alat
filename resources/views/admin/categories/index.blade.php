<h1>Data Kategori</h1>

<a href="/admin/categories/create">+ Tambah Kategori</a>

@if(session('success'))
    <p style="color:green">{{ session('success') }}</p>
@endif

<table border="1" cellpadding="5">
    <tr>
        <th>No</th>
        <th>Nama</th>
        <th>Deskripsi</th>
        <th>Aksi</th>
    </tr>

    @foreach ($categories as $key => $category)
    <tr>
        <td>{{ $key + 1 }}</td>
        <td>{{ $category->name }}</td>
        <td>{{ $category->description }}</td>
        <td>
            <a href="/admin/categories/{{ $category->id }}/edit">Edit</a>

            <form action="/admin/categories/{{ $category->id }}" method="POST" style="display:inline">
                @csrf
                @method('DELETE')
                <button onclick="return confirm('Hapus data?')">Hapus</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>
