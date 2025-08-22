<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PendaftaranPaduanSuara extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id',
        'periode_id',
        'alasan_daftar',
        'status'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
    public function anggota()
    {
        return $this->hasOne(Anggota::class, 'pendaftaran_id');
    }
    public function periode()
    {
        return $this->belongsTo(PeriodePendaftaran::class, 'periode_id', 'id');
    }

    // Scope untuk pendaftaran periode aktif
    public function scopeForActivePeriod($query)
    {
        return $query->whereHas('periode', function ($query) {
            $query->where('mulai', '<=', now())
                ->where('berakhir', '>=', now())
                ->where('status', true);
        });
    }

    // Accessor untuk status dengan badge
    public function getStatusBadgeAttribute()
    {
        $status = $this->status;
        $badge = '';

        switch ($status) {
            case 'pending':
                $badge = '<span class="badge bg-warning">Menunggu Review</span>';
                break;
            case 'diterima':
                $badge = '<span class="badge bg-success">Diterima</span>';
                break;
            case 'ditolak':
                $badge = '<span class="badge bg-danger">Ditolak</span>';
                break;
            case 'dikeluarkan':
                $badge = '<span class="badge bg-secondary">Dikeluarkan</span>';
                break;
            default:
                $badge = '<span class="badge bg-light text-dark">Unknown</span>';
                break;
        }

        return $badge;
    }
}
