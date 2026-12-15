<?php
namespace App\Http\Controllers;

use App\Models\{Book, Category};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;

class BookController extends Controller
{
    public function index(Request $r) {
        $books = Book::with('category')
            ->when($r->cari, fn ($q, $c) => $q->where(fn ($w) => $w
                ->where('judul', 'like', "%$c%")->orWhere('pengarang', 'like', "%$c%")))
            ->when($r->kategori, fn ($q, $k) => $q->where('category_id', $k))
            ->orderBy('judul')->get();
        return view('buku.index', ['books' => $books, 'categories' => Category::all()]);
    }

    public function form(Book $book) {
        return view('buku.form', ['book' => $book, 'categories' => Category::all()]);
    }

    public function save(Request $r, Book $book) {
    $dipinjam = $book->exists ? $book->jumlah_eksemplar - $book->jumlah_tersedia : 0;
    $data = $r->validate([
        'kode' => ['required', Rule::unique('books')->ignore($book->id)],
        'judul' => 'required', 'pengarang' => 'required', 'penerbit' => 'nullable',
        'tahun' => 'nullable|integer|between:1901,2155',
        'category_id' => 'required|exists:categories,id',
        'jumlah_eksemplar' => "required|integer|min:$dipinjam",
        'sampul' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
    ]);
    $data['jumlah_tersedia'] = $data['jumlah_eksemplar'] - $dipinjam;

    if ($r->hasFile('sampul')) {
        if ($book->sampul) Storage::disk('public')->delete($book->sampul);
        $data['sampul'] = $r->file('sampul')->store('sampul', 'public');
    } else {
        unset($data['sampul']);
    }

    $book->fill($data)->save();
    return redirect('/buku')->with('pesan', 'Buku disimpan.');
}

    public function destroy(Book $book) {
        if (DB::table('loans')->where('book_id', $book->id)->exists()) {
            return back()->with('pesan', 'Buku punya riwayat pinjaman, tidak bisa dihapus.');
        }
        if ($book->sampul) Storage::disk('public')->delete($book->sampul);
        $book->delete();
        return back()->with('pesan', 'Buku dihapus.');
    }

    public function sampul(Book $book) {
        abort_unless($book->sampul && Storage::disk('public')->exists($book->sampul), 404);
        return response()->file(Storage::disk('public')->path($book->sampul), [
            'Cache-Control' => 'private, max-age=86400',
        ]);
    }
}