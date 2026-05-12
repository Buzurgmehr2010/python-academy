<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SandboxAward extends Model
{
    protected $table = 'sandbox2_awards';
    
    protected $fillable = [
        'user_id',
        'context_key',
        'title',
        'points',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
