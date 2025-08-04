<?php

namespace App\Http\Controllers;

use App\Models\Cicilan;
use App\Models\Peminjam;
use Illuminate\Http\Request;

class CicilanController extends Controller
{
    /**
     * Tampilkan semua data cicilan.
     */
    public function index()
    {
        $cicilans = Cicilan::with('peminjam')->latest()->get();
        return view('cicilans.index', compact('cicilans'));
    }

    /**
     * Tampilkan form tambah cicilan baru.
     */
    public function create()
    {
        $peminjams = Peminjam::all();
        return view('cicilans.create', compact('peminjams'));
    }

    /**
     * Simpan data cicilan baru.
     */
    public function store(Request $request)
    {
        $request->validate([
            'peminjam_id' => 'required|exists:peminjams,id',
            'tanggal_bayar' => 'required|date',
            'jumlah' => 'required|numeric|min:1',
            'keterangan' => 'nullable|string|max:255',
        ]);

        Cicilan::create($request->all());

        return redirect()->route('cicilans.index')->with('success', 'Data cicilan berhasil ditambahkan.');
    }

    /**
     * Tampilkan detail cicilan.
     */
    public function show(string $id)
    {
        $cicilan = Cicilan::with('peminjam')->findOrFail($id);
        return view('cicilans.show', compact('cicilan'));
    }

    /**
     * Tampilkan form edit cicilan.
     */
    public function edit(string $id)
    {
        $cicilan = Cicilan::findOrFail($id);
        $peminjams = Peminjam::all();
        return view('cicilans.edit', compact('cicilan', 'peminjams'));
    }

    /**
     * Proses update cicilan.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'peminjam_id' => 'required|exists:peminjams,id',
            'tanggal_bayar' => 'required|date',
            'jumlah' => 'required|numeric|min:1',
            'keterangan' => 'nullable|string|max:255',
        ]);

        $cicilan = Cicilan::findOrFail($id);
        $cicilan->update($request->all());

        return redirect()->route('cicilans.index')->with('success', 'Data cicilan berhasil diperbarui.');
    }

    /**
     * Hapus data cicilan.
     */
    public function destroy(string $id)
    {
        $cicilan = Cicilan::findOrFail($id);
        $cicilan->delete();

        return redirect()->route('cicilans.index')->with('success', 'Data cicilan berhasil dihapus.');
    }
}
