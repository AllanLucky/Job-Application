@extends('front.layouts.app')

@section('main')
    {{-- Banner Section --}}
    <section class="section-0 lazy d-flex bg-image-style dark align-items-center"
        data-bg="{{ asset('assets/images/banner5.jpg') }}">
        <div class="container">
            <div class="row">
                <div class="col-12 col-xl-8">
                    <h1>Find your dream job</h1>
                    <p>Thousands of jobs available.</p>
                    <div class="banner-btn mt-5">
                        <a href="{{ route('jobs') }}" class="btn btn-success mb-4 mb-sm-0">Explore Now</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    {{-- Search Section --}}
    <section class="section-1 py-5">
        <div class="container-fluid">
            <div class="card border-0 shadow p-5">
                <form action="{{ route('jobs') }}" method="GET" aria-label="Job Search">
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <input type="text" class="form-control" name="keyword" placeholder="Keywords"
                                value="{{ request('keyword') }}">
                        </div>
                        <div class="col-md-3 mb-3">
                            <input type="text" class="form-control" name="location" placeholder="Location"
                                value="{{ request('location') }}">
                        </div>
                        <div class="col-md-3 mb-3">
                            <select name="category" class="form-control">
                                <option value="">Select a Category</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}"
                                        {{ request('category') == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-success btn-block">Search</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </section>
    {{-- Popular Categories --}}
    <section class="section-2 bg-2 py-5">
        <div class="container-fluid">
            <h2>Popular Categories</h2>
            <div class="row pt-5">
                @forelse ($categories as $category)
                    <div class="col-lg-4 col-xl-3 col-md-6 mb-4">
                        <div class="single_catagory text-center border p-4 shadow-lg bg-white rounded">
                            <div class="mb-3">
                                <i class="{{ $category->icon ?? 'fa fa-briefcase' }} fa-2x text-primary"></i>
                            </div>
                            <a href="{{ route('jobs', ['category' => $category->id]) }}"
                               class="text-decoration-none text-success">
                                <h4 class="pb-2 fs-6">{{ $category->name }}</h4>
                            </a>
                            <p class="mb-0">
                                <span>{{ $category->jobListings()->count() }}</span> Available positions
                            </p>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <p class="text-muted">No categories found.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>
    {{-- Featured Jobs --}}
    <section class="section-3 py-5">
        <div class="container-fluid">
            <h2 class="mb-4">Featured Jobs</h2>
            <div class="row">
                @forelse ($featuredJobs as $featuredJob)
                    <div class="col-md-4 mb-4">
                        <div class="card border-0 shadow-lg h-100">
                            <div class="card-body p-4">
                                <h3 class="fs-5 mb-3 text-success">{{ $featuredJob->title }}</h3>
                                <p class="text-muted">{{ Str::limit($featuredJob->description, 100) }}</p>
                                <div class="bg-light p-3 border rounded">
                                    <p class="mb-2">
                                        <i class="fa fa-map-marker fw-bold me-2"></i>
                                        {{ $featuredJob->location ?? 'N/A' }}
                                    </p>
                                    <p class="mb-2">
                                        <i class="fa fa-clock-o fw-bold me-2"></i>
                                        {{ $featuredJob->jobType->name ?? 'N/A' }}
                                    </p>
                                    <p class="mb-0">
                                        <i class="fa fa-usd fw-bold me-2"></i>
                                        {{ $featuredJob->salary ?? 'Negotiable' }}
                                    </p>
                                </div>
                                <div class="d-grid mt-3">
                                    <a href="{{ route('jobDetail', $featuredJob->id) }}" class="btn btn-success btn-lg">
                                        View Details
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <p class="text-center text-muted">No featured jobs available at the moment.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>
    {{-- Latest Jobs --}}
    <section class="section-3 bg-2 py-5">
        <div class="container-fluid">
            <h2>Latest Jobs</h2>
            <div class="row pt-5">
                <div class="job_listing_area">
                    <div class="job_lists">
                        <div class="row">
                            @forelse ($latestJobs as $latestJob)
                                <div class="col-md-4 mb-4">
                                    <div class="card border-0 shadow-lg h-100">
                                        <div class="card-body p-4">
                                            <h3 class="fs-5 mb-3 text-success">{{ $latestJob->title }}</h3>
                                            <p class="text-muted">{{ Str::limit($latestJob->description, 100) }}</p>
                                            <div class="bg-light p-3 border rounded">
                                                <p class="mb-2">
                                                    <i class="fa fa-map-marker fw-bold me-2"></i>
                                                    {{ $latestJob->location ?? 'N/A' }}
                                                </p>
                                                <p class="mb-2">
                                                    <i class="fa fa-clock-o fw-bold me-2"></i>
                                                    {{ $latestJob->jobType->name ?? 'N/A' }}
                                                </p>
                                                <p class="mb-0">
                                                    <i class="fa fa-usd fw-bold me-2"></i>
                                                    {{ $latestJob->salary ?? 'Negotiable' }}
                                                </p>
                                            </div>
                                            <div class="d-grid mt-3">
                                                <a href="{{ route('jobDetail', $latestJob->id) }}" class="btn btn-success btn-lg">
                                                    View Details
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="col-12">
                                    <p class="text-center text-muted">No latest jobs available at the moment.</p>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
