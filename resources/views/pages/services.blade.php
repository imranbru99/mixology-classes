@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Shakerlane runs intro cocktail labs, advanced spirit tracks, private party classes, corporate team builds, bartender skills intensives, and at-home kit workshops across Portland.</p>
        <div class="grid-3">
            @foreach([
                ['intro-cocktail-lab','Intro Cocktail Lab','https://images.unsplash.com/photo-1514362545857-3bc16c4c7d1b?auto=format&fit=crop&w=1600&q=80'],
                ['advanced-spirit-track','Advanced Spirit Track','https://images.unsplash.com/photo-1551024709-8f23befc0f44?auto=format&fit=crop&w=1600&q=80'],
                ['private-party-class','Private Party Class','https://images.unsplash.com/photo-1470337458703-46ad1756a187?auto=format&fit=crop&w=1600&q=80'],
                ['corporate-team-build','Corporate Team Build','https://images.unsplash.com/photo-1551538827-9c037cb4f32a?auto=format&fit=crop&w=1600&q=80'],
                ['bartender-skills-intensive','Bartender Skills Intensive','https://images.unsplash.com/photo-1536935338788-846bb9981813?auto=format&fit=crop&w=1600&q=80'],
                ['at-home-kit-workshop','At-Home Kit Workshop','https://images.unsplash.com/photo-1546171753-97d7676e4602?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad"><h3>{{ $title }}</h3></div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
