<?php

namespace App\Http\Controllers;

use App\Models\SavedJob;
use App\Models\User;
use App\Models\JobType;
use App\Models\Category;
use App\Models\JobListing;
use App\Models\JobApplication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use App\Mail\WelcomeEmail;

class AccountController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth')->only([
            'createJob', 'storeJob', 'myJobs', 'editJob', 'updateJob', 'deleteJob', 'myJobApplications', 'removeJobApplication', 'savedJobs', 'removeSavedJob'
        ]);
    }

    // ================= Registration & Login =================
    public function registration()
    {
        return view('front.account.registration');
    }

    public function storeRegistration(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('account.login')->with('success', 'Registration successful. Please login.');
    }

    public function login()
    {
        return view('front.account.login');
    }

    public function authenticate(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended('account/profile');
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->withInput();
    }

    public function logout()
    {
        Auth::logout();
        return redirect()->route('account.login');
    }

    // ================= Profile =================
    public function profile()
    {
        $user = Auth::user();
        return view('front.account.profile', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . Auth::id(),
            'designation' => 'nullable|string|max:255',
            'mobile' => 'nullable|string|max:20',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $user = Auth::user();
         /** @var \App\Models\User $user */

        if ($request->hasFile('image')) {
            if ($user->image && file_exists(public_path('assets/images/' . $user->image))) {
                unlink(public_path('assets/images/' . $user->image));
            }

            $file = $request->file('image');
            $filename = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('assets/images'), $filename);
            $user->image = $filename;
        }

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'designation' => $request->designation,
            'mobile' => $request->mobile,
        ]);

        return redirect()->route('account.profile')->with('success', 'Profile updated successfully!');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'old_password' => 'required',
            'new_password' => 'required|min:6|confirmed',
        ]);

        $user = Auth::user();
          /** @var \App\Models\User $user */


        if (!Hash::check($request->old_password, $user->password)) {
            return back()->withErrors(['old_password' => 'Old password is incorrect']);
        }

        $user->password = Hash::make($request->new_password);
        $user->save();

        return redirect()->route('account.profile')->with('success', 'Password updated successfully!');
    }

    // ================= Job Management =================
    public function createJob()
    {
        $categories = Category::where('status', 1)->orderBy('name')->get();
        $jobTypes = JobType::where('status', 1)->orderBy('name')->get();

        return view('front.account.job.create', compact('categories', 'jobTypes'));
    }

    public function storeJob(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'vacancy' => 'required|integer|min:1',
            'salary' => 'nullable|string|max:100',
            'location' => 'required|string|max:255',
            'description' => 'required|string',
            'experience' => 'required|string',
            'company_name' => 'required|string|max:100',
            'company_location' => 'nullable|string|max:255',
            'company_website' => 'nullable|string|max:255',
            'benefits' => 'nullable|string',
            'responsibility' => 'nullable|string',
            'qualifications' => 'nullable|string',
            'keywords' => 'nullable|string',
            'job_type_id' => 'required|exists:job_types,id',
            'is_featured' => 'nullable|boolean',
        ]);

        JobListing::create([
            'user_id' => Auth::id(),
            'title' => $request->title,
            'category_id' => $request->category_id,
            'vacancy' => $request->vacancy,
            'salary' => $request->salary,
            'location' => $request->location,
            'description' => $request->description,
            'experience' => $request->experience,
            'company_name' => $request->company_name,
            'company_location' => $request->company_location,
            'company_website' => $request->company_website,
            'benefits' => $request->benefits,
            'responsibility' => $request->responsibility,
            'qualifications' => $request->qualifications,
            'keywords' => $request->keywords,
            'job_type_id' => $request->job_type_id,
            'is_featured' => $request->has('is_featured'),
        ]);

        $user = Auth::user();
        Mail::to($user->email)->send(new WelcomeEmail(
            "You have successfully posted a new job: {$request->title} at {$request->company_name}.",
            'Job Posted on CareerVibe',
            $user->name
        ));

        return redirect()->route('account.createJob')->with('success', 'Job created successfully!');
    }

    public function myJobs()
    {
        $jobListings = JobListing::where('user_id', Auth::id())
            ->with('jobType')
            ->orderBy('created_at', 'DESC')
            ->paginate(5);

        return view('front.account.job.my-jobs', compact('jobListings'));
    }

    public function editJob($jobId)
    {
        $jobListing = JobListing::findOrFail($jobId);

        if ($jobListing->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        $categories = Category::where('status', 1)->orderBy('name')->get();
        $jobTypes = JobType::where('status', 1)->orderBy('name')->get();

        return view('front.account.job.edit', compact('jobListing', 'categories', 'jobTypes'));
    }

    public function updateJob(Request $request, JobListing $jobListing)
    {
        if ($jobListing->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'vacancy' => 'required|integer|min:1',
            'salary' => 'nullable|string|max:100',
            'location' => 'required|string|max:255',
            'description' => 'required|string',
            'experience' => 'required|string',
            'company_name' => 'required|string|max:100',
            'company_location' => 'nullable|string|max:255',
            'company_website' => 'nullable|string|max:255',
            'benefits' => 'nullable|string',
            'responsibility' => 'nullable|string',
            'qualifications' => 'nullable|string',
            'keywords' => 'nullable|string',
            'job_type_id' => 'required|exists:job_types,id',
            'is_featured' => 'nullable|boolean',
        ]);

        $jobListing->update(array_merge(
            $request->all(),
            ['is_featured' => $request->has('is_featured')]
        ));

        return redirect()->route('account.myJobs')->with('success', 'Job updated successfully!');
    }

    public function deleteJob(Request $request)
    {
        $jobListing = JobListing::where([
            'user_id' => Auth::id(),
            'id' => $request->jobId
        ])->first();

        if (!$jobListing) {
            return redirect()->route('account.myJobs')->with('error', 'Job not found or unauthorized.');
        }

        $jobListing->delete();

        return redirect()->route('account.myJobs')->with('success', 'Job deleted successfully!');
    }

    // ================= Job Applications =================
    public function myJobApplications()
    {
        $jobApplications = JobApplication::where('user_id', Auth::id())
            ->with(['job.jobType', 'job.category'])
            ->orderBy('created_at', 'DESC')
            ->paginate(5);

        return view('front.account.job.my-job-applications', compact('jobApplications'));
    }

    public function removeJobApplication(Request $request)
    {
        $jobApplication = JobApplication::where([
            'user_id' => Auth::id(),
            'id' => $request->applicationId
        ])->first();

        if (!$jobApplication) {
            return redirect()->route('account.myJobApplications')->with('error', 'Job application not found or unauthorized.');
        }

        $jobApplication->delete();

        return redirect()->route('account.myJobApplications')->with('success', 'Job application deleted successfully!');
    }

    // ================= Saved Jobs =================
    public function savedJobs()
    {
        $savedJobs = SavedJob::where('user_id', Auth::id())
            ->with([
                'job',
                'job.jobType',
                'job.applications',
            ])
            ->orderBy('created_at', 'DESC')
            ->paginate(12);

        return view('front.account.job.savedJobs', compact('savedJobs'));
    }

    public function removeSavedJob(Request $request)
    {
        $request->validate([
            'savedJobId' => 'required|integer|exists:saved_jobs,id',
        ]);

        $savedJob = SavedJob::where([
            'user_id' => Auth::id(),
            'id' => $request->savedJobId,
        ])->first();

        if (!$savedJob) {
            return redirect()->route('account.savedJobs')->with('error', 'Saved job not found or unauthorized.');
        }

        $savedJob->delete();

        return redirect()->route('account.savedJobs')->with('success', 'Job removed from saved jobs successfully!');
    }
}
