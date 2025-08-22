<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Anggota extends Model
{
    use HasFactory;
    protected $table = 'anggota';
    protected $primaryKey = 'id';
    protected $fillable = [
        'user_id',
        'pendaftaran_id',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function pendaftaran()
    {
        return $this->belongsTo(PendaftaranPaduanSuara::class, 'pendaftaran_id');
    }
}
