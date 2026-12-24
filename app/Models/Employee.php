<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Employee extends Model
{
    protected $fillable = [
        'department_id',
        'name',
        'email',
        'phone',
        'age',
        'gender',
        'address',
        'profile_photo',
    ];

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }
}
