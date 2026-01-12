<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Absensi extends Model
{
    use HasFactory;

    protected $fillable = ['ekskul_id','jadwal_id','user_id','tanggal','present','keterangan'];

    protected $casts = [
        'tanggal' => 'date',
        'present' => 'boolean',
    ];

    public function ekskul()
    {
        return $this->belongsTo(Ekskul::class);
    }

    public function jadwal()
    {
        return $this->belongsTo(JadwalEkskul::class, 'jadwal_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
