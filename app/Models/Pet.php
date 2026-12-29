<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pet extends Model
{
    use HasFactory;

    protected $fillable = [
        'owner_id',
        'nama',
        'spesies',
        'ras',
        'usia',
        'berat_kg',
        'riwayat_vaksin',
        'pola_makan',
        'karakter_khusus',
    ];

    protected function casts(): array
    {
        return [
            'usia' => 'integer',
            'berat_kg' => 'decimal:2',
        ];
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class, 'pet_id');
    }
}