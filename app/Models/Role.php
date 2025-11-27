<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    use HasFactory;

    // Nama tabel (opsional jika mengikuti konvensi Laravel, yaitu 'roles')
    protected $table = 'roles';

    // Kolom yang bisa diisi secara mass-assignment
    protected $fillable = [
        'name',
    ];

    // Relasi ke User (jika satu role bisa dimiliki banyak user)
    public function users()
    {
        return $this->hasMany(User::class);
    }

    // Relasi ke Permission (jika menggunakan many-to-many)
    //public function permissions()
    //{
    //    return $this->belongsToMany(Permission::class, 'role_permissions', 'role_id', 'permission_id');
    //}
}