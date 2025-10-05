<?php

namespace App\Http\Controllers;

use App\Models\Pengajuan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use ZipArchive;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Response;

class ArsipController extends Controller
{
    // Filter arsip (AJAX untuk update table)
    public function filter(Request $request)
    {
        if (!Auth::user()->isAdmin()) {
            abort(403);
        }

        $validator = Validator::make($request->all(), [
            'filter_type' => 'required|in:harian,bulanan,tahunan',
            'tanggal' => 'required_if:filter_type,harian,bulanan|date',
            'tahun' => 'required_if:filter_type,tahunan|integer|min:2000|max:2100',
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()], 422);
        }

        $query = Pengajuan::where('status', 'completed')->with(['user', 'pembayaran', 'fileUploads']);

        if ($request->filter_type === 'harian') {
            $query->whereDate('tanggal_pengajuan', $request->tanggal);
        } elseif ($request->filter_type === 'bulanan') {
            $tanggal = $request->tanggal;
            $query->whereYear('tanggal_pengajuan', date('Y', strtotime($tanggal)))
                  ->whereMonth('tanggal_pengajuan', date('m', strtotime($tanggal)));
        } elseif ($request->filter_type === 'tahunan') {
            $query->whereYear('tanggal_pengajuan', $request->tahun);
        }

        $arsips = $query->latest()->get();

        return response()->json([
            'arsips' => $arsips->map(function ($arsip) {
                return [
                    'id' => $arsip->id,
                    'judul' => $arsip->judul,
                    'user' => $arsip->user->name,
                    'tanggal' => $arsip->tanggal_pengajuan->format('d/m/Y'),
                    'riwayat' => $this->getRiwayat($arsip),
                    'files' => $arsip->fileUploads->map(function ($file) {
                        return ['nama' => $file->nama_file, 'path' => Storage::url($file->path_file)];
                    }),
                ];
            })
        ]);
    }

    private function getRiwayat($pengajuan)
    {
        $riwayat = [
            ['event' => 'Pengajuan', 'tanggal' => $pengajuan->created_at->format('d/m/Y H:i'), 'detail' => 'Diajukan'],
        ];
        if ($pengajuan->updated_at > $pengajuan->created_at) {
            $riwayat[] = ['event' => 'Verifikasi', 'tanggal' => $pengajuan->updated_at->format('d/m/Y H:i'), 'detail' => 'Status: ' . $pengajuan->status];
        }
        if ($pengajuan->pembayaran) {
            $riwayat[] = ['event' => 'Pembayaran', 'tanggal' => $pengajuan->pembayaran->updated_at->format('d/m/Y H:i'), 'detail' => 'Status: ' . $pengajuan->pembayaran->status];
        }
        if ($pengajuan->fileUploads->count() > 0) {
            $riwayat[] = ['event' => 'Upload Hasil', 'tanggal' => $pengajuan->fileUploads->last()->created_at->format('d/m/Y H:i'), 'detail' => 'Selesai'];
        }
        return $riwayat;
    }
        // Download ZIP arsip berdasarkan filter
    public function downloadZip(Request $request)
    {
        if (!Auth::user()->isAdmin()) {
            abort(403);
        }

        $validator = Validator::make($request->all(), [
            'filter_type' => 'required|in:harian,bulanan,tahunan',
            'tanggal' => 'required_if:filter_type,harian,bulanan|date',
            'tahun' => 'required_if:filter_type,tahunan|integer|min:2000|max:2100',
        ]);

        if ($validator->fails()) {
            abort(400, 'Parameter filter tidak valid.');
        }

        // Query arsip sama seperti filter
        $query = Pengajuan::where('status', 'completed');
        if ($request->filter_type === 'harian') {
            $query->whereDate('tanggal_pengajuan', $request->tanggal);
        } elseif ($request->filter_type === 'bulanan') {
            $tanggal = $request->tanggal;
            $query->whereYear('tanggal_pengajuan', date('Y', strtotime($tanggal)))
                  ->whereMonth('tanggal_pengajuan', date('m', strtotime($tanggal)));
        } elseif ($request->filter_type === 'tahunan') {
            $query->whereYear('tanggal_pengajuan', $request->tahun);
        }

        $arsips = $query->with(['pembayaran', 'fileUploads', 'user'])->get();

        if ($arsips->isEmpty()) {
            abort(404, 'Tidak ada arsip untuk filter ini.');
        }

        // Buat folder temp
        $tempDir = storage_path('app/temp');
        if (!File::exists($tempDir)) {
            File::makeDirectory($tempDir, 0755, true);
        }

        // Buat ZIP
        $zipName = 'arsip_bmkg_' . $request->filter_type . '_' . date('Y-m-d_H-i-s') . '.zip';
        $zipPath = $tempDir . '/' . $zipName;
        $zip = new ZipArchive;
        if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== TRUE) {
            abort(500, 'Gagal membuat ZIP.');
        }

        foreach ($arsips as $arsip) {
            $folderName = 'pengajuan_' . $arsip->id . '_' . Str::slug($arsip->judul);
            $zip->addEmptyDir($folderName);

            // File surat user
            if ($arsip->file_surat) {
                $fullPath = Storage::disk('public')->path($arsip->file_surat);
                if (file_exists($fullPath)) {
                    $zip->addFile($fullPath, $folderName . '/' . basename($arsip->file_surat));
                }
            }

            // File pembayaran
            if ($arsip->pembayaran) {
                if ($arsip->pembayaran->file_ebilling) {
                    $fullPath = Storage::disk('public')->path($arsip->pembayaran->file_ebilling);
                    if (file_exists($fullPath)) $zip->addFile($fullPath, $folderName . '/ebilling.pdf');
                }
                if ($arsip->pembayaran->file_bukti) {
                    $fullPath = Storage::disk('public')->path($arsip->pembayaran->file_bukti);
                    if (file_exists($fullPath)) $zip->addFile($fullPath, $folderName . '/bukti_pembayaran.pdf');
                }
                if ($arsip->pembayaran->file_verifikasi) {
                    $fullPath = Storage::disk('public')->path($arsip->pembayaran->file_verifikasi);
                    if (file_exists($fullPath)) $zip->addFile($fullPath, $folderName . '/verifikasi_pembayaran.pdf');
                }
            }

            // File hasil admin
            foreach ($arsip->fileUploads as $upload) {
                $fullPath = Storage::disk('public')->path($upload->path_file);
                if (file_exists($fullPath)) {
                    $zip->addFile($fullPath, $folderName . '/' . $upload->nama_file);
                }
            }

            // File riwayat teks
            $infoContent = "Riwayat Pengajuan ID: " . $arsip->id . "\nJudul: " . $arsip->judul . "\n:User  " . $arsip->user->name . "\nTanggal Pengajuan: " . $arsip->tanggal_pengajuan->format('d/m/Y') . "\nStatus Akhir: " . $arsip->status . "\nRiwayat Lengkap: " . json_encode($this->getRiwayat($arsip));
            $zip->addFromString($folderName . '/riwayat.txt', $infoContent);
        }

        $zip->close();

        // Download dan hapus temp file
        return response()->download($zipPath)->deleteFileAfterSend(true);
    }
}
