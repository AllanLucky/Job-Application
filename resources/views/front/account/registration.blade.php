@extends('front.layouts.app')

@section('main')
    <section class="section-5 border-0 shadow-lg">
        <div class="container my-5">
            <div class="py-lg-2">&nbsp;</div>
            <div class="row d-flex justify-content-center">
                <div class="col-md-4">
                    <img src="{{ asset('assets/images/banner3.jpg') }}" alt="Banner Image" class="img-fluid w-100 mt-5"
                        style="height: 80vh;">
                </div>
                <div class="col-md-8">

                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="card border-0 p-5">
                        <a href="{{ route('account.login') }}"
                            class="text-dark fw-bold text-center d-block mb-4 fs-3">Register</a>

                        <form action="{{ route('account.registration.store') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label for="name" class="mb-2">Name</label>
                                <input type="text" name="name" id="name" class="form-control" placeholder="Enter Name"
                                    value="{{ old('name') }}" required>
                            </div>
                            <div class="mb-3">
                                <label for="email" class="mb-2">Email</label>
                                <input type="email" name="email" id="email" class="form-control" placeholder="Enter Email"
                                    value="{{ old('email') }}" required>
                            </div>
                            <div class="mb-3">
                                <label for="password" class="mb-2">Password</label>
                                <input type="password" name="password" id="password" class="form-control"
                                    placeholder="Enter Password" required>
                            </div>
                            <div class="mb-3">
                                <label for="password_confirmation" class="mb-2">Confirm Password</label>
                                <input type="password" name="password_confirmation" id="password_confirmation"
                                    class="form-control" placeholder="Confirm Password" required>
                            </div>
                            <button type="submit" class="btn btn-success mt-2">Register</button>
                        </form>
                    </div>

                    <div class="mt-1 text-center">
                        <p>Already have an account? <a href="{{ route('account.login') }}" class="btn btn-outline-success me-1">Login</a>
                        </p>
                    </div>

                </div>
            </div>
        </div>
    </section>
@endsection