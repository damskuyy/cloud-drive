<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Folder extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'parent_id',
        'name',
        'is_starred',
    ];

    // Relasi: Folder dimiliki oleh 1 user
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi: Folder punya banyak sub-folder
    public function children()
    {
        return $this->hasMany(Folder::class, 'parent_id');
    }

    // Relasi: Folder punya parent folder
    public function parent()
    {
        return $this->belongsTo(Folder::class, 'parent_id');
    }

    // Relasi: Folder punya banyak file
    public function files()
    {
        return $this->hasMany(File::class);
    }

    protected static function booted()
{
    static::created(function ($folder) {
        \App\Models\ActivityLog::create([
            'user_id' => $folder->user_id,
            'action' => 'CREATE',
            'target_type' => 'FOLDER',
            'target_id' => $folder->id,
        ]);
    });

    static::deleted(function ($folder) {
        \App\Models\ActivityLog::create([
            'user_id' => $folder->user_id,
            'action' => 'DELETE',
            'target_type' => 'FOLDER',
            'target_id' => $folder->id,
        ]);
    });

    static::updated(function ($folder) {
        \App\Models\ActivityLog::create([
            'user_id' => $folder->user_id,
            'action' => 'RENAME',
            'target_type' => 'FOLDER',
            'target_id' => $folder->id,
        ]);
    });
}

}
