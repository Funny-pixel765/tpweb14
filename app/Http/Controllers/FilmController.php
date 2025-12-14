<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class FilmController extends Controller
{
    private $apiUrl = 'http://127.0.0.1:3000/films';

    // Tampilkan semua film + form edit jika ada
    public function index(Request $request)
    {
        $response = Http::get($this->apiUrl);
        $films = $response->json()['data'] ?? [];

        $editFilm = null;
        if ($request->has('edit')) {
            $id = $request->query('edit');
            $resp = Http::get("{$this->apiUrl}/{$id}");
            $editFilm = $resp->json()['data'] ?? null;
        }

        return view('films', compact('films', 'editFilm'));
    }

    // Tambah film baru
    public function store(Request $request)
    {
        $data = $request->only(['nama', 'deskripsi', 'tanggal_rilis', 'rating']);
        Http::post($this->apiUrl, $data);

        return redirect('/films');
    }

    // Update film
    public function update(Request $request, $id)
    {
        $data = $request->only(['nama', 'deskripsi', 'tanggal_rilis', 'rating']);
        Http::put("{$this->apiUrl}/{$id}", $data);

        return redirect('/films');
    }

    // Hapus film
    public function destroy($id)
    {
        Http::delete("{$this->apiUrl}/{$id}");
        return redirect('/films');
    }
}
