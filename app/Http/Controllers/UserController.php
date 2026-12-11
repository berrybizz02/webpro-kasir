<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * Kelola Pengguna (khusus Super Admin): tambah, ubah, hapus akun Kasir / Admin / Super Admin.
 */
class UserController extends Controller
{
    private const ROLE = [0 => 'Kasir', 1 => 'Admin', 2 => 'Super Admin'];

    private function rules(?string $id = null): array
    {
        return [
            'nama' => 'required|max:255',
            'email' => ['required', 'email', 'max:255', Rule::unique('user', 'email')->ignore($id)],
            'hp' => 'nullable|max:13',
            'role' => 'required|in:0,1,2',
            'status' => 'required|in:0,1',
            'password' => [$id ? 'nullable' : 'required', 'min:6', 'max:100'],
        ];
    }

    public function index()
    {
        return view('backend.pengguna.index', [
            'judul' => 'Kelola Pengguna',
            'index' => User::orderBy('role', 'desc')->orderBy('nama')->get(),
            'peran' => self::ROLE,
        ]);
    }

    public function create()
    {
        return view('backend.pengguna.form', ['judul' => 'Tambah Pengguna', 'item' => null, 'peran' => self::ROLE]);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules());
        User::create($data); // password di-hash otomatis oleh cast 'hashed' pada model User

        return redirect()->route('backend.pengguna.index')->with('success', 'Data berhasil tersimpan');
    }

    public function show(string $id)
    {
        return redirect()->route('backend.pengguna.index');
    }

    public function edit(string $id)
    {
        return view('backend.pengguna.form', [
            'judul' => 'Ubah Pengguna',
            'item' => User::findOrFail($id),
            'peran' => self::ROLE,
        ]);
    }

    public function update(Request $request, string $id)
    {
        $user = User::findOrFail($id);
        $data = $request->validate($this->rules($id));

        // jangan sampai super admin menurunkan / menonaktifkan akunnya sendiri
        if ($user->id === auth()->id() && ((int) $data['role'] !== 2 || (int) $data['status'] !== 1)) {
            return back()->withInput()->with('error', 'Akun Anda sendiri tidak boleh diturunkan atau dinonaktifkan');
        }

        if (empty($data['password'])) {
            unset($data['password']); // kosong = password tidak diganti
        }

        $user->update($data);

        return redirect()->route('backend.pengguna.index')->with('success', 'Data berhasil diperbaharui');
    }

    public function destroy(string $id)
    {
        $user = User::findOrFail($id);

        if ($user->id === auth()->id()) {
            return back()->with('error', 'Akun yang sedang dipakai tidak bisa dihapus');
        }

        try {
            $user->delete();
        } catch (QueryException $e) {
            // user sudah pernah mencatat transaksi -> tidak boleh dihapus agar riwayat tetap utuh
            return back()->with('error', 'Pengguna sudah memiliki riwayat transaksi, nonaktifkan saja (ubah status)');
        }

        return redirect()->route('backend.pengguna.index')->with('success', 'Data berhasil dihapus');
    }
}
