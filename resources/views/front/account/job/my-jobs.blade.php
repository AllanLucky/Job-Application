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

                    {{-- Success Message --}}
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    {{-- Validation Errors --}}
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
                                <div>
                                    <h3 class="fs-4 mb-1">My Jobs</h3>
                                </div>
                                <div style="margin-top: -10px;">
                                    <a href="{{ route('account.createJob') }}" class="btn btn-primary">Post a Job</a>
                                </div>
                            </div>

                            <div class="table-responsive">
                                <table class="table">
                                    <thead class="bg-light">
                                        <tr>
                                            <th scope="col">Title</th>
                                            <th scope="col">Job Created</th>
                                            <th scope="col">Applicants</th>
                                            <th scope="col">Status</th>
                                            <th scope="col">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody class="border-0">
                                        @if ($jobListings->isNotEmpty())
                                            @foreach ($jobListings as $jobListing)
                                                <tr class="active">
                                                    <td>
                                                        <div class="job-name fw-500">
                                                            {{ $jobListing->title }}
                                                        </div>
                                                        <div class="info1">
                                                            {{ ucfirst($jobListing->jobType->name ?? '—') }} ·
                                                            {{ $jobListing->location }}
                                                        </div>
                                                    </td>
                                                    <td>
                                                        {{ $jobListing->created_at->format('d M, Y') }}
                                                    </td>
                                                    <td>
                                                        {{ $jobListing->applicants_count ?? '0' }} Applications
                                                    </td>
                                                    <td>
                                                        <div
                                                            class="job-status text-capitalize fw-bold 
                                                                                    {{ $jobListing->status === 'active' || $jobListing->status == 1 ? 'text-success' : 'text-danger' }}">
                                                            {{ $jobListing->status === 'active' || $jobListing->status == 1 ? 'Active' : 'Block' }}
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="action-dots float-end">
                                                            <a href="#" data-bs-toggle="dropdown" aria-expanded="false">
                                                                <i class="fa fa-ellipsis-v" aria-hidden="true"></i>
                                                            </a>
                                                            <ul class="dropdown-menu dropdown-menu-end">
                                                                <li>
                                                                    <a class="dropdown-item" href="">
                                                                        <i class="fa fa-eye"></i> View
                                                                    </a>
                                                                </li>
                                                                <li>
                                                                    <a class="dropdown-item" href="">
                                                                        <i class="fa fa-edit"></i> Edit
                                                                    </a>
                                                                </li>
                                                                <li>
                                                                    <form action="" method="POST" class="d-inline">
                                                                        @csrf
                                                                        @method('DELETE')
                                                                        <button type="submit" class="dropdown-item">
                                                                            <i class="fa fa-trash"></i> Remove
                                                                        </button>
                                                                    </form>
                                                                </li>
                                                            </ul>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        @else
                                            <tr>
                                                <td colspan="5" class="text-center py-4">
                                                    You have not posted any jobs yet.
                                                </td>
                                            </tr>
                                        @endif
                                    </tbody>
                                </table>
                                {{-- Pagination Links --}}
                                <div class="mt-3">
                                    {{ $jobListings->links() }}
                                </div>
                            </div>
                        </div>
                    </div> {{-- End Main Content --}}
                </div>
            </div>
        </div>
    </section>
@endsection