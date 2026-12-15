<?php
namespace App\Http\Controllers;

use App\Models\{Member, User};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class MemberController extends Controller
{
    public function index(Request $r) {
        $members = Member::when($r->cari, fn ($q, $c) => $q
            ->where('nama', 'like', "%$c%")->orWhere('nomor_anggota', 'like', "%$c%"))
            ->orderBy('nama')->get();
        return view('anggota.index', compact('members'));
    }

    public function form(Member $member) { return view('anggota.form', compact('member')); }

    public function save(Request $r, Member $member) {
        $data = $r->validate([
            'nomor_anggota' => ['required',
                Rule::unique('members')->ignore($member->id),
                Rule::unique('users', 'username')->ignore($member->user_id)],
            'nama' => 'required', 'kelas' => 'nullable', 'kontak' => 'nullable',
            'status' => 'required|in:aktif,nonaktif',
        ]);
        DB::transaction(function () use ($data, $member) {
            $akun = ['name' => $data['nama'], 'username' => $data['nomor_anggota']];
            if ($member->exists) {
                User::findOrFail($member->user_id)->forceFill($akun)->save();
            } else {
                $member->user_id = User::forceCreate($akun + ['password' => 'rahasia123'])->id;
            }
            $member->fill($data)->save();
        });
        return redirect('/anggota')->with('pesan', 'Anggota disimpan.');
    }

    public function destroy(Member $member) {
        if (DB::table('loans')->where('member_id', $member->id)->exists()) {
            return back()->with('pesan', 'Anggota punya riwayat pinjaman, tidak bisa dihapus.');
        }
        $member->delete();
        User::destroy($member->user_id);
        return back()->with('pesan', 'Anggota dihapus.');
    }
}