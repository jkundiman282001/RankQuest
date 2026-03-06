<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'profile_photo_path',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function ranks()
    {
        return $this->belongsToMany(Rank::class, 'user_ranks')
                    ->withPivot('completed_at')
                    ->withTimestamps();
    }

    public function completedSubjects()
    {
        return $this->belongsToMany(Subject::class, 'user_subjects')
                    ->withPivot('completed_at', 'certificate_path')
                    ->withTimestamps();
    }
    
    public function completedModules()
    {
        return $this->belongsToMany(Module::class, 'user_progress', 'user_id', 'module_id')
                    ->withPivot('completed_at')
                    ->withTimestamps();
    }
}
