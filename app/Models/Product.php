<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'kodebarang',
        'namabarang',
        'harga',
    ];

    protected $casts = [
        'harga' => 'decimal:2',
    ];

    // Membuat kodebarang selalu uppercase
    public function setKodebarangAttribute($value): void
    {
        $this->attributes['kodebarang'] = strtoupper(trim($value));
    }
}
