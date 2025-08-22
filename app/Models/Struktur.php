<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Struktur extends Model
{
    use HasFactory;
    protected $table = 'struktur';
    protected $fillable = ['user_id', 'devisi_id', 'status', 'gambar'];

    public function devisi()
    {
        return $this->belongsTo(Devisi::class, 'devisi_id');
    }
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
