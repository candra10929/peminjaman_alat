<h1>Edit Peminjaman</h1>

@if($loan->status === 'returned')
    <p style="color:red">
        Peminjaman sudah selesai. Data tidak dapat diubah.
    </p>
@endif

<form method="POST" action="/admin/loans/{{ $loan->id }}">
    @csrf
    @method('PUT')

    <label>Status</label><br>
    <select name="status" {{ $loan->status === 'returned' ? 'disabled' : '' }}>
        <option value="pending"  {{ $loan->status === 'pending' ? 'selected' : '' }}>Pending</option>
        <option value="approved" {{ $loan->status === 'approved' ? 'selected' : '' }}>Approved</option>
        <option value="returned" {{ $loan->status === 'returned' ? 'selected' : '' }}>Returned</option>
    </select>

    <br><br>

    <label>Denda</label><br>
    <input type="number" name="fine"
        value="{{ $loan->fine }}"
        {{ $loan->status === 'returned' ? 'readonly' : '' }}>

    <br><br>

    @if($loan->status !== 'returned')
        <button>Update</button>
    @endif
</form>
