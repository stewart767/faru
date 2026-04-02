@extends('layouts.app')

@section('title', $page->title)
@section('meta_description', $page->meta_description)
@section('meta_keywords', $page->meta_keywords)

@section('content')
    <!-- Page Header Start -->
    <div class="container-fluid page-header py-5 mb-5 wow fadeIn" data-wow-delay="0.1s" style="{{ $page->image ? 'background: url(' . \App\Support\Media::url($page->image) . ') center center no-repeat; background-size: cover;' : '' }}">
        <div class="container py-5">
            <h1 class="display-3 text-white animated slideInRight">{{ $page->title }}</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb animated slideInRight mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ $page->title }}</li>
                </ol>
            </nav>
        </div>
    </div>
    <!-- Page Header End -->

    <!-- Page Content Start -->
    <div class="container-xxl py-5">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-12 pt-3 wow fadeIn" data-wow-delay="0.5s">
                    {!! $page->content !!}
                </div>
            </div>
        </div>
    </div>
    <!-- Page Content End -->
@endsection
