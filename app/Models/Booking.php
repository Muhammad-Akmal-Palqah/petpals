<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode_reservasi',
        'owner_id',
        'caretaker_id',
        'pet_id',
        'jenis_layanan',
        'tgl_mulai',
        'tgl_selesai',
        'durasi_hari',
        'tarif_harian',
        'biaya_layanan',
        'total_biaya',
        'komisi_platform',
        'instruksi_khusus',
        'kontak_darurat_nama',
        'kontak_darurat_hp',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'tgl_mulai' => 'date',
            'tgl_selesai' => 'date',
            'durasi_hari' => 'integer',
            'tarif_harian' => 'decimal:2',
            'biaya_layanan' => 'decimal:2',
            'total_biaya' => 'decimal:2',
            'komisi_platform' => 'decimal:2',
        ];
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function caretaker(): BelongsTo
    {
        return $this->belongsTo(Caretaker::class, 'caretaker_id');
    }

    public function pet(): BelongsTo
    {
        return $this->belongsTo(Pet::class, 'pet_id');
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class, 'booking_id');
    }

    public function latestPayment(): HasOne
    {
        return $this->hasOne(Payment::class, 'booking_id')->latestOfMany();
    }

    public function review(): HasOne
    {
        return $this->hasOne(Review::class, 'booking_id');
    }
}