@extends('front.layouts.app')

@section('main')
    <div class="container-fluid mt-5">
        <div class="row">
            <div class="col-md-12">

                @if (session('status'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('status') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4 class="fw-bold fs-5 mb-0">Jobs</h4>
                        <a href="{{ route('admin.jobs.create') }}" class="btn btn-success">Add Job</a>
                    </div>

                    <div class="card-body">
                        <table class="table table-bordered table-striped align-middle">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Title</th>
                                    <th>Featured</th>
                                    <th>Applications</th>
                                    <th>Created By</th>
                                    <th>Posted On</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($jobListings as $jobListing)
                                    <tr>
                                        <td>{{ $jobListing->id }}</td>
                                        <td>{{ $jobListing->title }}</td>
                                        <td>
                                            @if($jobListing->is_featured)
                                                <span class="badge bg-warning text-dark">Featured</span>
                                            @else
                                                <span class="badge bg-secondary">No</span>
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{ route('admin.jobs.applicants', $jobListing->id) }}"
                                                class="btn btn-sm btn-info">
                                                Applicants ({{ $jobListing->applicantUserCount }})
                                            </a>
                                        </td>
                                        <td>{{ $jobListing->user->name }}</td>
                                        <td>{{ $jobListing->created_at->format('M d, Y') }}</td>
                                        <td>
                                            <span class="badge {{ $jobListing->is_active ? 'bg-success' : 'bg-secondary' }}">
                                                {{ $jobListing->is_active ? 'Active' : 'Inactive' }}
                                            </span>
                                        </td>
                                        <td>
                                            <a href="{{ route('admin.jobs.edit', $jobListing->id) }}"
                                                class="btn btn-primary btn-sm me-2">Edit</a>

                                            @if ($jobListing->is_active)
                                                <a href="{{ route('admin.jobs.deactivate', $jobListing->id) }}"
                                                    class="btn btn-warning btn-sm me-2">Deactivate</a>
                                            @else
                                                <a href="{{ route('admin.jobs.activate', $jobListing->id) }}"
                                                    class="btn btn-success btn-sm me-2">Activate</a>
                                            @endif

                                            <form action="{{ route('admin.jobs.destroy', $jobListing->id) }}" method="POST"
                                                class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm"
                                                    onclick="return confirm('Are you sure you want to delete this job?')">
                                                    Delete
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center">No jobs found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>

                        @if ($jobListings->hasPages())
                            <div class="mt-3">
                                {{ $jobListings->links() }}
                            </div>
                        @endif
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection