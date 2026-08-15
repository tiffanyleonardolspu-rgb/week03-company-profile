@extends('layouts.app')

@section('title', 'Home')

@section('content')

<section class="hero">

    <!-- EXISTING PRINTING IMAGE -->
    <div class="hero-image"></div>

    <!-- HERO TEXT -->
    <div class="hero-content">

        <p class="hero-label">
            Creative Printing Studio
        </p>

        <h1>
            BRING YOUR<br>
            IDEAS TO LIFE.
        </h1>

        <p class="mb-4">
            Vivid Printz provides creative, reliable,
            and high-quality printing solutions for
            individuals, students, businesses,
            and organizations.
        </p>

        <a
            href="{{ route('services') }}"
            class="btn btn-dark btn-lg px-4 py-3"
        >
            Explore Our Services
            <i class="bi bi-arrow-right ms-2"></i>
        </a>

    </div>

</section>

@endsection