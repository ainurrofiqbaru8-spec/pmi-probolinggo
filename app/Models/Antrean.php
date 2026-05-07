<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Antrean extends Model
{
    use HasFactory;

    // Daftar VIP yang boleh diisi datanya
    protected $fillable = [
        'user_id',
        'tanggal_donor',
        'lokasi',
        'status'
    ];

    // Memberitahu sistem bahwa 1 Antrean dimiliki oleh 1 User (Pendonor)
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}