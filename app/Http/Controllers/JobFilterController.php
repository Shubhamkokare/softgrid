<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\job;
use App\Models\Category;

class JobFilterController extends Controller
{
    public function index(Request $request)
    {
        $query = job::query();


        if ($request->filled('keyword')) {
            $query->where(function ($q) use ($request) {
                $keyword = $request->keyword;

                $q->where('title', 'like', '%' . $keyword . '%')
                    ->orWhere('company', 'like', '%' . $keyword . '%')
                    ->orWhere('description', 'like', '%' . $keyword . '%')
                    ->orWhere('qualifications', 'like', '%' . $keyword . '%')
                    ->orWhere('location', 'like', '%' . $keyword . '%');
            });
        } 


        $careers = $query->latest()->paginate(10);

         $totalJobs = $careers->total();
        return view('user.home', compact('careers'));
    }
}
