<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rank extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'sequence', 'description', 'badge_image'];

    public function subjects()
    {
        return $this->hasMany(Subject::class)->orderBy('name');
    }
    
    public function users()
    {
        return $this->belongsToMany(User::class, 'user_ranks')
                    ->withPivot('completed_at')
                    ->withTimestamps();
    }
}
