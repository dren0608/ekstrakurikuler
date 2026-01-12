<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'nis',
        'username',
        'kelas',
        'jurusan',
        'email',
        'password',
        'role',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function pilihans()
    {
        return $this->hasMany(Pilihan::class);
    }

    public function ekskulsTaught()
    {
        return $this->hasMany(Ekskul::class, 'primary_guru_id');
    }

    public function absensis()
    {
        return $this->hasMany(Absensi::class);
    }

    /**
     * Return attendance percentage for this user in the given ekskul (0-100),
     * or null if there are no attendance records.
     */
    public function attendancePercentage($ekskulId)
    {
        $total = \App\Models\Absensi::where('user_id', $this->id)->where('ekskul_id', $ekskulId)->count();
        if ($total === 0) {
            return null;
        }
        $present = \App\Models\Absensi::where('user_id', $this->id)->where('ekskul_id', $ekskulId)->where('present', 1)->count();
        return round(($present / $total) * 100, 2);
    }

    public function nilais()
    {
        return $this->hasMany(Nilai::class);
    }

    public function isRole($role)
    {
        return $this->role === $role;
    }
}
