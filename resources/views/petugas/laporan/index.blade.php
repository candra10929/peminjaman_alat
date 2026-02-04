<h1>Laporan Peminjaman</h1>

<hr>

<form method="GET">
    Dari:
    <input type="date" name="from" value="{{ request('from') }}">
    Sampai:
    <input type="date" name="to" value="{{ request('to') }}">
    <button>Filter</button>
</form>

<br>

<a href="/petugas/laporan/cetak" target="_blank">
    <button>Cetak PDF</button>
</a>

<br><br>

<table border="1" cellpadding="5">
<tr>
    <th>No</th>
    <th>Peminjam</th>
    <th>Alat</th>
    <th>Tgl Pinjam</th>
    <th>Tgl Kembali</th>
    <th>Status</th>
    <th>Denda</th>
</tr>

@foreach($loans as $loan)
<tr>
    <td>{{ $loop->iteration }}</td>
    <td>{{ $loan->user->username }}</td>
    <td>{{ $loan->tool->name }}</td>
    <td>{{ $loan->loan_date }}</td>
    <td>{{ $loan->return_date ?? '-' }}</td>
    <td>{{ $loan->status }}</td>
    <td>
        @if($loan->fine > 0)
            Rp {{ number_format($loan->fine) }}
        @else
            -
        @endif
    </td>
</tr>
@endforeach
</table>
