<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rsvp extends Model
{
    use HasFactory;
    protected $fillable = ['guest_id', 'nama', 'pesan', 'status_kehadiran','pelanggan_id'];

    public function guest() {
        return $this->belongsTo(Guest::class);
    }

    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class, 'pelanggan_id');
    }

}
