<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pelanggaran extends Model
{
    protected $table = 'pelanggaran'; // opsional, kalau nama tabel tidak plural otomatis
    protected $primaryKey = 'id_pelanggaran'; // kasih tahu nama kolom primary key
    public $incrementing = true; // kalau id-nya auto increment
    protected $keyType = 'int'; // tipe datanya integer
    protected $fillable = [
		'pelanggaran_nama',
		'pelanggaran_poin',
	];
}
