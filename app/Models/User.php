<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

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
    public function role(): BelongsTo
{
    return $this->belongsTo(Role::class);
}

public function employee(): HasOne
{
    return $this->hasOne(Employee::class);
}

public function createdAttendances(): HasMany
{
    return $this->hasMany(Attendance::class, 'created_by');
}

public function reviewedLeaveRequests(): HasMany
{
    return $this->hasMany(LeaveRequest::class, 'reviewed_by');
}

public function createdSalaries(): HasMany
{
    return $this->hasMany(EmployeeSalary::class, 'created_by');
}
}
