<h1>Edit User</h1>

<form method="POST" action="/admin/users/{{ $user->id }}">
@csrf
@method('PUT')

<label>Username</label><br>
<input type="text" name="username" value="{{ $user->username }}"><br><br>

<label>Password (opsional)</label><br>
<input type="password" name="password"><br><br>

<label>Role</label><br>
<select name="role">
    <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Admin</option>
    <option value="petugas" {{ $user->role == 'petugas' ? 'selected' : '' }}>Petugas</option>
    <option value="peminjam" {{ $user->role == 'peminjam' ? 'selected' : '' }}>Peminjam</option>
</select><br><br>

<button>Update</button>
</form>
