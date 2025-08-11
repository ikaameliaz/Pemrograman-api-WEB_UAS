<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Anggota extends Model
{
    use HasFactory;

    protected $table = 'anggota'; // Nama tabel di database
    protected $fillable = ['nama', 'email', 'telepon']; // Sesuaikan dengan form
}



