<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengaduan;
use Illuminate\Support\Facades\Auth;

class PengaduanController extends Controller
{
    public function index()
    {
        if (Auth::user()->level == 'masyarakat') {
            $pengaduans = Pengaduan::where('user_id', Auth::id())->orderBy('tg_pengaduan', 'desc')->get();
        } else {
            $pengaduans = Pengaduan::with('user')->orderBy('tg_pengaduan', 'desc')->get();
        }

        return view('pengaduan.index', compact('pengaduans'));
    }

    public function create()
    {
        return view('pengaduan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'isi_laporan' => 'required',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $nama_foto = null;
        if ($request->hasFile('foto')) {
            $nama_foto = time() . '_' . $request->file('foto')->getClientOriginalName();
            $request->file('foto')->move(public_path('uploads'), $nama_foto);
        }

        Pengaduan::create([
            'user_id' => Auth::id(),
            'tg_pengaduan' => now(),
            'isi_laporan' => $request->isi_laporan,
            'foto' => $nama_foto,
            'status' => '0'
        ]);

        return redirect()->route('pengaduan.index')->with('success', 'Laporan berhasil dikirim!');
    }

    public function destroy($id)
    {
        $pengaduan = Pengaduan::findOrFail($id);
        if (Auth::user()->level == 'masyarakat') {
            if ($pengaduan->user_id != Auth::id() || $pengaduan->status != '0') {
                return redirect()->back()->with('error', 'Anda tidak memiliki akses menghapus laporan ini.');
            }
        }

        if ($pengaduan->foto && file_exists(public_path('uploads/' . $pengaduan->foto))) {
            unlink(public_path('uploads/' . $pengaduan->foto));
        }

        $pengaduan->delete();
        return redirect()->route('pengaduan.index')->with('success', 'Laporan berhasil dihapus.');
    }
}
