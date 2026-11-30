@extends('layouts.app')

@section('title', $seo['title'])

@section('meta')
    <x-seo-meta :seo="$seo" />
@endsection

@section('content')
    <div class="container py-4 py-lg-5">
        @if ($personalInfo)
            <h1 class="fw-bold mb-2">Contact</h1>
            <p class="profile-muted mb-4">Have a question or an opportunity? Send me a message and I'll reply by email.</p>

            <div class="row g-4">
                <div class="col-lg-7">
                    @include('contact.partials.form')
                </div>

                <div class="col-lg-5">
                    @include('contact.partials.links', ['personalInfo' => $personalInfo, 'resumeUrl' => $resumeUrl])
                </div>
            </div>
        @else
            <div class="py-5 text-center">
                <h1>Contact coming soon</h1>
                <p class="profile-muted">Run <code>php artisan db:seed</code> to load the profile.</p>
            </div>
        @endif
    </div>
@endsection
