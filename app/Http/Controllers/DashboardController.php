<?php

namespace App\Http\Controllers;

use App\Models\Loan;

class DashboardController extends Controller
{
    public function admin()
    {
        return view('admin.index');
    }

    public function petugas()
    {
        $loans = Loan::with(['tool', 'user'])
            ->whereIn('status', ['pending', 'approved'])
            ->get();

        return view('petugas.loans.index', compact('loans'));
    }

    public function peminjam()
    {
        return redirect('/loans');
    }
}
