<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\JobListing;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // Get 8 active categories
        $categories = Category::active()
            ->orderBy('name')
            ->limit(8)
            ->get();

        // Get featured jobs
        $featuredJobs = JobListing::active()
            ->featured()   // Scope to get only featured jobs
            ->latest()
            ->with('jobType')
            ->limit(6)     // You can limit them if necessary
            ->get();

        // Get latest jobs (could include featured again unless filtered)
        $latestJobs = JobListing::active()
            ->latest()
            ->with('jobType')
            ->limit(6)
            ->get();

        return view('front.home', compact('categories', 'featuredJobs', 'latestJobs'));
    }
}

