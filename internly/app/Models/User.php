<?php

namespace App\Models;

use App\Models\Profile;
// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',

    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function isSupervisor(): bool {
        return $this->role === 'supervisor';
    }

    public function isIntern(): bool {
        return $this->role === 'intern';
    }

    // Relationships
    public function profile()
    {
        return $this->hasOne(Profile::class);
    }

    public function supervisedTasks()
    {
        return $this->hasMany(Task::class, 'supervisor_id');
    }

    public function tasks()
    {
        return $this->hasMany(Task::class, 'intern_id');
    }

    public function logbooks()
    {
        return $this->hasMany(Logbook::class, 'intern_id');
    }

    public function allowances()
    {
        return $this->hasMany(Allowance::class, 'intern_id');
    }
    public function supervisedAllowances()
    {
        return $this->hasMany(Allowance::class, 'supervisor_id');
    }
}
