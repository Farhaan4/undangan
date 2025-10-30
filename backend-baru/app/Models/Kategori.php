<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    use HasFactory;

    protected $table = 'kategoris';

    protected $fillable = [
        'nama',
        'deskripsi',
        'foto',
    ];

    // Relasi ke Template
    public function templates()
    {
        return $this->hasMany(Template::class, 'kategori_id');
    }
}
