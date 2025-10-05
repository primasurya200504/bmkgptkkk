<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\Pengajuan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class PembayaranController extends Controller
{
    // Admin: Upload e-billing
    public function uploadEbilling(Request $request, Pengajuan $pengajuan)
    {
        if (!Auth::user()->isAdmin() || $pengajuan->status !== 'verified') {
            abort(403);
        }

        $request->validate([
            'file_ebilling' => 'required|file|mimes:pdf|max:2048',
            'nominal' => 'required|numeric|min:0',
        ]);

        $path = $request->file('file_ebilling')->store('files/ebilling', 'public');

        $pembayaran = Pembayaran::updateOrCreate(
            ['pengajuan_id' => $pengajuan->id],
            [
                'file_ebilling' => $path,
                'nominal' => $request->nominal,
                'status' => 'pending',
            ]
        );

        $pengajuan->update(['status' => 'paid']);

        return redirect()->route('dashboard')->with('success', 'E-billing diupload. User bisa upload bukti.');
    }

    // User: Upload bukti pembayaran
    public function uploadBukti(Request $request, Pengajuan $pengajuan)
    {
        if (Auth::id() !== $pengajuan->user_id || $pengajuan->status !== 'paid') {
            abort(403);
        }

        $request->validate([
            'file_bukti' => 'required|file|mimes:pdf,jpg,png|max:5120',
        ]);

        $path = $request->file('file_bukti')->store('files/bukti', 'public');

        $pembayaran = $pengajuan->pembayaran()->firstOrCreate([]);
        $pembayaran->update(['file_bukti' => $path]);

        return redirect()->route('dashboard')->with('success', 'Bukti diupload. Menunggu verifikasi admin.');
    }

    // Admin: Verifikasi pembayaran
    public function verify(Request $request, Pembayaran $pembayaran)
    {
        if (!Auth::user()->isAdmin()) {
            abort(403);
        }

        $request->validate([
            'status' => 'required|in:verified,rejected',
            'file_verifikasi' => 'nullable|file|mimes:pdf|max:2048',
        ]);

        $path = null;
        if ($request->hasFile('file_verifikasi')) {
            $path = $request->file('file_verifikasi')->store('files/verifikasi', 'public');
        }

        $pembayaran->update([
            'status' => $request->status,
            'file_verifikasi' => $path,
        ]);

        $pengajuan = $pembayaran->pengajuan;
        if ($request->status === 'verified') {
            $pengajuan->update(['status' => 'paid']);  // Siap upload hasil
            return redirect()->route('dashboard')->with('success', 'Pembayaran diverifikasi. Lanjut upload data.');
        }

        $pengajuan->update(['status' => 'rejected']);
        return redirect()->route('dashboard')->with('success', 'Pembayaran ditolak.');
    }
}
