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
        'role',
        'achievement',
        'phone_number',    
	    'about',          
	    'image', 
        'category_id',
        'age',
        'highest_education',
        'work_experience',
		'resume',       
        'certificate', 
        'assigned_quizzes',		
    ];
	
	public function quizzes()
	{
		return $this->belongsToMany(Quiz::class, 'quiz_user', 'user_id', 'quiz_id');
	}

	public function category()
	{
		return $this->belongsTo(Category::class);
	}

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
	
	public function role(){
		return $this->belongsTo(Role::class);
	}

    public function getProfileImageUrlAttribute(){
	if ($this->image) {
		return asset('assets/images/profile_images/' . $this->image);
	}
	return 'https://ui-avatars.com/api/?name=' . urlencode($this->name) . '&size=200&background=random';
}

}
