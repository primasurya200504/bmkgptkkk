<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Pengajuan;
use App\Models\User;
use App\Models\Panduan;
use App\Models\FileUpload;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        if ($user->isAdmin()) {
            $pengajuans = Pengajuan::with(['user', 'pembayaran', 'fileUploads'])->latest()->get();
            $users = User::where('role', 'user')->get();  // Hanya user biasa untuk manajemen
            $panduans = Panduan::all();
            $arsips = Pengajuan::where('status', 'completed')->with(['user', 'pembayaran', 'fileUploads'])->latest()->get();
            return view('admin-dashboard', compact('pengajuans', 'users', 'panduans', 'arsips'));
        } else {
            $pengajuans = $user->pengajuans()->with(['pembayaran', 'fileUploads'])->latest()->get();
            $panduans = Panduan::all();
            return view('user-dashboard', compact('pengajuans', 'panduans'));
        }
    }
}
