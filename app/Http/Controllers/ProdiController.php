<?php

namespace App\Http\Controllers;

use App\Models\Prodi;
use Illuminate\Http\Request;

class ProdiController extends Controller
{
    public function index()
    {
        $prodis = Prodi::latest()->get();
        return view('prodis.index', compact('prodis'));
    }

    public function create()
    {
        return view('prodis.create');
    }

    public function store(Request $request)
    {
        $request->validate(['nama_prodi' => 'required|unique:prodis,nama_prodi']);
        Prodi::create(['nama_prodi' => $request->nama_prodi]);
        return redirect()->route('prodis.index')->with('success', 'Prodi ditambahkan.');
    }

    public function show(Prodi $prodi)
    {
        return view('prodis.show', compact('prodi'));
    }

    public function edit(Prodi $prodi)
    {
        return view('prodis.edit', compact('prodi'));
    }

    public function update(Request $request, Prodi $prodi)
    {
        $request->validate(['nama_prodi' => 'required|unique:prodis,nama_prodi,' . $prodi->id]);
        $prodi->update(['nama_prodi' => $request->nama_prodi]);
        return redirect()->route('prodis.index')->with('success', 'Prodi diperbarui.');
    }

    public function destroy(Prodi $prodi)
    {
        $prodi->delete();
        return redirect()->route('prodis.index')->with('success', 'Prodi dihapus.');
    }
}
