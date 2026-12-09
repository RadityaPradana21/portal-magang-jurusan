<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    use \Illuminate\Database\Eloquent\Factories\HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'website',
        'description',
        'verification_status',
        'verified_by',
        'verified_at',
        'rejection_reason',
    ];
}
