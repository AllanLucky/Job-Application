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
                            <li class="breadcrumb-item active" aria-current="page">Account Settings</li>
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
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <div class="card border-0 shadow mb-4 p-3">
                        <div class="card-body card-form">
                            <div class="d-flex justify-content-between">
                                <h3 class="fs-4 mb-1">My Jobs</h3>
                                <a href="{{ route('account.createJob') }}" class="btn btn-success p-3 mb-2">Post a Job</a>
                            </div>

                            <div class="table-responsive">
                                <table class="table">
                                    <thead class="bg-light">
                                        <tr>
                                            <th>Title</th>
                                            <th>Job Created</th>
                                            <th>Applicants</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody class="border-0">
                                        @forelse ($jobListings as $jobListing)
                                            <tr class="active">
                                                <td>
                                                    <div class="job-name fw-500">{{ $jobListing->title }}</div>
                                                    <div class="info1">
                                                        {{ ucfirst($jobListing->jobType->name ?? '—') }} ·
                                                        {{ $jobListing->location }}
                                                    </div>
                                                </td>
                                                <td>{{ $jobListing->created_at->format('d M, Y') }}</td>
                                                <td>{{ $jobListing->applicants_count ?? '0' }} Applications</td>
                                                <td>
                                                    <div
                                                        class="job-status text-capitalize fw-bold {{ $jobListing->status == 'active' || $jobListing->status == 1 ? 'text-success' : 'text-danger' }}">
                                                        {{ $jobListing->status == 'active' || $jobListing->status == 1 ? 'Active' : 'Blocked' }}
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="action-dots float-end">
                                                        <a href="#" data-bs-toggle="dropdown" aria-expanded="false">
                                                            <i class="fa fa-ellipsis-v" aria-hidden="true"></i>
                                                        </a>
                                                        <ul class="dropdown-menu dropdown-menu-end">
                                                            <li>
                                                                <a class="dropdown-item" href="#">
                                                                    <i class="fa fa-eye me-4"></i> View
                                                                </a>
                                                            </li>
                                                            <li>
                                                                <a class="dropdown-item"
                                                                    href="{{ route('account.editJob', ['jobId' => $jobListing->id]) }}"
                                                                    title="Edit Job">
                                                                    <i class="fa fa-edit me-4"></i> Edit
                                                                </a>
                                                            </li>
                                                            <li>
                                                                <form action="{{ route('account.deleteJob', $jobListing->id) }}"
                                                                    method="POST"
                                                                    onsubmit="return confirm('Are you sure you want to delete this job?');">
                                                                    @csrf
                                                                    @method('DELETE')
                                                                    <button type="submit"
                                                                        class="dropdown-item bg-red-500 hover:bg-red-600 text-dark px-4 py-2 rounded">
                                                                        <i class="fa fa-trash me-4"></i>Delete
                                                                    </button>
                                                                </form>

                                                            </li>
                                                        </ul>
                                                    </div>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="5" class="text-center py-4">You have not posted any jobs yet.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>

                                {{-- Pagination --}}
                                <div class="mt-3">
                                    {{ $jobListings->links() }}
                                </div>
                            </div>
                        </div>
                    </div> {{-- End Card --}}
                </div>
            </div>
        </div>
    </section>
@endsection