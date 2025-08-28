<div class="card account-nav border-0 shadow mb-4 mb-lg-0">
    <div class="card-body p-0">
        <ul class="list-group list-group-flush">
            <li class="list-group-item p-3">
                <a href="{{ route('admin.users') }}" class="text-decoration-none">
                    Manage Users
                </a>
            </li>
            <li class="list-group-item p-3">
                <a href="{{ route('admin.jobs.index') }}" class="text-decoration-none">
                    Jobs
                </a>
            </li>
            <li class="list-group-item p-3">
                Job Applications</a>
            </li>
            <li class="list-group-item p-3">
                <a href="{{ route('account.logout') }}" class="text-decoration-none">
                    <i class="fas fa-sign-out-alt me-1"></i> Logout
                </a>
            </li>
        </ul>
    </div>
</div>