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
                            Users List
                            <a href="{{ route('admin.users.create') }}" class="btn btn-success float-end">
                                Add New
                            </a>
                        </h4>
                    </div>

                    <div class="card-body">
                        <table class="table table-bordered table-striped align-middle">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Created At</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($users as $user)
                                    <tr @if($user->is_blocked) class="table-secondary" @endif>
                                        <td>{{ $user->name }}</td>
                                        <td>{{ $user->email }}</td>
                                        <td>{{ $user->created_at->format('M d, Y') }}</td>
                                        <td>
                                            <a href="{{ route('admin.users.edit', $user->id) }}"
                                                class="btn btn-sm btn-warning me-3">
                                                Edit
                                            </a>

                                            <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST"
                                                class="d-inline me-3">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">
                                                    Delete
                                                </button>
                                            </form>

                                            @if ($user->is_blocked)
                                                <form action="{{ route('admin.users.unblock', $user->id) }}" method="POST"
                                                    class="d-inline ms-3">
                                                    @csrf
                                                    <button class="btn btn-sm btn-success">
                                                        Unblock
                                                    </button>
                                                </form>
                                            @else
                                                <form action="{{ route('admin.users.block', $user->id) }}" method="POST"
                                                    class="d-inline ms-2">
                                                    @csrf
                                                    <button class="btn btn-sm btn-secondary">
                                                        Block
                                                    </button>
                                                </form>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4">No users found.</td>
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