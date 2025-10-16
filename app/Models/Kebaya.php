<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kebaya extends Model
{
    /** @use HasFactory<\Database\Factories\KebayaFactory> */
    use HasFactory;

    protected $table = 'kebaya';
    protected $fillable = [
        'nama_kebaya',
        'nama_brand',
        'ukuran',
        'kategori',
        'harga_sewa',
    ];
}
