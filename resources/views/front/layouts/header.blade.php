<section>
    <header>
        <nav class="navbar navbar-expand-lg navbar-light bg-white shadow py-3">
            <div class="container">
                <a class="navbar-brand text-uppercase fw-bold fs-4" href="{{ route('home') }}">CareerVista</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                    aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav ms-0 ms-sm-0 me-auto mb-2 mb-lg-0 ms-lg-4">
                        <li class="nav-item">
                            <a class="nav-link fs-5" aria-current="page" href="{{ route('home') }}">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link fs-5" aria-current="page" href="{{ url('/jobs') }}">Find Jobs</a>
                        </li>
                    </ul>
                    {{-- Action Buttons --}}
                    <a class="btn btn-success fs-5 me-3" href="{{ route('account.createJob') }}">Post a Job</a>

                    @if (!Auth::check())
                        <a class="btn btn-success me-2 fs-5" href="{{ route('account.login') }}">Login</a>
                    @else
                        <a class="btn btn-success me-4 fs-5" href="{{ route('account.profile') }}">Account</a>

                        @if (Auth::user()->role === 'admin')
                            <a class="btn btn-success fs-5" href="{{ route('admin.dashboard') }}">Admin</a>
                        @endif
                    @endif
                    {{-- Icon at the end --}}
                    <span class="ms-3">
                        <i class="fas fa-user-shield fs-4 text-success" title="Admin Panel"></i>
                    </span>
                </div>
            </div>
        </nav>
    </header>
</section>