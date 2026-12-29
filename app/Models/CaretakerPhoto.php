<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CaretakerPhoto extends Model
{
    use HasFactory;

    protected $fillable = [
        'caretaker_id',
        'foto_path',
        'keterangan',
    ];

    public function caretaker(): BelongsTo
    {
        return $this->belongsTo(Caretaker::class, 'caretaker_id');
    }
}