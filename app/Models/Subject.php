<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subject extends Model
{
    use HasFactory;

    protected $fillable = ['rank_id', 'name', 'description', 'icon'];

    public function rank()
    {
        return $this->belongsTo(Rank::class);
    }

    public function modules()
    {
        return $this->hasMany(Module::class)->orderBy('order');
    }
    
    public function users()
    {
        return $this->belongsToMany(User::class, 'user_subjects')
                    ->withPivot('completed_at', 'certificate_path')
                    ->withTimestamps();
    }
}
