<?php


namespace App\Http\Controllers;

use App\Models\Ekstrakurikuler;
use Illuminate\Http\Request;

class EkstrakulikulerController extends Controller
{
    public function index()
    {
        $ekskuls = Ekstrakurikuler::all()->groupBy('kategori');
        return view('homepage.index', compact('ekskuls'));
    }

    public function show($id)
    {
        $ekskul = Ekstrakulikuler::findOrFail($id);
        return view('ekskul.show', compact('ekskul'));
    }

    public function create()
    {
        return view('admin.ekskul.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'kategori' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'pembina' => 'required|string|max:255',
            'jadwal' => 'required|string|max:255',
            'tempat' => 'required|string|max:255',
            'gambar' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')->store('ekskul', 'public');
        }

        Ekstrakulikuler::create($validated);

        return redirect()->route('dashboard')->with('success', 'Ekstrakulikuler berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $ekskul = Ekstrakulikuler::findOrFail($id);
        return view('admin.ekskul.edit', compact('ekskul'));
    }

    public function update(Request $request, $id)
    {
        $ekskul = Ekstrakulikuler::findOrFail($id);

        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'kategori' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'pembina' => 'required|string|max:255',
            'jadwal' => 'required|string|max:255',
            'tempat' => 'required|string|max:255',
            'gambar' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')->store('ekskul', 'public');
        }

        $ekskul->update($validated);

        return redirect()->route('dashboard')->with('success', 'Ekstrakulikuler berhasil diupdate!');
    }

    public function destroy($id)
    {
        $ekskul = Ekstrakulikuler::findOrFail($id);
        $ekskul->delete();

        return redirect()->route('dashboard')->with('success', 'Ekstrakulikuler berhasil dihapus!');
    }
}