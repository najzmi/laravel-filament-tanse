<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Murid extends Model
{
    protected $table = 'tb_murid'; // opsional, kalau nama tabel tidak plural otomatis
    protected $primaryKey = 'id_murid'; // kasih tahu nama kolom primary key
    public $incrementing = true; // kalau id-nya auto increment
    protected $keyType = 'int'; // tipe datanya integer
    protected $fillable = [
		'murid_nis',
		'murid_nama',
        'murid_telpon',
        'id_kelas',
	];

    // Relasi ke Kelas
    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'id_kelas', 'id_kelas');
    }
}
