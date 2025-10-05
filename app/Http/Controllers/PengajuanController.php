<?php

namespace App\Http\Controllers;

use App\Models\Pengajuan;
use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class PengajuanController extends Controller
{
    // User: Ajukan pengajuan baru
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'file_surat' => 'nullable|file|mimes:pdf,doc,docx|max:5120',
            'tanggal_pengajuan' => 'required|date',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $path = null;
        if ($request->hasFile('file_surat')) {
            $path = $request->file('file_surat')->store('files/surat', 'public');
        }

        Pengajuan::create([
            'user_id' => Auth::id(),
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'file_surat' => $path,
            'tanggal_pengajuan' => $request->tanggal_pengajuan,
            'status' => 'pending',
        ]);

        return redirect()->route('dashboard')->with('success', 'Pengajuan berhasil diajukan! Menunggu verifikasi admin.');
    }

    // Admin: Verifikasi (terima/tolak dengan alasan)
    public function verify(Request $request, Pengajuan $pengajuan)
    {
        if (!Auth::user()->isAdmin()) {
            abort(403);
        }

        $request->validate([
            'status' => 'required|in:verified,rejected',
            'alasan' => 'required_if:status,rejected|string|max:500',
        ]);

        $pengajuan->update([
            'status' => $request->status,
            'alasan_tolak' => $request->status === 'rejected' ? $request->alasan : null,
        ]);

        if ($request->status === 'verified') {
            Pembayaran::firstOrCreate(['pengajuan_id' => $pengajuan->id]);
            return redirect()->route('dashboard')->with('success', 'Pengajuan diverifikasi. Lanjut ke pembayaran.');
        }

        return redirect()->route('dashboard')->with('success', 'Pengajuan ditolak dengan alasan: ' . $request->alasan);
    }

    // User: Resubmit jika ditolak
    public function resubmit(Request $request, Pengajuan $pengajuan)
    {
        if (Auth::id() !== $pengajuan->user_id || $pengajuan->status !== 'rejected') {
            abort(403);
        }

        $request->validate([
            'file_surat' => 'required|file|mimes:pdf,doc,docx|max:5120',
        ]);

        if ($pengajuan->file_surat) {
            Storage::disk('public')->delete($pengajuan->file_surat);
        }

        $path = $request->file('file_surat')->store('files/surat', 'public');

        $pengajuan->update([
            'file_surat' => $path,
            'status' => 'pending',
            'alasan_tolak' => null,
        ]);

        return redirect()->route('dashboard')->with('success', 'File berhasil dikirim ulang!');
    }
}
