<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\JalanKondisi;

class JalanKondisiController extends Controller
{
    public function index()
    {
        return JalanKondisi::latest()->get();
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_lokasi' => 'required',
            'kecamatan' => 'required|string',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'keterangan' => 'nullable',
            'kategori' => 'required|in:baik,rusak',
            'gambar' => 'required|image|max:5120',
            'video' => 'nullable|file|mimes:mp4,mov,avi|max:51200',
        ]);

        $gambarPath = $request->file('gambar')->store('gambar_jalan', 'public');
        $videoPath = $request->hasFile('video') ? $request->file('video')->store('video_jalan', 'public') : null;

        $jalan = JalanKondisi::create([
            'nama_lokasi' => $validated['nama_lokasi'],
            'kecamatan' => $validated['kecamatan'],
            'latitude' => $validated['latitude'],
            'longitude' => $validated['longitude'],
            'keterangan' => $validated['keterangan'] ?? null,
            'kategori' => $validated['kategori'],
            'gambar' => $gambarPath,
            'video' => $videoPath,
        ]);

        return response()->json($jalan, 201);
    }
}
