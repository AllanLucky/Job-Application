@extends('front.layouts.app')

@section('main')
<section class="section-3 py-5 bg-2">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12 col-md-10">
                <h2>Find Jobs</h2>
            </div>
            <div class="col-12 col-md-2">
                <div class="text-end">
                    <form action="{{ route('jobs') }}" method="GET" id="sortForm">
                        @foreach(request()->except('sort') as $name => $value)
                            @if(is_array($value))
                                @foreach($value as $v)
                                    <input type="hidden" name="{{ $name }}[]" value="{{ $v }}">
                                @endforeach
                            @else
                                <input type="hidden" name="{{ $name }}" value="{{ $value }}">
                            @endif
                        @endforeach
                        <select name="sort" class="form-control" onchange="document.getElementById('sortForm').submit();">
                            <option value="1" {{ request('sort') == '1' ? 'selected' : '' }}>Latest</option>
                            <option value="0" {{ request('sort') == '0' ? 'selected' : '' }}>Oldest</option>
                        </select>
                    </form>
                </div>
            </div>
        </div>

        <div class="row pt-5">
            {{-- Sidebar Filters --}}
            <div class="col-md-4 col-lg-3 sidebar mb-4">
                <form action="{{ route('jobs') }}" method="GET" id="searchForm">
                    <div class="card border-0 shadow-lg p-4">
                        <div class="mb-4">
                            <h2>Keywords</h2>
                            <input type="text" name="keyword" value="{{ request('keyword') }}" class="form-control" placeholder="Keywords">
                        </div>

                        <div class="mb-4">
                            <h2>Location</h2>
                            <input type="text" name="location" value="{{ request('location') }}" class="form-control" placeholder="Location">
                        </div>

                        <div class="mb-4">
                            <h2>Category</h2>
                            <select name="category" class="form-control">
                                <option value="">Select a Category</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-5">
                            <h2>Job Type</h2>
                            @foreach ($jobTypes as $type)
                                <div class="form-check mb-2">
                                    <input
                                        class="form-check-input"
                                        name="job_type[]"
                                        type="checkbox"
                                        value="{{ $type->id }}"
                                        id="job-type-{{ $type->id }}"
                                        {{ is_array(request('job_type')) && in_array($type->id, request('job_type')) ? 'checked' : '' }}
                                    >
                                    <label class="form-check-label" for="job-type-{{ $type->id }}">
                                        {{ $type->name }}
                                    </label>
                                </div>
                            @endforeach
                        </div>

                        <div class="mb-3">
                            <h2>Experience</h2>
                            <select name="experience" class="form-control">
                                <option value="">Select Experience</option>
                                @for ($i = 1; $i <= 10; $i++)
                                    <option value="{{ $i }}" {{ request('experience') == $i ? 'selected' : '' }}>
                                        {{ $i }} {{ \Illuminate\Support\Str::plural('Year', $i) }}
                                    </option>
                                @endfor
                                <option value="10+" {{ request('experience') == '10+' ? 'selected' : '' }}>10+ Years</option>
                            </select>
                        </div>

                        <div class="d-flex justify-content-between">
                            <button type="submit" class="btn btn-success">Search</button>
                            <a href="{{ route('jobs') }}" class="btn btn-info">Reset</a>
                        </div>
                    </div>
                </form>
            </div>

            {{-- Job Listings --}}
            <div class="col-md-8 col-lg-9">
                <div class="job_listing_area">
                    <div class="job_lists">
                        <div class="row">
                            @if ($jobListings->isNotEmpty())
                                @foreach ($jobListings as $jobListing)
                                    <div class="col-md-4 mb-4">
                                        <div class="card border-0 p-3 shadow mb-4 h-100">
                                            <div class="card-body">
                                                <h3 class="fs-5 text-success mb-2">{{ $jobListing->title }}</h3>
                                                <p>{{ Str::limit($jobListing->description, 100) }}</p>

                                                <div class="bg-light p-3 border">
                                                    <p class="mb-0">
                                                        <strong><i class="fa fa-map-marker"></i></strong>
                                                        <span class="ps-1">{{ $jobListing->location ?? 'N/A' }}</span>
                                                    </p>
                                                    <p class="mb-0">
                                                        <strong><i class="fa fa-clock-o"></i></strong>
                                                        <span class="ps-1">{{ $jobListing->jobType->name ?? 'N/A' }}</span>
                                                    </p>
                                                    <p class="mb-0">
                                                        <strong><i class="fa fa-usd"></i></strong>
                                                        <span class="ps-1">{{ $jobListing->salary ?? 'Negotiable' }}</span>
                                                    </p>
                                                </div>

                                                <div class="d-grid mt-3">
                                                    <a href="{{ route('jobDetail', $jobListing->id) }}" class="btn btn-success">View Details</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            @else
                                <div class="col-12">
                                    <div class="alert alert-warning text-center">No jobs found.</div>
                                </div>
                            @endif
                        </div>
                    </div>

                    {{-- Pagination --}}
                    <div class="mt-4">
                        {{ $jobListings->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
