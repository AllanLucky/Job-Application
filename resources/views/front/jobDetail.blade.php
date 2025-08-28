@extends('front.layouts.app')

@section('main')
<section class="section-4 bg-2">
    <div class="container-fluid pt-5">
        <div class="row">
            <div class="col">
                {{-- Flash Messages --}}
                @foreach (['success', 'warning', 'error'] as $msg)
                    @if (session($msg))
                        <div class="alert alert-{{ $msg === 'error' ? 'danger' : $msg }} alert-dismissible fade show" role="alert">
                            {{ session($msg) }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif
                @endforeach

                <nav aria-label="breadcrumb" class="rounded-3 p-3">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item">
                            <a href="{{ route('jobs') }}">
                                <i class="fa fa-arrow-left"></i> Back to Jobs
                            </a>
                        </li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <div class="container job_details_area">
        <div class="row pb-5">
            <div class="col-md-8">
                <div class="card shadow border-0">
                    <div class="job_details_header">
                        <div class="single_jobs white-bg d-flex justify-content-between">
                            <div class="jobs_left d-flex align-items-center">
                                <div class="jobs_conetent">
                                    <a href="#" class="text-success">
                                        <h4>{{ $job->title }}</h4>
                                    </a>
                                    <div class="links_locat d-flex align-items-center">
                                        <div class="location me-3">
                                            <p><i class="fa fa-map-marker"></i> {{ $job->location }}</p>
                                        </div>
                                        <div class="location">
                                            <p><i class="fa fa-clock-o"></i> {{ $job->jobType->name ?? 'N/A' }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="descript_wrap white-bg">
                        @foreach ([
                            'Job Description' => $job->description ?? 'No description available.',
                            'Responsibilities' => $job->responsibility ?? 'No responsibilities available.',
                            'Qualifications' => $job->qualifications ?? 'No qualifications available.',
                            'Benefits' => $job->benefits ?? 'No benefits listed.'
                        ] as $heading => $content)
                            <div class="single_wrap">
                                <h4>{{ $heading }}</h4>
                                <p style="line-height: 1.3; margin-bottom: 0.5rem;">
                                    {!! nl2br(e($content)) !!}
                                </p>
                            </div>
                        @endforeach
                        
                        <div class="single_wrap">
                            <h4>Experience</h4>
                            <p>{{ $job->experience ?? 'Not specified' }}</p>
                        </div>

                        <div class="single_wrap">
                            <h4>Keywords</h4>
                            <p>{{ $job->keywords ?? 'None' }}</p>
                        </div>

                        <div class="border-bottom mt-4 mb-3"></div>

                        <div class="pt-3 text-end">
                            @auth
                                {{-- Save Job --}}
                                <form action="{{ route('savedJob') }}" method="POST" style="display:inline;" onsubmit="return confirm('Save this job?')">
                                    @csrf
                                    <input type="hidden" name="job_id" value="{{ $job->id }}">
                                    <button type="submit" class="btn btn-outline-success me-2">Save Job</button>
                                </form>

                                {{-- Apply Job --}}
                                <form action="{{ route('applyJob', $job->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Apply for this job?')">
                                    @csrf
                                    <button type="submit" class="btn btn-info">Apply</button>
                                </form>
                            @else
                                <a href="{{ route('login') }}" class="btn btn-outline-success me-2">Login to Save</a>
                                <a href="{{ route('login') }}" class="btn btn-info">Login to Apply</a>
                            @endauth
                        </div>
                    </div>
                </div>
                {{-- Applicants Section --}}
                <div class="card shadow border-0 mt-4">
                    <div class="card-body">
                        <h4 class="mb-3">Applicants ({{ $job->applications->count() }})</h4>

                        @if ($job->applications->isEmpty())
                            <p class="text-muted">No one has applied for this job yet.</p>
                        @else
                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Name</th>
                                            <th>Email</th>
                                            <th>Applied On</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($job->applications as $application)
                                            <tr>
                                                <td>{{ $application->user->name ?? 'N/A' }}</td>
                                                <td>{{ $application->user->email ?? 'N/A' }}</td>
                                                <td>{{ $application->created_at->format('d M, Y') }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    </div>
                </div>
                {{-- End Applicants Section --}}
            </div>

            {{-- Sidebar --}}
            <div class="col-md-4">
                <div class="card shadow border-0">
                    <div class="job_sumary">
                        <div class="summery_header pb-1 pt-4">
                            <h3>Job Summary</h3>
                        </div>
                        <div class="job_content pt-3">
                            <ul>
                                <li>Published on: <span>{{ $job->created_at->format('d M, Y') }}</span></li>
                                <li>Vacancy: <span>{{ $job->vacancy ?? '1 Position' }}</span></li>
                                <li>Salary: <span>{{ $job->salary ?? 'Negotiable' }}</span></li>
                                <li>Location: <span>{{ $job->location }}</span></li>
                                <li>Job Nature: <span>{{ $job->jobType->name ?? 'N/A' }}</span></li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="card shadow border-0 my-4">
                    <div class="job_sumary">
                        <div class="summery_header pb-1 pt-4">
                            <h3>Company Details</h3>
                        </div>
                        <div class="job_content pt-3">
                            <ul>
                                <li>Name: <span>{{ $job->company_name ?? 'XYZ Company' }}</span></li>
                                <li>Location: <span>{{ $job->company_location ?? 'Nairobi' }}</span></li>
                                <li>Website:
                                    <span>
                                        <a href="{{ $job->company_website ?? '#' }}" target="_blank" class="text-success">
                                            {{ $job->company_website ?? 'www.example.com' }}
                                        </a>
                                    </span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            {{-- End Sidebar --}}
        </div>
    </div>
</section>
@endsection

