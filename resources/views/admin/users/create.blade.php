<h1>Tambah User</h1>

<form method="POST" action="/admin/users">
@csrf

<label>Username</label><br>
<input type="text" name="username"><br><br>

<label>Password</label><br>
<input type="password" name="password"><br><br>

<label>Role</label><br>
<select name="role">
    <option value="admin">Admin</option>
    <option value="petugas">Petugas</option>
    <option value="peminjam">Peminjam</option>
</select><br><br>

<button>Simpan</button>
</form>
