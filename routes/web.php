     <?php

     use Illuminate\Support\Facades\Route;
     use App\Http\Controllers\DashboardController;
     use App\Http\Controllers\PengajuanController;
     use App\Http\Controllers\PembayaranController;
     use App\Http\Controllers\PanduanController;
     use App\Http\Controllers\FileUploadController;
     use App\Http\Controllers\ArsipController;
     use App\Http\Controllers\UserController;  // Import benar, tanpa spasi

     use Illuminate\Support\Facades\Auth;

     // Public routes
     Route::get('/', function () {
         return view('welcome');
     })->name('home');

     // Auth routes dari Breeze
     require __DIR__.'/auth.php';

     // Protected routes (semua butuh auth)
     Route::middleware(['auth'])->group(function () {
         Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

         // Pengajuan
         Route::post('/pengajuan/store', [PengajuanController::class, 'store'])->name('pengajuan.store');
         Route::post('/pengajuan/{pengajuan}/verify', [PengajuanController::class, 'verify'])->name('pengajuan.verify');
         Route::post('/pengajuan/{pengajuan}/resubmit', [PengajuanController::class, 'resubmit'])->name('pengajuan.resubmit');

         // Pembayaran
         Route::post('/pembayaran/{pengajuan}/upload-ebilling', [PembayaranController::class, 'uploadEbilling'])->name('pembayaran.upload-ebilling');
         Route::post('/pembayaran/{pengajuan}/upload-bukti', [PembayaranController::class, 'uploadBukti'])->name('pembayaran.upload-bukti');
         Route::post('/pembayaran/{pembayaran}/verify', [PembayaranController::class, 'verify'])->name('pembayaran.verify');

         // Panduan (admin only)
         Route::middleware('role:admin')->group(function () {
             Route::post('/panduan/store', [PanduanController::class, 'store'])->name('panduan.store');
             Route::post('/panduan/{panduan}/update', [PanduanController::class, 'update'])->name('panduan.update');
             Route::delete('/panduan/{panduan}', [PanduanController::class, 'destroy'])->name('panduan.destroy');
         });

         // File Upload (admin only)
         Route::middleware('role:admin')->group(function () {
             Route::post('/file-upload/{pengajuan}/store', [FileUploadController::class, 'store'])->name('file-upload.store');
             Route::get('/file-upload/{fileUpload}/download', [FileUploadController::class, 'download'])->name('file-upload.download');
         });

         // Arsip (admin only)
         Route::middleware('role:admin')->group(function () {
             Route::post('/arsip/filter', [ArsipController::class, 'filter'])->name('arsip.filter');
             Route::get('/arsip/download-zip', [ArsipController::class, 'downloadZip'])->name('arsip.download-zip');
         });

         // Pengguna (admin only) - FIXED: UserController tanpa spasi
         Route::middleware('role:admin')->group(function () {
             Route::post('/users/store', [[UserController::class, 'store']])->name('users.store');
             Route::post('/users/{user}/update', [[UserController::class, 'update']])->name('users.update');
             Route::delete('/users/{user}', [[UserController::class, 'destroy']])->name('users.destroy');
         });
     });
     