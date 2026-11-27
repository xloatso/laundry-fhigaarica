<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Layanan extends Model
{
    protected $fillable = [
        'nama_layanan',
        'harga',
        'estimasi'
    ];

    public function transaksi()
    {
        return $this->hasMany(Transaksi::class);
    }
}
