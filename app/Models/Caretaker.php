<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Caretaker extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'bio',
        'deskripsi',
        'alamat',
        'kota',
        'kecamatan',
        'tarif_harian',
        'kapasitas_maks',
        'fasilitas',
        'hewan_diterima',
        'jenis_layanan',
        'ktp_path',
        'status_verifikasi',
        'verified_by',
        'verified_at',
        'alasan_tolak',
        'rating_rata',
    ];

    protected function casts(): array
    {
        return [
            'tarif_harian' => 'decimal:2',
            'kapasitas_maks' => 'integer',
            'rating_rata' => 'decimal:2',
            'verified_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function photos(): HasMany
    {
        return $this->hasMany(CaretakerPhoto::class, 'caretaker_id');
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class, 'caretaker_id');
    }

    public function reviews(): HasManyThrough
    {
        return $this->hasManyThrough(Review::class, Booking::class, 'caretaker_id', 'booking_id');
    }
}