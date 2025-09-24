@extends('front.layouts.app')

@section('main')
    <div class="container py-5">
        <h4 class="fw-bold mb-4">Add New Job</h4>

        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <form action="{{ route('account.storeJob') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Job Title</label>
                <input type="text" name="title" value="{{ old('title') }}" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Category</label>
                <select name="category_id" class="form-select" required>
                    <option value="">Select Category</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Job Type</label>
                <select name="job_type_id" class="form-select" required>
                    <option value="">Select Job Type</option>
                    @foreach($jobTypes as $type)
                        <option value="{{ $type->id }}" {{ old('job_type_id') == $type->id ? 'selected' : '' }}>
                            {{ $type->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Vacancy</label>
                <input type="number" name="vacancy" value="{{ old('vacancy') }}" class="form-control" min="1" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Salary</label>
                <input type="text" name="salary" value="{{ old('salary') }}" class="form-control">
            </div>

            <div class="mb-3">
                <label class="form-label">Location</label>
                <input type="text" name="location" value="{{ old('location') }}" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Experience</label>
                <input type="text" name="experience" value="{{ old('experience') }}" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" rows="4" required>{{ old('description') }}</textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Company Name</label>
                <input type="text" name="company_name" value="{{ old('company_name') }}" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Company Location</label>
                <input type="text" name="company_location" value="{{ old('company_location') }}" class="form-control">
            </div>

            <div class="mb-3">
                <label class="form-label">Company Website</label>
                <input type="url" name="company_website" value="{{ old('company_website') }}" class="form-control">
            </div>

            <div class="mb-3">
                <label class="form-label">Benefits</label>
                <textarea name="benefits" class="form-control" rows="3">{{ old('benefits') }}</textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Responsibilities</label>
                <textarea name="responsibility" class="form-control" rows="3">{{ old('responsibility') }}</textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Qualifications</label>
                <textarea name="qualifications" class="form-control" rows="3">{{ old('qualifications') }}</textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Keywords</label>
                <input type="text" name="keywords" value="{{ old('keywords') }}" class="form-control">
            </div>

            <div class="form-check mb-3">
                <input type="checkbox" name="is_featured" class="form-check-input" id="is_featured" {{ old('is_featured') ? 'checked' : '' }}>
                <label class="form-check-label" for="is_featured">Featured Job</label>
            </div>

            <button type="submit" class="btn btn-success">Create Job</button>
        </form>
    </div>
@endsection