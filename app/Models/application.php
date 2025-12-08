<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class application extends Model
{
    use HasFactory;

    // Table name (optional if your table name is 'jobs')
    protected $table = 'applications';

    // Fillable fields for mass assignment
    protected $fillable = [
        'user_id',
        'job_id',
        // add more fields if you add them later
    ];

    // Example of relationship: each job belongs to a user
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function job()
    {
        return $this->belongsTo(Job::class);
    }
   

     

}
