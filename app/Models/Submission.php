<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Submission extends Model
{
    protected $fillable = ['user_id', 'task_id', 'code', 'status'];

    public function task()
    {
        return $this->belongsTo(Task::class);
    }
}