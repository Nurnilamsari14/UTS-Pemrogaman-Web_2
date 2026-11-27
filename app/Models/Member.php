<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Member extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_anggota',
        'alamat',
        'nomor_telepon',
        'email',
        'tanggal_daftar',
        'status_anggota',
    ];

    public function loans(): HasMany
    {
        return $this->hasMany(Loan::class);
    }
}
