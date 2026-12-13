<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::query();

        if ($request->has('cari')) {
            $query->where('name', 'like', '%' . $request->cari . '%')
                ->orWhere('email', 'like', '%' . $request->cari . '%');
        }

        $pengguna = $query->latest()->get();

        return view('admin.pengguna.index', compact('pengguna'));
    }

    public function updateRole(Request $request, $id): RedirectResponse
{
    $request->validate([
        'role' => ['required', 'in:admin,user'],
    ]);

    $pengguna = User::findOrFail($id);
    $pengguna->role = $request->role;
    $pengguna->save();

    return redirect()->route('admin.pengguna.index')
        ->with('success', 'Role pengguna berhasil diperbarui.');
}

public function destroy($id): RedirectResponse
{
    $pengguna = User::findOrFail($id);

    if ($pengguna->role === 'admin') {
        return redirect()->route('admin.pengguna.index')
            ->with('error', 'Akun Admin tidak dapat dihapus.');
    }

    if (auth()->id() == $pengguna->id) {
        return redirect()->route('admin.pengguna.index')
            ->with('error', 'Anda tidak dapat menghapus akun sendiri.');
    }

    $pengguna->delete();

    return redirect()->route('admin.pengguna.index')
        ->with('success', 'Pengguna berhasil dihapus.');
}
}
