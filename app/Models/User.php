<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'nim',
        'password',
        'pondok',
        'prodi',
        'fakultas',
        'alamat',
        'no_whatsapp',
        'role',
        'status_aktif',
        'created_at',
        'updated_at',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function anggota()
    {
        return $this->hasOne(Anggota::class);
    }

    public function kegiatan()
    {
        return $this->hasMany(Kegiatan::class, 'created_by');
    }

    public function materi()
    {
        return $this->hasMany(Materi::class, 'dibuat_oleh');
    }

    public function notifikasis()
    {
        return $this->hasMany(Notifikasi::class);
    }

    public function pendaftaranPaduanSuara()
    {
        return $this->hasOne(PendaftaranPaduanSuara::class, 'user_id', 'id');
    }
}
