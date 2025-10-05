<?php

namespace App\Http\Controllers;

use App\Models\FileUpload;
use App\Models\Pengajuan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class FileUploadController extends Controller
{
    // Admin: Upload file hasil
    public function store(Request $request, Pengajuan $pengajuan)
    {
        if (!Auth::user()->isAdmin() || $pengajuan->status !== 'paid') {
            abort(403);
        }

        $validator = Validator::make($request->all(), [
            'nama_file' => 'required|string|max:255',
            'path_file' => 'required|file|mimes:pdf,zip,xlsx|max:10240',
            'deskripsi' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $path = $request->file('path_file')->store('files/hasil', 'public');

        FileUpload::create([
            'pengajuan_id' => $pengajuan->id,
            'nama_file' => $request->nama_file,
            'path_file' => $path,
            'deskripsi' => $request->deskripsi,
        ]);

        $pengajuan->update(['status' => 'completed']);

        return redirect()->route('dashboard')->with('success', 'File hasil diupload. Pengajuan selesai.');
    }

    // Download file individu
    public function download(FileUpload $fileUpload)
    {
        $path = Storage::disk('public')->path($fileUpload->path_file);
        if (!file_exists($path)) {
            abort(404);
        }
        return response()->download($path, $fileUpload->nama_file);
    }
}
