<?php

namespace App\Http\Controllers;

use App\Models\Panduan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class PanduanController extends Controller
{
    // Admin: Tambah panduan
    public function store(Request $request)
    {
        if (!Auth::user()->isAdmin()) {
            abort(403);
        }

        $validator = Validator::make($request->all(), [
            'judul' => 'required|string|max:255',
            'isi' => 'required|string',
            'file_panduan' => 'nullable|file|mimes:pdf|max:2048',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $path = null;
        if ($request->hasFile('file_panduan')) {
            $path = $request->file('file_panduan')->store('files/panduan', 'public');
        }

        Panduan::create([
            'judul' => $request->judul,
            'isi' => $request->isi,
            'file_panduan' => $path,
        ]);

        return redirect()->route('dashboard')->with('success', 'Panduan baru ditambahkan.');
    }

    // Admin: Update panduan
    public function update(Request $request, Panduan $panduan)
    {
        if (!Auth::user()->isAdmin()) {
            abort(403);
        }

        $validator = Validator::make($request->all(), [
            'judul' => 'required|string|max:255',
            'isi' => 'required|string',
            'file_panduan' => 'nullable|file|mimes:pdf|max:2048',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        if ($request->hasFile('file_panduan')) {
            if ($panduan->file_panduan) {
                Storage::disk('public')->delete($panduan->file_panduan);
            }
            $panduan->file_panduan = $request->file('file_panduan')->store('files/panduan', 'public');
        }

        $panduan->update([
            'judul' => $request->judul,
            'isi' => $request->isi,
        ]);

        return redirect()->route('dashboard')->with('success', 'Panduan diupdate.');
    }

    // Admin: Hapus panduan
    public function destroy(Panduan $panduan)
    {
        if (!Auth::user()->isAdmin()) {
            abort(403);
        }

        if ($panduan->file_panduan) {
            Storage::disk('public')->delete($panduan->file_panduan);
        }

        $panduan->delete();

        return redirect()->route('dashboard')->with('success', 'Panduan dihapus.');
    }
}
