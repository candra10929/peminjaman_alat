<h1>Dashboard Peminjam</h1>

@if(session('success'))
    <p style="color:green">{{ session('success') }}</p>
@endif

@if(session('error'))
    <p style="color:red">{{ session('error') }}</p>
@endif

<hr>

{{-- ===============================
   ALAT YANG SEDANG DIPINJAM
=============================== --}}
<h2>Alat yang Sedang Dipinjam</h2>

<table border="1" cellpadding="5">
<tr>
    <th>Alat</th>
    <th>Tanggal Pinjam</th>
    <th>Status</th>
    <th>Aksi</th>
</tr>

@forelse($activeLoans as $loan)
<tr>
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
        @if($loan->status === 'approved')
            <form method="POST" action="/loans/{{ $loan->id }}/return">
                @csrf
                <button>Kembalikan</button>
            </form>
        @else
            -
        @endif
    </td>
</tr>
@empty
<tr>
    <td colspan="4">Tidak ada alat yang sedang dipinjam</td>
</tr>
@endforelse
</table>

<hr>

{{-- ===============================
   RIWAYAT PEMINJAMAN
=============================== --}}
<h2>Riwayat Peminjaman</h2>

<table border="1" cellpadding="5">
<tr>
    <th>Alat</th>
    <th>Tanggal Pinjam</th>
    <th>Tanggal Kembali</th>
    <th>Denda</th>
</tr>

@forelse($historyLoans as $loan)
<tr>
    <td>{{ $loan->tool->name }}</td>
    <td>{{ $loan->loan_date }}</td>
    <td>{{ $loan->return_date }}</td>
    <td>
        @if($loan->fine > 0)
            Rp {{ number_format($loan->fine) }}
        @else
            -
        @endif
    </td>
</tr>
@empty
<tr>
    <td colspan="4">Belum ada riwayat peminjaman</td>
</tr>
@endforelse
</table>

<hr>

{{-- ===============================
   PINJAM ALAT (PER KATEGORI)
=============================== --}}
<h2>Pinjam Alat</h2>

@foreach($categories as $category)
    <h3>{{ $category->name }}</h3>

    <table border="1" cellpadding="5">
        <tr>
            <th>Nama Alat</th>
            <th>Stok</th>
            <th>Aksi</th>
        </tr>

        @forelse($category->tools as $tool)
        <tr>
            <td>{{ $tool->name }}</td>
            <td>{{ $tool->stock }}</td>
            <td>
                <form method="POST" action="/loans">
                    @csrf
                    <input type="hidden" name="tool_id" value="{{ $tool->id }}">
                    <button>Pinjam</button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="3">Tidak ada alat tersedia</td>
        </tr>
        @endforelse
    </table>
@endforeach
