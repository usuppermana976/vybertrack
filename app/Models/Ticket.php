<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    use HasFactory;

    // 1. $fillable = Satpam
    // Kita mendaftar kolom mana saja yang boleh diisi data dari luar.
    // 'status' dan 'priority' tidak wajib masuk sini jika kita set default,
    // tapi kita masukkan saja agar nanti admin bisa mengeditnya.
    protected $fillable = [
        'user_id',
        'title',
        'description',
        'image',
        'status',
        'priority',
        'admin_note',
    ];

    // 2. Relasi ke User (Many to One)
    // "Satu tiket ini dimiliki oleh satu user (pelapor)"
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}