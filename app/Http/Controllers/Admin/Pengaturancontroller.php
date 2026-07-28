<?php 

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class PengaturanController extends Controller
{
    public function index()
    {
        $currentUserId = Auth::id();

        $admins = User::all();

        $adminList = $admins->map(function ($admin) use ($currentUserId) {
            $admin->is_current = ($admin->id === $currentUserId);
            return $admin;
        });

        return view('admin.pengaturan', compact('adminList'));
    }

    public function store(Request $request)
    {
        // Proteksi: Hanya Super Admin yang bisa menambah admin baru
        if (Auth::user()->role !== 'super_admin') {
            return back()->with('error', 'Akses ditolak! Hanya Super Admin yang dapat mendaftarkan admin baru.');
        }

        $request->validate([
            'name'     => 'required|string|max:255',
            'nip'      => 'nullable|string|max:50',
            'username' => 'required|string|max:255|unique:users,username',
            'password' => 'required|string|min:6',
        ]);

        User::create([
            'name'     => $request->name,
            'nip'      => $request->nip,
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'role'     => 'admin', // Set role default sebagai admin biasa
        ]);

        return redirect()->route('admin.pengaturan')->with('success', 'Admin baru berhasil didaftarkan!');
    }

    public function destroy(int $id)
    {
        // Proteksi: Hanya Super Admin yang bisa menghapus admin
        if (Auth::user()->role !== 'super_admin') {
            return back()->with('error', 'Akses ditolak! Hanya Super Admin yang dapat menghapus akun admin.');
        }

        // Proteksi agar admin tidak bisa menghapus akunnya sendiri yang sedang aktif login
        if (Auth::id() == $id) {
            return back()->with('error', 'Anda tidak dapat menghapus akun yang sedang Anda gunakan.');
        }

        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->route('admin.pengaturan')->with('success', 'Akun admin berhasil dihapus!');
    }
}