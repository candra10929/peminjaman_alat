<h1>Dashboard Petugas</h1>

@if(session('success'))
    <p style="color:green">{{ session('success') }}</p>
@endif

<hr>

<a href="/petugas/laporan">
    <button>Cetak Laporan Peminjaman</button>
</a>

<hr>

<h2>Data Peminjaman Aktif</h2>

<table border="1" cellpadding="5">
<tr>
    <th>Peminjam</th>
    <th>Alat</th>
    <th>Tanggal Pinjam</th>
    <th>Status</th>
    <th>Aksi</th>
</tr>

@forelse($loans as $loan)
<tr>
    <td>{{ $loan->user->username }}</td>
    <td>{{ $loan->tool->name }}</td>
    <td>{{ $loan->loan_date }}</td>
    <td>
        @if($loan->status === 'pending')
            <span style="color:orange">Menunggu Persetujuan</span>
        @elseif($loan->status === 'approved')
            <span style="color:green">Disetujui</span>
        @endif
    </td>
    <td>
        @if($loan->status === 'pending')
            <form method="POST" action="/loans/{{ $loan->id }}/approve">
                @csrf
                <button>Approve</button>
            </form>
        @elseif($loan->status === 'approved')
            <span>Menunggu Pengembalian</span>
        @endif
    </td>
</tr>
@empty
<tr>
    <td colspan="5">Tidak ada data</td>
</tr>
@endforelse
</table>
