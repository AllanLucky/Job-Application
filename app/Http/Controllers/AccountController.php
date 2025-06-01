<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\JobType;
use App\Models\Category;
use App\Models\JobListing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AccountController extends Controller
{
    // Apply auth middleware only to job-related methods
    public function __construct()
    {
        $this->middleware('auth')->only(['createJob', 'storeJob', 'myjobs']);
    }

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

        $user = new User();
        $user->name = $request->name;
        $user->email = $request->email;
        $user->password = Hash::make($request->password);
        $user->save();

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
            'Mobile' => 'required|string|max:20',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $user = Auth::user();

         /** @var \App\Models\User $user */

        // Handle image upload
        if ($request->hasFile('image')) {
            if ($user->image && file_exists(public_path('assets/images/' . $user->image))) {
                unlink(public_path('assets/images/' . $user->image));
            }

            $file = $request->file('image');
            $filename = time() . '.' . $file->getClientOriginalExtension();

            $file->move(public_path('assets/images'), $filename);

            $user->image = $filename;
        }

        $user->name = $request->name;
        $user->email = $request->email;
        $user->designation = $request->designation;
        $user->Mobile = $request->Mobile;

        $user->save();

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

    public function logout()
    {
        Auth::logout();
        return redirect()->route('account.login');
    }

    public function createJob()
    {
        $categories = Category::orderBy('name', 'ASC')->where('status', 1)->get();
        $jobTypes = JobType::orderBy('name', 'ASC')->where('status', 1)->get();

        return view('front.account.job.create', [
            'categories' => $categories,
            'jobTypes' => $jobTypes,
        ]);
    }

    public function storeJob(Request $request)
    {
        // Just in case, check user logged in (middleware should handle this)
        if (!Auth::check()) {
            return redirect()->route('account.login')->with('error', 'Please login to post a job.');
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
        ]);

        JobListing::create([
            'user_id' => Auth::user()->id,
            'title' => $request->title,
            'category_id' => $request->category_id,
            'vacancy' => $request->vacancy,
            'salary' => $request->salary,
            'location' => $request->location,
            'description' => $request->description,
            'benefits' => $request->benefits,
            'responsibility' => $request->responsibility,
            'qualifications' => $request->qualifications,
            'keywords' => $request->keywords,
            'company_name' => $request->company_name,
            'company_location' => $request->company_location,
            'company_website' => $request->company_website,
            'experience' => $request->experience,
            'job_type_id' => $request->job_type_id,
        ]);

        return redirect()->route('account.createJob')->with('success', 'Job created successfully!');
    }

    public function myjobs()
    {
       $jobListings = JobListing::where('user_id', Auth::id())->with('jobType')->paginate(5);

        return view('front.account.job.my-jobs',[
             'jobListings' => $jobListings,
        ]);
      
    }
}
