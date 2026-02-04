<!DOCTYPE html>
<html>
<head>
    <title>Laporan Peminjaman</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #000; padding: 5px; }
        th { background: #eee; }
        h2 { text-align: center; }
    </style>
</head>
<body>

<h2>LAPORAN PEMINJAMAN ALAT</h2>

<table>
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

</body>
</html>
