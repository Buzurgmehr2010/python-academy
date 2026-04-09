<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    protected $fillable = ['title', 'description', 'difficulty'];

    public function submissions()
    {
        return $this->hasMany(Submission::class);
    }
}
