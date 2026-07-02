<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    protected $fillable = [
        'supervisor_id',
        'intern_id',
        'title',
        'description',
        'priority',
        'start_date',
        'deadline',
        'status',
    ];

    public function supervisor()
    {
        return $this->belongsTo(User::class, 'supervisor_id');
    }

    public function intern()
    {
        return $this->belongsTo(User::class, 'intern_id');
    }

     public function progress()
    {
        return $this->hasMany(TaskProgress::class);
    }

    public function feedback()
    {
        return $this->hasMany(Feedback::class);
    }
}
