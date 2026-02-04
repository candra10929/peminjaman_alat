<h1>Edit Alat</h1>

<form method="POST" action="/admin/tools/{{ $tool->id }}">
@csrf
@method('PUT')

<select name="category_id">
@foreach($categories as $category)
<option value="{{ $category->id }}"
    {{ $tool->category_id == $category->id ? 'selected' : '' }}>
    {{ $category->name }}
</option>
@endforeach
</select><br><br>

<input type="text" name="name" value="{{ $tool->name }}"><br><br>
<input type="number" name="stock" value="{{ $tool->stock }}"><br><br>

<button>Update</button>
</form>

<a href="/admin/tools">Kembali</a>
