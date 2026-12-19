<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Job extends Model
{
    protected $table = 'job_positions';

    protected $fillable = [
        'title',
        'description',
        'basic_salary',
    ];

    public function employees(): HasMany
    {
        return $this->hasMany(Employee::class);
    }
}