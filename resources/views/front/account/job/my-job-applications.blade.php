@extends('front.layouts.app')

@section('main')
    <section class="section-5 bg-2">
        <div class="container-fluid py-5">

            {{-- Breadcrumb --}}
            <div class="row">
                <div class="col">
                    <nav aria-label="breadcrumb" class="rounded-3 p-3 mb-4 bg-light">
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">My Applications</li>
                        </ol>
                    </nav>
                </div>
            </div>

            <div class="row">
                {{-- Sidebar --}}
                <div class="col-lg-3">
                    @include('front.account.sidebar')
                </div>

                {{-- Main Content --}}
                <div class="col-lg-9">
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <div class="card border-0 shadow mb-4 p-3">
                        <div class="card-body card-form">
                            <h3 class="fs-4 mb-3">Jobs Applied</h3>

                            <div class="table-responsive">
                                <table class="table">
                                    <thead class="bg-light">
                                        <tr>
                                            <th>Title</th>
                                            <th>Applied On</th>
                                            <th>Applications</th>
                                            <th>Location</th>
                                            <th>Type</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody class="border-0">
                                        @forelse ($jobApplications as $application)
                                            @php $job = $application->job; @endphp
                                            @if ($job)
                                                <tr class="active">
                                                    <td>
                                                        <div class="job-name fw-500">{{ $job->title }}</div>
                                                        <div class="info1">{{ $job->company_name ?? 'N/A' }}</div>
                                                    </td>
                                                    <td>{{ $application->applied_date->format('d M, Y') }}</td>
                                                    <td>{{ $job->applications->count() }}</td>
                                                    <td>{{ $job->location ?? 'N/A' }}</td>
                                                    <td>{{ ucfirst($job->jobType->name ?? 'N/A') }}</td>
                                                    <td><span class="badge bg-success">Applied</span></td>
                                                    <td>
                                                        <div class="dropdown">
                                                            <a href="#" data-bs-toggle="dropdown" class="text-dark">
                                                                <i class="fa fa-ellipsis-v"></i>
                                                            </a>
                                                            <ul class="dropdown-menu dropdown-menu-end">
                                                                <li>
                                                                    <a class="dropdown-item"
                                                                        href="{{ route('jobDetail', $job->id) }}">
                                                                        <i class="fa fa-eye me-2 text-primary"></i> View
                                                                    </a>
                                                                </li>
                                                                <li>
                                                                    <form action="{{ route('account.removeJobApplication') }}"
                                                                        method="POST"
                                                                        onsubmit="return confirm('Are you sure you want to remove this application?');">
                                                                        @csrf
                                                                        @method('DELETE')
                                                                        <input type="hidden" name="applicationId"
                                                                            value="{{ $application->id }}">
                                                                        <button type="submit" class="dropdown-item text-danger">
                                                                            <i class="fa fa-trash me-2 text-danger"></i> Remove
                                                                        </button>
                                                                    </form>
                                                                </li>
                                                            </ul>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @else
                                                <tr>
                                                    <td colspan="7" class="text-center text-muted">
                                                        This job no longer exists.
                                                    </td>
                                                </tr>
                                            @endif
                                        @empty
                                            <tr>
                                                <td colspan="7" class="text-center py-4">
                                                    You haven't applied for any jobs yet.
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>

                                {{-- Pagination --}}
                                <div class="mt-3">
                                    {{ $jobApplications->links() }}
                                </div>
                            </div>
                        </div>
                    </div> {{-- End Card --}}
                </div>
            </div>
        </div>
    </section>
@endsection