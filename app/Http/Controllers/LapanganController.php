<?php

namespace App\Http\Controllers;

use Storage;
use App\Models\Lapangan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage as FacadesStorage;

class LapanganController extends Controller
{
    public function index()
    {
        $lapangans = Lapangan::all();
        if (Auth::user()->role === 'admin') {
            return view('admin.lapangan.index', compact('lapangans'));
        } else {
            return view('lapangan.index', compact('lapangans'));
        }
    }

    public function create()
    {
        return view('admin.lapangan.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|string',
            'harga_per_jam' => 'required|numeric',
            'status' => 'required|in:tersedia,penuh',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);
        
        if ($request->hasFile('gambar')) {
            $gambar = $request->file('gambar');
            $gambarPath = $gambar->store('uploads/lapangan', 'public');
            $data['gambar'] = basename($gambarPath);
        }

        Lapangan::create($data);

        return redirect()->route('lapangan.index')->with('success', 'Lapangan ditambahkan.');
    }

    public function edit(Lapangan $lapangan)
    {
        return view('admin.lapangan.edit', compact('lapangan'));
    }

    public function update(Request $request, Lapangan $lapangan)
    {
        $data = $request->validate([
            'nama' => 'required',
            'harga_per_jam' => 'required|numeric',
            'status' => 'required|in:tersedia,penuh',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        if ($request->hasFile('gambar')) {
            // Delete old image if exists
            if ($lapangan->gambar && FacadesStorage::disk('public')->exists('uploads/lapangan/' . $lapangan->gambar)) {
                FacadesStorage::disk('public')->delete('uploads/lapangan/' . $lapangan->gambar);
            }
            $gambar = $request->file('gambar');
            $gambarPath = $gambar->store('uploads/lapangan', 'public');
            $data['gambar'] = basename($gambarPath);
        } else {
            unset($data['gambar']);
        }

        $lapangan->update($data);
        return redirect()->route('lapangan.index')->with('success', 'Lapangan diperbarui.');
    }

    public function destroy(Lapangan $lapangan)
    {
        if ($lapangan->gambar && FacadesStorage::disk('public')->exists('uploads/lapangan/' . $lapangan->gambar)) {
            FacadesStorage::disk('public')->delete('uploads/lapangan/' . $lapangan->gambar);
        }
        $lapangan->delete();
        return redirect()->route('lapangan.index')->with('success', 'Lapangan dihapus.');
    }
}