<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    use HasFactory;
    protected $fillable = [
        'nama',
        'harga',
        'sumber',
        'dapat_pada_tanggal',
        'image',
        'kategori_barang_id',

    ];
    protected function image(): Attribute
    {
        return Attribute::make(
            get: fn($image) => url('/storage/barangs/'.$image),
        );
    }
    public function kategori()
    {
        return $this->belongsTo(Kategori_barang::class, 'kategori_barang_id');
    }
    public function peminjaman(): HasMany
    {
        return $this->HasMany(Peminjaman::class);
    }
    public function detail_peminjaman(): HasMany
    {
        return $this->HasMany(Detail_Peminjaman::class);
    }
}
