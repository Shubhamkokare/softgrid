<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Selected extends Model
{
    use HasFactory;

    protected $table = 'selected';

    protected $fillable = [
        'user_id',
        'job_id',
        'status',
        'documents',
    ];

    protected $casts = [
        'documents' => 'array',
    ];

    public function career()
    {
        return $this->belongsTo(Job::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function job()
{
    return $this->belongsTo(Job::class);
}

}
