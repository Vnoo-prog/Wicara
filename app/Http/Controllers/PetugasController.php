<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class PetugasController extends Controller
{
    public function index()
    {
        $petugas = User::where('level', 'petugas')->get();
        return view('petugas.index', compact('petugas'));
    }

    public function create()
    {
        return view('petugas.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nik' => 'required|unique:users',
            'nama' => 'required',
            'username' => 'required|unique:users,username',
            'password' => 'required',
            'telp' => 'required'
        ]);

        User::create([
            'nik' => $request->nik,
            'nama' => $request->nama,
            'username' => $request->username,
            'password' => $request->password,
            'telp' => $request->telp,
            'level' => 'petugas'
        ]);

        return redirect()->route('petugas.index')->with('success', 'Petugas berhasil ditambahkan!');
    }

    public function destroy($id)
    {
        User::findOrFail($id)->delete();
        return redirect()->route('petugas.index')->with('success', 'Akun petugas berhasil dihapus!');
    }
}