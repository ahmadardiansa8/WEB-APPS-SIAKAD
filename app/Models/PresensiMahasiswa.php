<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PresensiMahasiswa extends Model
{
    use HasFactory;

    // untuk menentukan nama tabel secara eksplisit
    protected $table = 'presensi_mahasiswas';

    // untuk menentukan atribut yang dapat diisi secara massal
    protected $fillable = [
        'mahasiswa_id',
        'pengampu_mata_kuliah_id', // Foreign key to pengampu_mata_kuliahs table
        'tanggal',
        'waktu_presensi',
        'status_kehadiran', // e.g., 'Hadir', 'Sakit', 'Izin', 'Alpha'
    ];

    // untuk menentukan tipe data atribut
    protected $casts = [
        'tanggal' => 'date',
        'waktu_presensi' => 'datetime', // Or 'time' if you only need the time part
    ];

    /**
     * untuk relasi dengan model Mahasiswa
     */
    public function mahasiswa()
    {
        return $this->belongsTo(Mahasiswa::class);
    }

    /**
     * untuk relasi dengan model PengampuMataKuliah
     */
    public function pengampuMataKuliah()
    {
        return $this->belongsTo(PengampuMataKuliah::class);
    }
}
