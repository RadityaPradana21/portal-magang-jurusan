<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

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

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
