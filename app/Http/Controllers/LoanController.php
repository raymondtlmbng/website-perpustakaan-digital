<?php
namespace App\Http\Controllers;

use App\Models\{Book, Fine, Loan, Member};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LoanController extends Controller
{
    public function index() {
        return view('pinjam', [
            'loans' => Loan::with('member', 'book', 'fine')->latest('id')->get(),
            'members' => Member::where('status', 'aktif')->orderBy('nama')->get(),
            'books' => Book::where('jumlah_tersedia', '>', 0)->orderBy('judul')->get(),
        ]);
    }

    public function store(Request $r) {
        $data = $r->validate([
            'member_id' => 'required|exists:members,id',
            'book_id' => 'required|exists:books,id',
        ]);
        $pesan = DB::transaction(function () use ($data) {
            $member = Member::lockForUpdate()->find($data['member_id']);
            $book = Book::lockForUpdate()->find($data['book_id']);
            $aktif = Loan::where('member_id', $member->id)->where('status', 'dipinjam')->count();
            $menunggak = Fine::where('lunas', false)
                ->whereHas('loan', fn ($q) => $q->where('member_id', $member->id))->exists();

            if ($member->status !== 'aktif') return 'Anggota tidak aktif.';
            if ($aktif >= 3) return 'Anggota sudah meminjam 3 buku.';
            if ($menunggak) return 'Anggota masih punya denda belum lunas.';
            if ($book->jumlah_tersedia < 1) return 'Stok buku habis.';

            Loan::create($data + ['tanggal_pinjam' => today(), 'jatuh_tempo' => today()->addDays(7)]);
            $book->decrement('jumlah_tersedia');
            return 'Peminjaman dicatat.';
        });
        return back()->with('pesan', $pesan);
    }

    public function kembali(Loan $loan) {
        $pesan = DB::transaction(function () use ($loan) {
            $loan = Loan::lockForUpdate()->find($loan->id);
            if ($loan->status !== 'dipinjam') return 'Buku ini sudah dikembalikan.';

            $telat = max(0, (int) $loan->jatuh_tempo->diffInDays(today(), false));
            $loan->update(['status' => 'kembali', 'tanggal_kembali' => today()]);
            $loan->book()->increment('jumlah_tersedia');
            if ($telat > 0) {
                Fine::create(['loan_id' => $loan->id, 'hari_terlambat' => $telat, 'nominal' => $telat * 500]);
            }
            return 'Pengembalian dicatat.';
        });
        return back()->with('pesan', $pesan);
    }

    public function lunas(Fine $fine) {
        $fine->update(['lunas' => true]);
        return back()->with('pesan', 'Denda ditandai lunas.');
    }
}