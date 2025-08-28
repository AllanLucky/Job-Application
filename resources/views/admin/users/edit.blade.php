@extends('front.layouts.app')

@section('main')
    <div class="container py-5">
        <div class="card-header mb-3">
            <h4 class="fw-bold fs-5">Edit User
                <a href="{{ route('admin.users') }}" class="btn btn-success float-end">Back</a>
            </h4>
        </div>

        {{-- Success message --}}
        @if (session('status'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('status') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        {{-- Validation errors --}}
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

        {{-- Blocked user message --}}
        @if ($user->is_blocked)
            <div class="alert alert-warning">
                This user is currently <strong>blocked</strong> and cannot be edited.
            </div>
        @else
            {{-- Edit Form --}}
            <form action="{{ route('admin.users.update', $user->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Name</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">New Password</label>
                    <input type="password" name="password" class="form-control"
                        placeholder="Leave blank to keep current password">
                </div>

                <button type="submit" class="btn btn-success">Update User</button>
            </form>
        @endif
    </div>
@endsection