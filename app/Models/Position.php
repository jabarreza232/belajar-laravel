<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute; 

class Position extends Model
{
    use HasFactory;
    protected $primaryKey = 'id';
    public $incrementing = false;
    protected $fillable = ['nama_jabatan', 'gaji_pokok'];
    protected function formattedGajiPokok(): Attribute
    {
        return Attribute::make(
            get: fn ($value, $attributes) => 'Rp ' . number_format($attributes['gaji_pokok'], 0, ',', '.')
        );
    }
}
