<?php

namespace App\Http\Controllers;

use App\Models\Peminjam;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PeminjamController extends Controller
{
    public function index()
    {
        $peminjams = Peminjam::all();
        return view('peminjams.index', compact('peminjams'));
    }

    public function create()
    {
        return view('peminjams.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'alamat' => 'required|string',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'jumlah_pinjam' => 'required|numeric',
        ]);

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('fotos', 'public');
        }

        Peminjam::create($validated);

        return redirect()->route('peminjams.index')->with('success', 'Data peminjam berhasil ditambahkan.');
    }

    public function show(Peminjam $peminjam)
    {
        return view('peminjams.show', compact('peminjam'));
    }

    public function edit(Peminjam $peminjam)
    {
        return view('peminjams.edit', compact('peminjam'));
    }

    public function update(Request $request, Peminjam $peminjam)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'alamat' => 'required|string',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'jumlah_pinjam' => 'required|numeric',
        ]);

        if ($request->hasFile('foto')) {
            // Hapus foto lama jika ada
            if ($peminjam->foto && Storage::disk('public')->exists($peminjam->foto)) {
                Storage::disk('public')->delete($peminjam->foto);
            }

            $validated['foto'] = $request->file('foto')->store('fotos', 'public');
        }

        $peminjam->update($validated);

        return redirect()->route('peminjams.index')->with('success', 'Data peminjam berhasil diperbarui.');
    }

    public function destroy(Peminjam $peminjam)
    {
        if ($peminjam->foto && Storage::disk('public')->exists($peminjam->foto)) {
            Storage::disk('public')->delete($peminjam->foto);
        }

        $peminjam->delete();

        return redirect()->route('peminjams.index')->with('success', 'Data peminjam berhasil dihapus.');
    }
}
