<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ekskul extends Model
{
    use HasFactory;

    protected $fillable = ['name','description','capacity','primary_guru_id'];

    public function pilihans()
    {
        return $this->hasMany(Pilihan::class);
    }

    public function jadwals()
    {
        return $this->hasMany(JadwalEkskul::class);
    }

    public function absensis()
    {
        return $this->hasMany(Absensi::class);
    }

    public function nilais()
    {
        return $this->hasMany(Nilai::class);
    }

    public function primaryGuru()
    {
        return $this->belongsTo(User::class, 'primary_guru_id');
    }

    public function getAvailableAttribute()
    {
        $accepted = $this->pilihans()->where('status', 'accepted')->count();
        return $this->capacity - $accepted;
    }
}
