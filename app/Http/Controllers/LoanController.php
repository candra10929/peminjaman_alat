<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\Tool;
use App\Models\Category;
use Illuminate\Http\Request;
use Carbon\Carbon;


class LoanController extends Controller
{
    /* =========================
    PEMINJAM
    ========================= */

    // lihat pinjaman sendiri + pinjam alat
    public function index()
    {
        // pinjaman aktif
        $activeLoans = Loan::with('tool')
            ->where('user_id', auth()->id())
            ->whereIn('status', ['pending', 'approved'])
            ->get();

        // riwayat
        $historyLoans = Loan::with('tool')
            ->where('user_id', auth()->id())
            ->where('status', 'returned')
            ->get();

        // alat tersedia per kategori
        $categories = Category::with(['tools' => function ($q) {
            $q->where('stock', '>', 0);
        }])->get();

        return view('peminjam.loans.index', compact(
            'activeLoans',
            'historyLoans',
            'categories'
        ));
    }

    // simpan pinjaman (pending)
    public function store(Request $request)
    {
        $request->validate([
            'tool_id' => 'required|exists:tools,id',
        ]);

        $tool = Tool::findOrFail($request->tool_id);

        if ($tool->stock < 1) {
            return back()->with('error', 'Stok alat habis');
        }

        // ❗ cegah pinjam alat yang sama sebelum dikembalikan
        $exists = Loan::where('user_id', auth()->id())
            ->where('tool_id', $tool->id)
            ->whereIn('status', ['pending', 'approved'])
            ->exists();

        if ($exists) {
            return back()->with('error', 'Alat ini masih kamu pinjam');
        }

        Loan::create([
            'tool_id'   => $tool->id,
            'user_id'   => auth()->id(),
            'loan_date' => now(),
            'status'    => 'pending',
            'fine'      => 0
        ]);

        // stok dikurangi
        $tool->decrement('stock');

        return back()->with('success', 'Peminjaman berhasil diajukan');
    }

    // peminjam mengembalikan alat
    public function return(Loan $loan)
    {
        // keamanan
        if ($loan->user_id !== auth()->id()) {
            abort(403);
        }

        if ($loan->status !== 'approved') {
            return back();
        }

        $loanDate   = Carbon::parse($loan->loan_date);
        $returnDate = now();
        $dueDate    = $loanDate->copy()->addDays(3);

        $fine = 0;
        if ($returnDate->greaterThan($dueDate)) {
            $daysLate = $dueDate->diffInDays($returnDate);
            $fine = $daysLate * 1000;
        }

        $loan->update([
            'status'      => 'returned',
            'return_date' => $returnDate,
            'fine'        => $fine
        ]);

        // stok kembali
        $loan->tool->increment('stock');

        return back()->with('success', 'Alat berhasil dikembalikan');
    }

    /* =========================
       PETUGAS
    ========================= */

    // petugas melihat semua pinjaman
    public function petugasIndex()
    {
        $loans = Loan::with(['tool', 'user'])
            ->whereIn('status', ['pending', 'approved'])
            ->get();

        return view('petugas.loans.index', compact('loans'));
    }

    // petugas approve
    public function approve(Loan $loan)
    {
        if ($loan->status !== 'pending') {
            return back();
        }

        $loan->update([
            'status' => 'approved',
            'approved_by' => auth()->user()->id()
        ]);

        return back()->with('success', 'Peminjaman disetujui');
    }
}
