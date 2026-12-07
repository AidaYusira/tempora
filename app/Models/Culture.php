<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Culture extends Model
{
    use HasFactory;
    protected $guarded = [];

    public function getFotoAttribute()
    {
        $namaFile = strtolower(str_replace([' ', '.'], '-', $this->name));
        $formats = ['jpg', 'jpeg', 'png', 'webp'];

        foreach ($formats as $format) {
            $path = public_path('images/cultures/' . $namaFile . '.' . $format);
            if (file_exists($path)) {
                return asset('images/cultures/' . $namaFile . '.' . $format);
            }
        }

        // Jika tidak ada gambar, tampilkan placeholder abu-abu netral
        return 'https://via.placeholder.com/800x600?text=Gambar+Belum+Tersedia';
    }
}