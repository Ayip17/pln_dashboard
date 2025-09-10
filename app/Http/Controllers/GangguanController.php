<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Gangguan;

class GangguanController extends Controller
{
    public function index()
    {
        $total = Gangguan::count();
        $selesai = Gangguan::where('status', 'Selesai')->count();
        $proses = Gangguan::where('status', 'Proses')->count();
        $gangguan = Gangguan::all(); // ambil semua data

        return view('dashboard', compact('total', 'selesai', 'proses', 'gangguan'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'pelanggan' => 'required|string|max:100',
            'jenis_gangguan' => 'required|string|max:100',
            'tanggal' => 'required|date',
            'status' => 'required|in:Proses,Selesai',
        ]);

        \App\Models\Gangguan::create([
            'pelanggan' => $request->pelanggan,
            'jenis_gangguan' => $request->jenis_gangguan,
            'tanggal' => $request->tanggal,
            'status' => $request->status,
        ]);

        return redirect()->route('gangguan.index')->with('success', 'Data gangguan berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $gangguan = Gangguan::findOrFail($id);
        $gangguan->pelanggan = $request->pelanggan;
        $gangguan->jenis_gangguan = $request->jenis_gangguan;
        $gangguan->tanggal = $request->tanggal;
        $gangguan->status = $request->status;
        $gangguan->save();

        return redirect()->route('gangguan.index')->with('success', 'Data berhasil diupdate!');
    }
    public function destroy($id)
    {
        $gangguan = Gangguan::findOrFail($id);
        $gangguan->delete();

        return redirect()->route('gangguan.index')->with('success', 'Data berhasil dihapus!');
    }
}
