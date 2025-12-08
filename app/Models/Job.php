<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Job extends Model
{
    use HasFactory;

    // Table name
    protected $table = 'job';

    // Fillable fields for mass assignment
    protected $fillable = [
        'title',
        'description',
        'location',
        'salary',
        'is_active',
        'code',
        'company',
        'level',
        'type',        
        'responsibilities',
        'qualifications',
        'posted_time',
    ];

    /**
     * Get all jobs
     */
    public static function getAllJobs()
    {
        return self::all();
    }

    /**
     * Find a job by ID
     */
    public static function getJobById($id)
    {
        return self::find($id);
    }

    /**
     * Create a new job
     */
    public static function createJob($data)
    {
        return self::create($data);
    }

    /**
     * Update an existing job
     */
    public static function updateJob($id, $data)
    {
        $job = self::find($id);
        if ($job) {
            $job->update($data);
            return $job;
        }
        return null;
    }

    /**
     * Delete a job by ID
     */
    public static function deleteJob($id)
    {
        $job = self::find($id);
        if ($job) {
            return $job->delete();
        }
        return false;
    }
    public function savedJobs()
{
    return $this->belongsToMany(job::class, 'saved_jobs')->withTimestamps();
}
 public function savedByUsers()
    {
        return $this->belongsToMany(User::class, 'saved_jobs', 'job_id', 'user_id')
            ->withTimestamps();
    }
    
    
}
