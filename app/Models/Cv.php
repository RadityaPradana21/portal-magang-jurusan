<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cv extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'original_name',
        'stored_name',
        'mime',
        'size_bytes',
        'sha256',
        'scan_status',
        'uploaded_at',
        'deleted_at',
    ];

    protected function casts(): array
    {
        return [
            'uploaded_at' => 'datetime',
            'deleted_at' => 'datetime',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function applications()
    {
        return $this->hasMany(Application::class);
    }
}
