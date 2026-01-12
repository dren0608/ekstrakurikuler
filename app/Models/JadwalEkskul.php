<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JadwalEkskul extends Model
{
    use HasFactory;

    protected $table = 'jadwal_ekskuls';

    protected $fillable = ['ekskul_id','hari','start_time','end_time'];

    public function ekskul()
    {
        return $this->belongsTo(Ekskul::class);
    }
}
