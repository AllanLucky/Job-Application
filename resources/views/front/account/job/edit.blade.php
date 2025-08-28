@extends('front.layouts.app')

@section('main')
    <section class="section-5 bg-2">
        <div class="container-fluid py-5">
            <div class="row">
                {{-- Sidebar --}}
                <div class="col-lg-3">
                    @include('front.account.sidebar')
                </div>

                <div class="col-lg-9">
                    {{-- Success Message --}}
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    {{-- Job Edit Form --}}
                    <form action="{{ route('account.updateJob', $jobListing->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="card border-0 shadow mb-4">
                            <div class="card-body card-form p-4">
                                <h3 class="fs-3 mb-4">Edit Job Specifications</h3>

                                {{-- Title and Category --}}
                                <div class="row">
                                    <div class="col-md-6 mb-4">
                                        <label for="title" class="form-label">Title</label>
                                        <input type="text" id="title" name="title" required
                                            class="form-control @error('title') is-invalid @enderror"
                                            placeholder="Job Title"
                                            value="{{ old('title', $jobListing->title) }}">
                                        @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>

                                    <div class="col-md-6 mb-4">
                                        <label for="category_id" class="form-label">Category</label>
                                        <select id="category_id" name="category_id" required
                                            class="form-control @error('category_id') is-invalid @enderror">
                                            <option value="">Select a Category</option>
                                            @foreach ($categories as $category)
                                                <option value="{{ $category->id }}"
                                                    {{ old('category_id', $jobListing->category_id) == $category->id ? 'selected' : '' }}>
                                                    {{ $category->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('category_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>
                                </div>

                                {{-- Job Type and Vacancy --}}
                                <div class="row">
                                    <div class="col-md-6 mb-4">
                                        <label for="job_type_id" class="form-label">Job Type</label>
                                        <select id="job_type_id" name="job_type_id" required
                                            class="form-control @error('job_type_id') is-invalid @enderror">
                                            <option value="">Select a Job Type</option>
                                            @foreach ($jobTypes as $jobType)
                                                <option value="{{ $jobType->id }}"
                                                    {{ old('job_type_id', $jobListing->job_type_id) == $jobType->id ? 'selected' : '' }}>
                                                    {{ $jobType->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('job_type_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>

                                    <div class="col-md-6 mb-4">
                                        <label for="vacancy" class="form-label">Vacancy</label>
                                        <input type="number" id="vacancy" name="vacancy" min="1" required
                                            class="form-control @error('vacancy') is-invalid @enderror"
                                            placeholder="Vacancy"
                                            value="{{ old('vacancy', $jobListing->vacancy) }}">
                                        @error('vacancy') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>
                                </div>

                                {{-- Salary and Location --}}
                                <div class="row">
                                    <div class="col-md-6 mb-4">
                                        <label for="salary" class="form-label">Salary</label>
                                        <input type="text" id="salary" name="salary"
                                            class="form-control @error('salary') is-invalid @enderror"
                                            placeholder="Salary"
                                            value="{{ old('salary', $jobListing->salary) }}">
                                        @error('salary') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>

                                    <div class="col-md-6 mb-4">
                                        <label for="location" class="form-label">Location</label>
                                        <input type="text" id="location" name="location"
                                            class="form-control @error('location') is-invalid @enderror"
                                            placeholder="Location"
                                            value="{{ old('location', $jobListing->location) }}">
                                        @error('location') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>
                                </div>

                                {{-- Textareas --}}
                                @foreach (['description', 'benefits', 'responsibility', 'qualifications'] as $field)
                                    <div class="mb-4">
                                        <label for="{{ $field }}" class="form-label">{{ ucfirst($field) }}</label>
                                        <textarea id="{{ $field }}" name="{{ $field }}" rows="5"
                                            class="form-control @error($field) is-invalid @enderror"
                                            placeholder="{{ ucfirst($field) }}">{{ old($field, $jobListing->$field) }}</textarea>
                                        @error($field) <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>
                                @endforeach

                                {{-- Experience --}}
                                <div class="col-md-12 mb-4">
                                    <label for="experience" class="form-label">Experience</label>
                                    <select id="experience" name="experience"
                                        class="form-control @error('experience') is-invalid @enderror">
                                        <option value="">Select Experience</option>
                                        @for ($i = 1; $i <= 10; $i++)
                                            <option value="{{ $i }}"
                                                {{ old('experience', $jobListing->experience) == $i ? 'selected' : '' }}>
                                                {{ $i }} year{{ $i > 1 ? 's' : '' }}
                                            </option>
                                        @endfor
                                        <option value="10_plus"
                                            {{ old('experience', $jobListing->experience) == '10_plus' ? 'selected' : '' }}>
                                            10+ years
                                        </option>
                                    </select>
                                    @error('experience') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                {{-- Keywords --}}
                                <div class="mb-4">
                                    <label for="keywords" class="form-label">Keywords</label>
                                    <input type="text" id="keywords" name="keywords"
                                        class="form-control @error('keywords') is-invalid @enderror"
                                        placeholder="Keywords"
                                        value="{{ old('keywords', $jobListing->keywords) }}">
                                    @error('keywords') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                {{-- Company Details --}}
                                <h3 class="fs-4 mb-4 mt-5 border-top pt-5">Company Details</h3>

                                <div class="row">
                                    <div class="col-md-6 mb-4">
                                        <label for="company_name" class="form-label">Company Name</label>
                                        <input type="text" id="company_name" name="company_name"
                                            class="form-control @error('company_name') is-invalid @enderror"
                                            placeholder="Company Name"
                                            value="{{ old('company_name', $jobListing->company_name) }}">
                                        @error('company_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>

                                    <div class="col-md-6 mb-4">
                                        <label for="company_location" class="form-label">Company Location</label>
                                        <input type="text" id="company_location" name="company_location"
                                            class="form-control @error('company_location') is-invalid @enderror"
                                            placeholder="Location"
                                            value="{{ old('company_location', $jobListing->company_location) }}">
                                        @error('company_location') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <label for="company_website" class="form-label">Company Website</label>
                                    <input type="text" id="company_website" name="company_website"
                                        class="form-control @error('company_website') is-invalid @enderror"
                                        placeholder="Website"
                                        value="{{ old('company_website', $jobListing->company_website) }}">
                                    @error('company_website') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                            </div>

                            {{-- Submit Button --}}
                            <div class="card-footer p-4 d-flex justify-content-center">
                                <button type="submit" class="btn btn-success">Update Job</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
@endsection
