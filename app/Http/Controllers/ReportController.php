<?php
namespace App\Http\Controllers;

use App\Models\Loan;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $r) {
        $r->validate(['dari' => 'nullable|date', 'sampai' => 'nullable|date|after_or_equal:dari']);
        $dari = $r->dari ?? today()->startOfMonth()->toDateString();
        $sampai = $r->sampai ?? today()->toDateString();

        $loans = Loan::with('member', 'book', 'fine')
            ->whereBetween('tanggal_pinjam', [$dari, $sampai])
            ->orderBy('tanggal_pinjam')->get();

        $totalDenda = $loans->sum(fn ($l) => $l->fine?->nominal ?? 0);
        $belumLunas = $loans->sum(fn ($l) => ($l->fine && ! $l->fine->lunas) ? $l->fine->nominal : 0);

        return view('laporan', compact('loans', 'dari', 'sampai', 'totalDenda', 'belumLunas'));
    }
}