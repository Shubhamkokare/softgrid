<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;



class Rejected extends Model
{
    use HasFactory;
    protected $table = 'rejected'; 

    protected $fillable = [
        'user_id',
        'job_id	',
        'status',
        'created_at',
        'documents',

    ];

    public function career()
    {
        return $this->belongsTo(Job::class);
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    protected $casts = [
    'documents' => 'array',
    'interview_at' => 'datetime:Y-m-d H:i:s',
];
 public function down(): void
    {
        Schema::dropIfExists('rejected');
    }
    public function job()
{
    return $this->belongsTo(Job::class);
}



}