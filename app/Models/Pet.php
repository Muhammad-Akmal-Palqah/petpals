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
        'user_id',
        'nama',
        'jenis',
        'ras',
        'umur',
        'berat_badan',
        'status_vaksin',
        'pola_makan',
        'catatan_khusus',
        'foto_path',
    ];

    protected function casts(): array
    {
        return [
            'berat_badan' => 'decimal:2',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class, 'pet_id');
    }
}