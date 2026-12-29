<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Caretaker extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'bio',
        'alamat',
        'kota',
        'kecamatan',
        'tarif_harian',
        'hewan_diterima',
        'jenis_layanan',
        'ktp_path',
        'status_verifikasi',
        'verified_by',
        'verified_at',
        'is_featured',
        'featured_until',
        'rating_rata',
    ];

    protected function casts(): array
    {
        return [
            'tarif_harian' => 'decimal:2',
            'verified_at' => 'datetime',
            'is_featured' => 'boolean',
            'featured_until' => 'date',
            'rating_rata' => 'decimal:2',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function photos(): HasMany
    {
        return $this->hasMany(CaretakerPhoto::class, 'caretaker_id');
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class, 'caretaker_id');
    }
}