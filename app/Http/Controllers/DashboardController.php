<?php

namespace App\Http\Controllers;

use App\Models\JOb;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
       $jobs = Job::where('is_active', true)->latest()->paginate(2);
        return view('/user/dashboard', [
            'jobs' => $jobs
        ]);
    }
}
