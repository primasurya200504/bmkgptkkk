<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FileUpload extends Model
{
    use HasFactory;

    protected $fillable = ['pengajuan_id', 'nama_file', 'path_file', 'deskripsi'];

    public function pengajuan()
    {
        return $this->belongsTo(Pengajuan::class);
    }
}
