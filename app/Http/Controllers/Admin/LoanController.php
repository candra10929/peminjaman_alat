<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Loan;
use Illuminate\Http\Request;

class LoanController extends Controller
{
    public function index()
    {
        $loans = Loan::with(['user', 'tool', 'approver'])
            ->orderBy('loan_date', 'desc')
            ->get();

        return view('admin.loans.index', compact('loans'));
    }

    public function edit(Loan $loan)
    {
        if ($loan->status === 'returned') {
            abort(403, 'Peminjaman sudah selesai');
        }

        return view('admin.loans.edit', compact('loan'));
    }

    /**
     * UPDATE STATUS (ADMIN)
     */
    public function update(Request $request, Loan $loan)
    {
        if ($loan->status === 'returned') {
            abort(403);
        }

        $request->validate([
            'status' => 'required|in:pending,approved,returned',
        ]);

        $data = [
            'status' => $request->status,
        ];

        // kalau admin approve
        if ($request->status === 'approved') {
            $data['approved_by'] = auth()->id;
        }

        // kalau returned → kunci + stok balik
        if ($request->status === 'returned' && $loan->status !== 'returned') {
            $loan->tool->increment('stock');
        }

        $loan->update($data);

        return redirect('/admin/loans')
            ->with('success', 'Status peminjaman berhasil diperbarui');
    }

    /**
     * APPROVE CEPAT (BUTTON)
     */
    public function approve(Loan $loan)
    {
        if ($loan->status !== 'pending') {
            return back()->with('error', 'Peminjaman sudah diproses');
        }

        $loan->update([
            'status'      => 'approved',
            'approved_by' => auth()->id,
        ]);

        return back()->with('success', 'Peminjaman disetujui oleh admin');
    }

    public function destroy(Loan $loan)
    {
        if ($loan->status !== 'pending') {
            return back()->with('error', 'Hanya pending yang bisa dihapus');
        }

        $loan->delete();

        return back()->with('success', 'Data peminjaman dihapus');
    }
}
