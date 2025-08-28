@extends('front.layouts.app')

@section('main')
    <section class="section-5">
        <div class="container my-5 border-0 shadow-lg">
            <div class="row d-flex justify-content-center">
                <div class="col-md-4">
                    <img src="{{ asset('assets/images/banner3.jpg') }}" alt="Banner Image" class="img-fluid w-100 mt-5"
                        style="height: 80vh;">
                </div>
                <div class="col-md-8">
                    <div class="card p-4 border-0">
                        <h1 class="h3 mt-4">Login</h1>

                        @if (session('success'))
                            <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
                                {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif

                        {{-- Display validation/authentication errors --}}
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('account.authenticate') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label for="email" class="mb-2">Email</label>
                                <input type="email" name="email" id="email" class="form-control"
                                    placeholder="example@example.com" value="{{ old('email') }}" required>
                            </div>
                            <div class="mb-3">
                                <label for="password" class="mb-2">Password</label>
                                <input type="password" name="password" id="password" class="form-control"
                                    placeholder="Enter Password" required>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <button type="submit" class="btn btn-success mt-2">Login</button>
                                <a href="forgot-password.html" class="mt-3 btn btn-outline-success">Forgot Password?</a>
                            </div>
                        </form>
                    </div>
                    <div class="mt-4 text-center">
                        <p>Do not have an account? <a href="{{ route('account.registration') }}"
                                class="btn btn-outline-success">Register</a></p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection