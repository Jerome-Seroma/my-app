@extends('layouts.portfolio')

@section('title', $portfolio['name'] . ' - contact')

@section('content')

<!-- Hero Section -->

<section class="hero-section">

    <div class="container">

        <h1 class="display-4 mb-3">{{ 'contact' }}</h1>

    </div>

</section>


<!-- Contact Section -->

<section id="contact" class="section">
        
    <div class="container">

        <h2 class="section-title">Get In Touch</h2>

        <!-- Contact content -->
        <p class="lead mb-4">{{ $portfolio['name'] }}</p>
        <p class="lead mb-4">{{ $portfolio['email'] }}</p>
        <p class="lead mb-4">{{ $portfolio['message'] }}</p>
        <button type="button" class="btn btn-warning" onclick="alert('Button clicked!')">Submit</button>

    </div>

</section>
<section class="section">
    
    <nav>
        <div><a href="/portfolio" class="nav-link">Home</a></div>
        <div><a href="/projects" class="nav-link">Projects</a></div>
    </nav>

</section>
@endsection 