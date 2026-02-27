<?php

namespace App\Http\Controllers;

use App\Models\Media;
use Illuminate\Http\Request;

class MediaController extends Controller
{
    public function index()
    {
        $media = Media::orderBy('created_at', 'desc')->paginate(10);
        return view('media.index', compact('media'));
    }

    public function create()
    {
        return view('media.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nomor' => 'required|unique:media', // nomor harus unique
            'tanggal' => 'required|date',
            'nama_media' => 'required',
            'nama_redaksi' => 'required',
            'nomor_hp' => 'required',
            'keterangan' => 'nullable'
        ]);

        Media::create($request->all());

        return redirect()->route('media.index')
            ->with('success', 'Data media berhasil ditambahkan.');
    }

    public function edit(Media $media)
    {
        return view('media.edit', compact('media'));
    }

    public function update(Request $request, Media $media)
    {
        $request->validate([
            'nomor' => 'required|unique:media,nomor,' . $media->id,
            'tanggal' => 'required|date',
            'nama_media' => 'required',
            'nama_redaksi' => 'required',
            'nomor_hp' => 'required',
            'keterangan' => 'nullable'
        ]);

        $media->update($request->all());

        return redirect()->route('media.index')
            ->with('success', 'Data media berhasil diupdate.');
    }

    public function destroy(Media $media)
    {
        $media->delete();

        return redirect()->route('media.index')
            ->with('success', 'Data media berhasil dihapus.');
    }

    public function print($id)
    {
        $media = Media::findOrFail($id);
        return view('media.print', compact('media'));
    }

    public function printAll()
    {
        $media = Media::orderBy('created_at', 'desc')->get();
        return view('media.print-all', compact('media'));
    }
}