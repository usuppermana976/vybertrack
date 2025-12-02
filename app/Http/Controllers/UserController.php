<?php
namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller {
    
    public function index() {
        $users = User::latest()->paginate(10);
        return view('users.index', compact('users'));
    }

    public function destroy(User $user) {
        // 1. KEAMANAN: Cek apakah yang menghapus adalah ADMIN (ID 1)
        if (auth()->id() !== 1) {
            abort(403, 'AKSES DITOLAK: Anda bukan Supervisor/Admin!');
        }

        // 2. KEAMANAN: Admin tidak boleh menghapus dirinya sendiri
        if ($user->id === 1) {
            return back()->with('error', 'Admin Utama (Supervisor) tidak bisa dihapus!');
        }

        $user->delete();
        return back()->with('success', 'User berhasil dihapus.');
    }
}