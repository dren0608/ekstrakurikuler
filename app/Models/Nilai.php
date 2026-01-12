<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Nilai extends Model
{
    use HasFactory;

    protected $table = 'nilais';

    protected $fillable = ['ekskul_id','user_id','nilai','keterangan'];

    public function ekskul()
    {
        return $this->belongsTo(Ekskul::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
