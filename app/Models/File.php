<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class File extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'folder_id',
        'original_name',
        'stored_name',
        'mime_type',
        'size',
        'path',
    ];

    // Relasi: File dimiliki oleh 1 user
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi: File ada di dalam 1 folder
    public function folder()
    {
        return $this->belongsTo(Folder::class);
    }

    protected static function booted()
{
    static::created(function ($file) {
        \App\Models\ActivityLog::create([
            'user_id' => $file->user_id,
            'action' => 'UPLOAD',
            'target_type' => 'FILE',
            'target_id' => $file->id,
        ]);
    });

    static::deleted(function ($file) {
        \App\Models\ActivityLog::create([
            'user_id' => $file->user_id,
            'action' => 'DELETE',
            'target_type' => 'FILE',
            'target_id' => $file->id,
        ]);
    });

    static::updated(function ($file) {
        \App\Models\ActivityLog::create([
            'user_id' => $file->user_id,
            'action' => 'RENAME',
            'target_type' => 'FILE',
            'target_id' => $file->id,
        ]);
    });
}

}
