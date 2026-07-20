<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TaskProgress extends Model
{
    protected $fillable = [
        'task_id',
        'progress_percentage',
        'remarks',
        'attachment',
        'date',
    ];

    public function task()
    {
        return $this->belongsTo(Task::class);
    }
     public function supervisor()
    {
        return $this->belongsTo(User::class, 'supervisor_id');
    }


}
