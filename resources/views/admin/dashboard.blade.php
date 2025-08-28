@extends('front.layouts.app')

@section('main')
    <section class="section-5 bg-2">
        <div class="container-fluid py-5">
            {{-- Breadcrumb --}}
            <div class="row mb-4">
                <div class="col">
                    <nav aria-label="breadcrumb" class="rounded-3 p-3 bg-white shadow-sm">
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item">
                                <a href="{{ route('home') }}">Home</a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
                        </ol>
                    </nav>
                </div>
            </div>

            <div class="row">
                {{-- Sidebar --}}
                <div class="col-lg-3 mb-4 mb-lg-0">
                    @include('admin.sidebar')
                </div>

                {{-- Main Content --}}
                <div class="col-lg-9">
                    <div class="card border-0 shadow mb-4">
                        <div class="card-body">
                            <h5 class="p-3">
                                @auth
                                    Hello Mr. {{ Auth::user()->name }}, welcome! Have a great day ahead of you!!!!!.
                                @endauth
                            </h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection