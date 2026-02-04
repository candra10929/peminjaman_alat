<h1>Data Alat</h1>

<a href="/admin/tools/create">+ Tambah Alat</a>

@if(session('success'))
    <p style="color:green">{{ session('success') }}</p>
@endif

<table border="1" cellpadding="5">
<tr>
    <th>No</th>
    <th>Nama Alat</th>
    <th>Kategori</th>
    <th>Stok</th>
    <th>Aksi</th>
</tr>

@foreach($tools as $key => $tool)
<tr>
    <td>{{ $key + 1 }}</td>
    <td>{{ $tool->name }}</td>
    <td>{{ $tool->category->name }}</td>
    <td>{{ $tool->stock }}</td>
    <td>
        <a href="/admin/tools/{{ $tool->id }}/edit">Edit</a>
        <form action="/admin/tools/{{ $tool->id }}" method="POST" style="display:inline">
            @csrf
            @method('DELETE')
            <button onclick="return confirm('Hapus data?')">Hapus</button>
        </form>
    </td>
</tr>
@endforeach
</table>
