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
                    <div class="card-header">
                        <h4 class="fw-bold fs-5">
                            Jobs
                            <a href="{{ route('admin.jobs.create') }}" class="btn btn-success float-end">
                                Add Job
                            </a>
                        </h4>
                    </div>

                    <div class="card-body">
                        <table class="table table-bordered table-striped align-middle">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Title</th>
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
                                            <a href="{{ route('admin.jobs.applicants', $jobListing->id) }}" class="btn btn-sm">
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
                                                class="btn btn-primary btn-sm me-3">Edit</a>

                                            @if ($jobListing->is_active)
                                                <a href="{{ route('admin.jobs.deactivate', $jobListing->id) }}"
                                                    class="btn btn-warning btn-sm me-3">Deactivate</a>
                                            @else
                                                <a href="{{ route('admin.jobs.activate', $jobListing->id) }}"
                                                    class="btn btn-success btn-sm me-3">Activate</a>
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
                                        <td colspan="7" class="text-center">No jobs found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection