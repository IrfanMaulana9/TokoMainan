<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = [
    'mainan_id',
    'nama_pembeli',
    'alamat_pembeli',
    'jumlah',
    'total_harga',
    'status',
];
}
