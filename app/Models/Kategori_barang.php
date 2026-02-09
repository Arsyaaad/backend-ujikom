<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Model;

class Kategori_barang extends Model
{
    use HasFactory;
    protected $fillable = [
        'nama',
        
    ];
    public function barang(): HasMany
    {
        return $this->HasMany(Barang::class);
    }
}
