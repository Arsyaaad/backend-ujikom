<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Siswa extends Model
{
    use HasFactory;
    protected $fillable = [
        'nama',
        'kelas',
        'jurusan',
        'image',

    ];
    protected function image(): Attribute
    {
        return Attribute::make(
            get: fn($image) => url('/storage/siswas/'.$image),
        );
    }
    public function peminjaman()
    {
        return $this->HasMany(Peminjaman::class);
    }
}
