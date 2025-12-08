<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserProfile extends Model
{
    use HasFactory;
    protected $table = 'user_profiles'; 

    protected $fillable = [
        'user_id',
        'full_name',
        'professional_title',
        'contact_details',
        'years_experience',
        'degree',
        'languages',
        'skills',
        'projects',
        'portfolio_url',
        'linkedin_url',
        'github_url',
        'website_url',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}