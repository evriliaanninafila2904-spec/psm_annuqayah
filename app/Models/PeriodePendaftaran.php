<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class PeriodePendaftaran extends Model
{
    use HasFactory;

    protected $table = 'periode_pendaftarans';

    protected $fillable = [
        'nama_kegiatan',
        'mulai',
        'berakhir',
        'status'
    ];

    protected $casts = [
        'mulai' => 'datetime',
        'berakhir' => 'datetime',
        'status' => 'boolean'
    ];

    // -------- Scope --------
    public function scopeAktif($query)
    {
        $today = Carbon::now('Asia/Jakarta')->toDateString();
        return $query->whereDate('mulai', '<=', $today)
            ->whereDate('berakhir', '>=', $today)
            ->where('status', true);
    }

    public function scopeAkanDatang($query)
    {
        $today = Carbon::now('Asia/Jakarta')->toDateString();
        return $query->whereDate('mulai', '>', $today)
            ->where('status', true);
    }

    public function scopeBerakhir($query)
    {
        $today = Carbon::now('Asia/Jakarta')->toDateString();
        return $query->whereDate('berakhir', '<', $today);
    }

    // -------- Status Methods --------
    public function isActive()
    {
        $today = Carbon::now('Asia/Jakarta')->toDateString();
        return $this->mulai->toDateString() <= $today && $this->berakhir->toDateString() >= $today;
    }

    public function isExpired()
    {
        $today = Carbon::now('Asia/Jakarta')->toDateString();
        return $this->berakhir->toDateString() < $today;
    }

    public function isUpcoming()
    {
        $today = Carbon::now('Asia/Jakarta')->toDateString();
        return $this->mulai->toDateString() > $today;
    }

    public function isRegistrationOpen()
    {
        return $this->isActive();
    }

    // -------- Accessors --------
    public function getStatusTextAttribute()
    {
        if (!$this->status) return 'Nonaktif';
        if ($this->isExpired()) return 'Berakhir';
        if ($this->isUpcoming()) return 'Akan Datang';
        return 'Aktif';
    }

    public function getStatusBadgeAttribute()
    {
        $status = $this->status_text;

        switch ($status) {
            case 'Aktif':
                return '<span class="badge bg-success">Aktif</span>';
            case 'Akan Datang':
                return '<span class="badge bg-info">Akan Datang</span>';
            case 'Berakhir':
                return '<span class="badge bg-danger">Berakhir</span>';
            case 'Nonaktif':
                return '<span class="badge bg-secondary">Nonaktif</span>';
            default:
                return '<span class="badge bg-light text-dark">Unknown</span>';
        }
    }

    // -------- Static Methods --------
    public static function getActivePeriod($date = null)
    {
        $date = $date ? Carbon::parse($date)->toDateString() : Carbon::now('Asia/Jakarta')->toDateString();

        return static::whereDate('mulai', '<=', $date)
            ->whereDate('berakhir', '>=', $date)
            ->where('status', true)
            ->first();
    }

    public static function hasActivePeriod()
    {
        $today = Carbon::now('Asia/Jakarta')->toDateString();

        return static::whereDate('mulai', '<=', $today)
            ->whereDate('berakhir', '>=', $today)
            ->where('status', true)
            ->exists();
    }

    public static function getAllActivePeriods()
    {
        $today = Carbon::now('Asia/Jakarta')->toDateString();

        return static::whereDate('mulai', '<=', $today)
            ->whereDate('berakhir', '>=', $today)
            ->where('status', true)
            ->get();
    }
}
