<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    use HasFactory;

    protected $fillable = [
        'nim',
        'nama',
        'jurusan',
        'angkatan',
        'tanggal_lahir',      
        'program_studi',       
        'prog_perkuliahan',   
        'kelas',              
        'status_mahasiswa',   
        'email',
        'telepon',
        'alamat',
        'user_id',
    ];

    // untuk relasi dengan model User
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
