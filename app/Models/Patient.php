<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Crypt;

class Patient extends Model
{
    use HasFactory;

    protected $fillable = [
        'medical_record_no',
        'name',
        'nik',
        'email',
        'phone',
        'visit_count',
    ];

    // -------------------------------
    // Enkripsi NIK
    // -------------------------------
    public function setNikAttribute($value)
    {
        $this->attributes['nik'] = $value ? Crypt::encryptString($value) : null;
    }

    public function getNikAttribute($value)
    {
        return $value ? Crypt::decryptString($value) : null;
    }

    // -------------------------------
    // Enkripsi Email
    // -------------------------------
    public function setEmailAttribute($value)
    {
        $this->attributes['email'] = $value ? Crypt::encryptString($value) : null;
    }

    public function getEmailAttribute($value)
    {
        return $value ? Crypt::decryptString($value) : null;
    }
}