<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = ['user_id', 'rincian_pesanan', 'catatan', 'total_harga', 'status'];
    use HasFactory;

    // Relasi ke User (Siapa yang memesan)
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
