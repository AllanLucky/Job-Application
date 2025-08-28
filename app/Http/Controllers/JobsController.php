<?php

namespace App\Http\Controllers;

use App\Models\JobType;
use App\Models\Category;
use App\Models\SavedJob;
use App\Models\JobListing;
use Illuminate\Http\Request;
use App\Models\JobApplication;
use Illuminate\Support\Facades\Auth;

class JobsController extends Controller
{
    /**
     * Display job listings with filters and pagination.
     */
    public function index(Request $request)
    {
        $categories = Category::where('status', 1)->orderBy('name')->get();
        $jobTypes = JobType::where('status', 1)->orderBy('name')->get();

        $query = JobListing::query()
            ->where('status', 1)
            ->with(['category', 'jobType']);

        if ($request->filled('keyword')) {
            $query->where(function ($q) use ($request) {
                $q->where('title', 'like', '%' . $request->keyword . '%')
                  ->orWhere('description', 'like', '%' . $request->keyword . '%');
            });
        }

        if ($request->filled('location')) {
            $query->where('location', 'like', '%' . $request->location . '%');
        }

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        if ($request->filled('job_type') && is_array($request->job_type)) {
            $query->whereIn('job_type_id', $request->job_type);
        }

        if ($request->filled('experience')) {
            if ($request->experience === '10+') {
                $query->where('experience', '>=', 10);
            } else {
                $query->where('experience', $request->experience);
            }
        }

        $query->orderBy('created_at', $request->sort === '0' ? 'asc' : 'desc');

        $jobListings = $query->paginate(6)->appends($request->query());

        return view('front.jobs', [
            'categories' => $categories,
            'jobTypes' => $jobTypes,
            'jobListings' => $jobListings,
            'selectedCategory' => $request->category,
        ]);
    }

    /**
     * Show job details with applicants.
     */
    public function detail($id)
    {
        $job = JobListing::with([
            'category',
            'jobType',
            'applications.user' // Load applicants and their user data
        ])->findOrFail($id);

        return view('front.jobDetail', compact('job'));
    }

    /**
     * Display featured jobs for homepage.
     */
    public function featuredJobs()
    {
        $featuredJobs = JobListing::with(['category', 'jobType'])
            ->where('is_featured', 1)
            ->where('status', 1)
            ->orderBy('created_at', 'desc')
            ->take(6)
            ->get();

        return view('front.partials.featured-jobs', compact('featuredJobs'));
    }

    /**
     * Save a job to the user's saved list.
     */
    public function saveJob(Request $request)
    {
        $request->validate([
            'job_id' => 'required|exists:job_listings,id',
        ]);

        $jobId = $request->input('job_id');

        $alreadySaved = SavedJob::where('user_id', Auth::id())
            ->where('job_id', $jobId)
            ->exists();

        if ($alreadySaved) {
            return redirect()->back()->with('error', 'You have already saved this job.');
        }

        SavedJob::create([
            'user_id' => Auth::id(),
            'job_id' => $jobId,
        ]);

        return redirect()->back()->with('success', 'Job saved successfully.');
    }
}

