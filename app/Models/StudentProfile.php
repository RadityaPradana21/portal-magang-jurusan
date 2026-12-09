<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentProfile extends Model
{
    protected $primaryKey = 'user_id';
    public $incrementing = false;

    protected $fillable = [
        'user_id',
        'nim',
        'phone',
        'prodi',
        'angkatan',
        'bio',
    ];

    protected function casts(): array
    {
        return [
            'nim' => 'encrypted',
            'phone' => 'encrypted',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
