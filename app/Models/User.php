<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'avatar',
        'level',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    // Relasi: User punya banyak aktivitas
    public function activities()
    {
        return $this->hasMany(ActivityLog::class);
    }

    // Relasi: User punya banyak folder
    public function folders()
    {
        return $this->hasMany(Folder::class);
    }

    // Relasi: User punya banyak file
    public function files()
    {
        return $this->hasMany(File::class);
    }
}
