@extends('layouts.portfolio')

@section('title', $portfolio['name'] . ' - project')

@section('content')

<!-- Hero Section -->

<section class="hero-section">

    <div class="container">
        
        <h1 class="display-4 mb-3">{{ 'Projects' }}</h1>
        
    </div>

</section>


<!-- Projects Section -->

<section id="projects" class="section bg-light">

    <div class="container">

        <h2 class="section-title">Best Seller!</h2>
        <img src="https://www.pressurecookrecipes.com/wp-content/uploads/2021/01/instant-pot-steamed-buns.jpg" alt="steam" width="100" height="100">
        <!-- Projects content -->
        @foreach ($portfolio['products'] as $key => $titles)
            @foreach ($titles as $desc)
                <p class="lead mb-4">{{ $desc}}</p>
            @endforeach
        @endforeach

    </div>

    <div class="container">

        <h2 class="section-title">A Classic</h2>
        <img src="https://tse3.mm.bing.net/th/id/OIP.BJVyC-oZZ2vsn7iZfHpLXAHaHa?rs=1&pid=ImgDetMain&o=7&rm=3" alt="steam" width="100" height="100">
        <!-- Projects content -->
        @foreach ($portfolio['product'] as $key => $titles)
            @foreach ($titles as $desc)
                <p class="lead mb-4">{{ $desc}}</p>
            @endforeach
        @endforeach

    </div>

    <div class="container">

        <h2 class="section-title">Limited Time Only!</h2>
        <img src="https://tse4.mm.bing.net/th/id/OIP.brXAEA1lJtCSOsQrclrEuwHaHa?rs=1&pid=ImgDetMain&o=7&rm=3" alt="steam" width="100" height="100">
        <!-- Projects content -->
        @foreach ($portfolio['product3'] as $key => $titles)
            @foreach ($titles as $desc)
                <p class="lead mb-4">{{ $desc}}</p>
            @endforeach
        @endforeach

    </div>

</section>


</section>
<section class="section">

    <nav>
        <div><a href="/portfolio" class="nav-link">Home</a></div>
        <div><a href="/contact" class="nav-link">Contact</a></div>
    </nav>

</section>
@endsection