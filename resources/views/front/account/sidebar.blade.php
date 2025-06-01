<div class="card border-0 shadow mb-4 p-3">
    <div class="s-body text-center mt-3">
        @php
            $user = Auth::user();
            // Use user's image or fallback to default avatar
            $profileImage = $user->image ? asset('assets/images/' . $user->image) : asset('assets/images/default-avatar.png');
        @endphp

        <img src="{{ $profileImage }}" alt="avatar" class="rounded-circle img-fluid" style="width: 150px;">

        <h5 class="mt-3 pb-2">{{ $user->name }}</h5>

        <p class="text-muted mb-1 fs-5">{{ $user->designation ?? 'Fullstack-Developer' }}</p>

        <div class="d-flex justify-content-center mb-2">
            <button data-bs-toggle="modal" data-bs-target="#exampleModal" type="button" class="btn btn-primary">Change
                Profile Picture</button>
        </div>
    </div>
</div>

<div class="card account-nav border-0 shadow mb-4 mb-lg-0">
    <div class="card-body p-0">
        <ul class="list-group list-group-flush">
            <li class="list-group-item d-flex justify-content-between p-3">
                <a href="{{ route('account.profile') }}">Account Settings</a>
            </li>
            <li class="list-group-item d-flex justify-content-between align-items-center p-3">
                <a href="#">Post a Job</a>
            </li>
            <li class="list-group-item d-flex justify-content-between align-items-center p-3">
                <a href="{{ route('account.myJobs') }}">My Jobs</a>
            </li>

            <li class="list-group-item d-flex justify-content-between align-items-center p-3">
                <a href="#">Jobs Applied</a>
            </li>
            <li class="list-group-item d-flex justify-content-between align-items-center p-3">
                <a href="#">Saved Jobs</a>
            </li>
            <li class="list-group-item d-flex justify-content-between align-items-center p-3">
                <a href="{{ route('account.logout') }}">Logout</a>
            </li>
        </ul>
    </div>
</div>