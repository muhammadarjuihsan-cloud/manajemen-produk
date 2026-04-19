<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produk;

class ProdukController extends Controller
{
    public function index()
    {
        $data = Produk::all();
        return view('tiktok.index', compact('data'));
    }

    public function create()
    {
        return view('tiktok.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'harga' => 'required|numeric',
            'deskripsi' => 'nullable'
        ]);

        Produk::create($request->all());

        return redirect()->route('produk.index')
            ->with('success', 'Data berhasil ditambahkan');
    }

    public function edit($id)
    {
        $data = Produk::findOrFail($id);
        return view('tiktok.edit', compact('data'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required',
            'harga' => 'required|numeric',
            'deskripsi' => 'nullable'
        ]);

        $data = Produk::findOrFail($id);
        $data->update($request->all());

        return redirect()->route('produk.index')
            ->with('success', 'Data berhasil diupdate');
    }

    public function destroy($id)
    {
        Produk::findOrFail($id)->delete();

        return redirect()->route('produk.index')
            ->with('success', 'Data berhasil dihapus');
    }
}
