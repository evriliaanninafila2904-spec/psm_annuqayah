<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Devisi extends Model
{
    use HasFactory;
    protected $table = 'devisi';
    protected $fillable = ['nama_devisi', 'deskripsi', 'periode'];

    public function struktur()
    {
        return $this->hasMany(Struktur::class);
    }
}
