<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Logbook extends Model
{
    protected $fillable = [
        'intern_id',
        'week_number',
        'title',
        'file_path',
        'supervisor_file',
        'status',
        'remarks',
        'submitted_at',
        'reviewed_at',
    ];

    public function intern()
    {
        return $this->belongsTo(User::class, 'intern_id');
    }
     public function supervisor()
    {
        return $this->belongsTo(User::class, 'supervisor_id');
    }
}
