<h1>Data Peminjaman (Admin)</h1>

@if(session('success'))
    <p style="color:green">{{ session('success') }}</p>
@endif

@if(session('error'))
    <p style="color:red">{{ session('error') }}</p>
@endif

<table border="1" cellpadding="5">
<tr>
    <th>No</th>
    <th>Peminjam</th>
    <th>Alat</th>
    <th>Tanggal Pinjam</th>
    <th>Tanggal Kembali</th>
    <th>Status</th>
    <th>Denda</th>
    <th>Disetujui Oleh</th>
    <th>Aksi</th>
</tr>

@foreach($loans as $loan)
<tr>
    <td>{{ $loop->iteration }}</td>
    <td>{{ $loan->user->username }}</td>
    <td>{{ $loan->tool->name }}</td>
    <td>{{ $loan->loan_date }}</td>
    <td>{{ $loan->return_date ?? '-' }}</td>
    <td>
        @if($loan->status === 'pending')
            <span style="color:orange">Pending</span>
        @elseif($loan->status === 'approved')
            <span style="color:green">Approved</span>
        @else
            <span style="color:gray">Returned</span>
        @endif
    </td>
    <td>
        @if($loan->fine > 0)
            Rp {{ number_format($loan->fine) }}
        @else
            -
        @endif
    </td>
    <td>
        @if($loan->approver)
            {{ $loan->approver->username }}
            ({{ $loan->approver->role }})
        @else
            -
        @endif
    </td>
    <td>
        @if($loan->status !== 'returned')
            <a href="/admin/loans/{{ $loan->id }}/edit">Edit</a>
        @else
            <span style="color:gray">Terkunci</span>
        @endif

        @if($loan->status === 'pending')
            |
            <form method="POST" action="/admin/loans/{{ $loan->id }}" style="display:inline">
                @csrf
                @method('DELETE')
                <button onclick="return confirm('Hapus data ini?')">Hapus</button>
            </form>
        @endif
    </td>
</tr>
@endforeach
</table>

<br>

<a href="/admin">← Kembali ke Dashboard</a>
