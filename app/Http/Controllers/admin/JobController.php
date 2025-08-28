<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\JobListing;

class JobController extends Controller
{
    // Show all jobs
    public function index()
    {
        $jobListings = JobListing::with('user', 'applications.user')
            ->orderBy('created_at', 'DESC')
            ->get()
            ->map(function ($job) {
                // Count unique users who applied to this job
                $job->applicantUserCount = $job->applications->pluck('user_id')->unique()->count();
                return $job;
            });

        return view('admin.jobs.index', compact('jobListings'));
    }

    // Show form to create a job
    public function create()
    {
        return view('admin.jobs.create');
    }

    // Store new job
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string|max:100',
        ]);

        JobListing::create($request->only(['title', 'category']));

        return redirect()->route('admin.jobs.index')->with('status', 'Job added successfully!');
    }

    // Edit job form
    public function edit($id)
    {
        $jobListing = JobListing::findOrFail($id);
        return view('admin.jobs.edit', compact('jobListing'));
    }

    // Update job listing
    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string|max:100',
        ]);

        $jobListing = JobListing::findOrFail($id);
        $jobListing->update($request->only(['title', 'category']));

        return redirect()->route('admin.jobs.index')->with('status', 'Job updated successfully!');
    }

    // Delete job
    public function destroy($id)
    {
        $jobListing = JobListing::findOrFail($id);
        $jobListing->delete();

        return redirect()->route('admin.jobs.index')->with('status', 'Job deleted.');
    }

    // Activate job
    public function activate($id)
    {
        $jobListing = JobListing::findOrFail($id);
        $jobListing->is_active = true;
        $jobListing->save();

        return redirect()->route('admin.jobs.index')->with('status', 'Job activated.');
    }

    // Deactivate job
    public function deactivate($id)
    {
        $jobListing = JobListing::findOrFail($id);
        $jobListing->is_active = false;
        $jobListing->save();

        return redirect()->route('admin.jobs.index')->with('status', 'Job deactivated.');
    }
}
