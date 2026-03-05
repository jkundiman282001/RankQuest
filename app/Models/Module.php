<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Module extends Model
{
    use HasFactory;

    protected $fillable = ['subject_id', 'title', 'content', 'type', 'is_completable', 'order'];

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }
    
    public function users()
    {
        return $this->belongsToMany(User::class, 'user_progress', 'module_id', 'user_id')
                    ->withPivot('completed_at')
                    ->withTimestamps();
    }
}
