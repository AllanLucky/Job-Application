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

        <form action="{{ route('admin.jobs.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Job Title</label>
                <input type="text" name="title" value="{{ old('title') }}" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Category</label>
                <input type="text" name="category" value="{{ old('category') }}" class="form-control" required>
            </div>

            <button type="submit" class="btn btn-success">Create Job</button>
        </form>
    </div>
@endsection