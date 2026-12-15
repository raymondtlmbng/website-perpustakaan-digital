<?php
namespace App\Http\Controllers;

use App\Models\{Member, User};
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index() {
        return view('akun.index', ['users' => User::orderBy('role')->orderBy('name')->get()]);
    }

    public function form(User $user) { return view('akun.form', compact('user')); }

    public function save(Request $r, User $user) {
        $data = $r->validate([
            'name' => 'required',
            'username' => ['required', Rule::unique('users')->ignore($user->id)],
            'role' => 'required|in:admin,petugas,anggota',
            'password' => [$user->exists ? 'nullable' : 'required', 'min:6'],
        ]);

        // peran akun sendiri dan akun anggota tidak boleh diubah
        if ($user->exists && ($user->id === auth()->id() || Member::where('user_id', $user->id)->exists())) {
            $data['role'] = $user->role;
        }

        $user->name = $data['name'];
        $user->username = $data['username'];
        $user->role = $data['role'];
        if (! empty($data['password'])) $user->password = $data['password'];
        $user->save();

        return redirect('/akun')->with('pesan', 'Akun disimpan.');
    }

    public function destroy(User $user) {
        if ($user->id === auth()->id()) return back()->with('pesan', 'Tidak bisa menghapus akun sendiri.');
        if (Member::where('user_id', $user->id)->exists()) {
            return back()->with('pesan', 'Akun anggota dihapus lewat menu Anggota.');
        }
        $user->delete();
        return back()->with('pesan', 'Akun dihapus.');
    }
}