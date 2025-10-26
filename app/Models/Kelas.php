<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kelas extends Model
{
    protected $table = 'kelas'; // opsional, kalau nama tabel tidak plural otomatis
    protected $primaryKey = 'id_kelas'; // kasih tahu nama kolom primary key
    public $incrementing = true; // kalau id-nya auto increment
    protected $keyType = 'int'; // tipe datanya integer
    protected $fillable = [
		'kelas_nama',
		'kelas_subnama',
        'kelas_wali'
	];

    // Relasi ke Murid
    public function murid()
    {
        return $this->hasMany(Murid::class, 'id_kelas', 'id_kelas');
    }
}
