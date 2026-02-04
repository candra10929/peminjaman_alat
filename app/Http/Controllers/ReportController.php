<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $query = Loan::with(['tool', 'user']);

        if ($request->from && $request->to) {
            $query->whereBetween('loan_date', [
                $request->from,
                $request->to
            ]);
        }

        $loans = $query->orderBy('loan_date', 'desc')->get();

        return view('petugas.laporan.index', compact('loans'));
    }

    // ✅ INI YANG KURANG
    public function cetak(Request $request)
    {
        $query = Loan::with(['tool', 'user']);

        if ($request->from && $request->to) {
            $query->whereBetween('loan_date', [
                $request->from,
                $request->to
            ]);
        }

        $loans = $query->orderBy('loan_date', 'desc')->get();

        $pdf = Pdf::loadView('petugas.laporan.pdf', compact('loans'));

        return $pdf->download('laporan-peminjaman.pdf');
    }
}
