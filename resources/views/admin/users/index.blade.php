<h1>Data User</h1>

<a href="/admin/users/create">+ Tambah User</a>

@if(session('success'))
    <p style="color:green">{{ session('success') }}</p>
@endif

<table border="1" cellpadding="5">
<tr>
    <th>No</th>
    <th>Username</th>
    <th>Role</th>
    <th>Aksi</th>
</tr>

@foreach($users as $key => $user)
<tr>
    <td>{{ $key + 1 }}</td>
    <td>{{ $user->username }}</td>
    <td>{{ ucfirst($user->role) }}</td>
    <td>
        <a href="/admin/users/{{ $user->id }}/edit">Edit</a>
        <form action="/admin/users/{{ $user->id }}" method="POST" style="display:inline">
            @csrf
            @method('DELETE')
            <button onclick="return confirm('Hapus user?')">Hapus</button>
        </form>
    </td>
</tr>
@endforeach
</table>
