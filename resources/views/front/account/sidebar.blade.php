@php use Illuminate\Support\Facades\Auth; @endphp

<div class="card border-0 shadow mb-4 p-3">
    <div class="s-body text-center mt-3">
        @php
            $user = Auth::user();
            $profileImage = $user->image
                ? asset('assets/images/' . $user->image)
                : asset('assets/images/default-avatar.png');
        @endphp

        <img src="{{ $profileImage }}" alt="avatar" class="rounded-circle img-fluid" style="width: 150px;">
        <h5 class="mt-3 pb-2">{{ $user->name }}</h5>
        <p class="text-muted mb-1 fs-5">{{ $user->designation ?? 'Fullstack Developer' }}</p>

        <div class="d-flex justify-content-center mb-2">
            <button data-bs-toggle="modal" data-bs-target="#exampleModal" type="button" class="btn btn-success">
                Change Profile Picture
            </button>
        </div>
    </div>
</div>

<div class="card account-nav border-0 shadow mb-4 mb-lg-0">
    <div class="card-body p-0">
        <ul class="list-group list-group-flush">
            <li class="list-group-item p-3">
                <a href="{{ route('account.profile') }}" class="text-decoration-none">Account Settings</a>
            </li>
            <li class="list-group-item p-3">
                <a href="{{ route('account.createJob') }}" class="text-decoration-none">Post a Job</a>
            </li>
            <li class="list-group-item p-3">
                <a href="{{ route('account.myJobs') }}" class="text-decoration-none">My Jobs</a>
            </li>
            <li class="list-group-item p-3">
                <a href="{{ route('account.myJobApplications') }}" class="text-decoration-none">Jobs Applied</a>
            </li>
            <li class="list-group-item p-3">
                <a href="{{ route('account.savedJobs') }}" class="text-decoration-none">Saved Jobs</a>
            </li>
            <li class="list-group-item p-3">
                <a href="{{ route('account.logout') }}" class="text-decoration-none">Logout</a>
            </li>
        </ul>
    </div>
</div>