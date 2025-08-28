<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\JobListing;
use App\Models\JobApplication;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Mail\WelcomeEmail;

class JobApplicationController extends Controller
{
    /**
     * Apply for a job listing.
     */
    public function applyJob(Request $request, $id)
    {
        $user = Auth::user();

        // Get the job listing
        $job = JobListing::findOrFail($id);

        // Prevent applying to own job
        if ($job->user_id == $user->id) {
            return redirect()->back()->with('error', 'You cannot apply for your own job posting.');
        }

        // Check for existing application
        $existing = JobApplication::where('job_id', $id)
            ->where('user_id', $user->id)
            ->first();

        if ($existing) {
            return redirect()->back()->with('warning', 'You have already applied for this job.');
        }

        // Store job application
        JobApplication::create([
            'job_id'      => $job->id,
            'user_id'     => $user->id,
            'employer_id' => $job->user_id,
            'applied_date'=> now(),
        ]);

        // Send email confirmation to applicant
        $subject = 'Job Application Confirmation';
        $message = "You have successfully applied for the job: {$job->title}. We wish you the best!";
        Mail::to($user->email)
            ->send(new WelcomeEmail($message, $subject, $user->name));

        return redirect()->back()->with('success', 'You have successfully applied for this job.');
    }

}
