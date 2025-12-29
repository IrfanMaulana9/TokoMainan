<?php

namespace App\Http\Controllers;

use App\Models\Mainan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MainanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $mainans = Mainan::all();

        // Cek apakah request datang dari URL admin
        if (request()->is('admin/*')) {
            // Jika ya, tampilkan view admin
            return view('admin.mainans.index', compact('mainans'));
        } else {
            // Jika tidak, tampilkan view public
            return view('public.mainans.index', compact('mainans'));
        }
    }

    public function catalog()
    {
        $search = request('search');
        $kategori = request('kategori');

        $query = Mainan::query();

        if ($search) {
            $query->where('nama', 'like', "%{$search}%")
                  ->orWhere('deskripsi', 'like', "%{$search}%");
        }

        if ($kategori) {
            $query->where('kategori', $kategori);
        }

        $mainans = $query->paginate(12);
        $categories = Mainan::distinct()->pluck('kategori');

        return view('public.mainans.catalog', compact('mainans', 'categories', 'search', 'kategori'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Mainan::distinct()->pluck('kategori')->filter()->values();
        return view('admin.mainans.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Ambil data yang sudah tervalidasi saja, ini lebih aman
        $validatedData = $request->validate([
            'nama' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'harga' => 'required|integer',
            'stok' => 'required|integer',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'kategori' => 'required|string|max:255',
            'featured' => 'nullable|boolean',
        ]);

        // Cek jika ada file gambar yang di-upload
        if ($request->hasFile('gambar')) {
            // Simpan gambar dan dapatkan path permanennya
            $path = $request->file('gambar')->store('mainans', 'public');
            // Masukkan path yang benar ke dalam data yang akan disimpan
            $validatedData['gambar'] = $path;
        }

        Mainan::create($validatedData);

        return redirect()->route('admin.mainans.index')->with('success', 'Mainan berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $mainan = Mainan::findOrFail($id);
        return view('public.mainans.show', compact('mainan'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Mainan $mainan)
    {
        $categories = Mainan::distinct()->pluck('kategori')->filter()->values();
        return view('admin.mainans.edit', compact('mainan', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Mainan $mainan)
    {
        $validatedData = $request->validate([
            'nama' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'harga' => 'required|integer',
            'stok' => 'required|integer',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'kategori' => 'required|string|max:255',
            'featured' => 'nullable|boolean',
        ]);

        if ($request->hasFile('gambar')) {
            if ($mainan->gambar) {
                Storage::disk('public')->delete($mainan->gambar);
            }
            $path = $request->file('gambar')->store('mainans', 'public');
            $validatedData['gambar'] = $path;
        }

        $mainan->update($validatedData);

        return redirect()->route('admin.mainans.index')->with('success', 'Data mainan berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Mainan $mainan)
    {
        //// Hapus data
        $mainan->delete();
        // Arahkan kembali ke halaman daftar admin dengan pesan sukses
        return redirect()->route('admin.mainans.index')
                         ->with('success', 'Mainan berhasil dihapus.');
    }
}
