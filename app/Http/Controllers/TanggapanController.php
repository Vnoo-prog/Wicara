<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengaduan;
use App\Models\Tanggapan;
use Illuminate\Support\Facades\Auth;

class TanggapanController extends Controller
{
    public function show($id)
    {
        $pengaduan = Pengaduan::with(['user', 'tanggapans.user'])->findOrFail($id);
        return view('pengaduan.show', compact('pengaduan'));
    }

    public function store(Request $request, $id)
    {
        $request->validate([
            'tanggapan' => 'required',
            'status' => 'required'
        ]);

        $pengaduan = Pengaduan::findOrFail($id);
        $pengaduan->update(['status' => $request->status]);
        $pengaduan = Pengaduan::findOrFail($id);

        if ($pengaduan->status == 'selesai') {
            return redirect()->back()->with('error', 'Laporan sudah selesai, tidak bisa menambah tanggapan.');
        }

        Tanggapan::create([
            'pengaduan_id' => $id,
            'user_id' => Auth::id(),
            'tg_tanggapan' => now(),
            'isi_tanggapan' => $request->tanggapan
        ]);

        return redirect()->back()->with('success', 'Tanggapan berhasil dikirim!');
    }
}
