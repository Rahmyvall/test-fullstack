<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Visit extends Model
{
    use HasFactory;

    // Kolom yang bisa diisi massal
    protected $fillable = [
        'patient_id',
        'note',
    ];

    /**
     * Relasi ke pasien (Patient)
     */
    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }
}