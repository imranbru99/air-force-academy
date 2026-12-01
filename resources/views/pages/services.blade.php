@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Afacrest offers Aeronautical Skills Diagnostic, Flight Sciences Coaching, Aviation Doctrine Review Block, Dundigal Lab Studio, Graduate Aviation Sciences Cohort, and Commandant Progress Review across Hyderabad, Dundigal, Secunderabad, Medchal & Telangana Metro.</p>
        <div class="grid-3">
            @foreach([
                ['aeronautical-skills-diagnostic','Aeronautical Skills Diagnostic','https://images.unsplash.com/photo-1504917591158-50959af42fc4?auto=format&fit=crop&w=1600&q=80'],
                ['flight-sciences-coaching','Flight Sciences Coaching','https://images.unsplash.com/photo-1582719478250-29e1fe6b5f33?auto=format&fit=crop&w=1600&q=80'],
                ['aviation-doctrine-review-block','Aviation Doctrine Review Block','https://images.unsplash.com/photo-1532619576448-2c9c4443d03c?auto=format&fit=crop&w=1600&q=80'],
                ['dundigal-lab-studio','Dundigal Lab Studio','https://images.unsplash.com/photo-1581091226825-a6eabb98d507?auto=format&fit=crop&w=1600&q=80'],
                ['graduate-aviation-sciences-cohort','Graduate Aviation Sciences Cohort','https://images.unsplash.com/photo-1465146634211-6d5555739191?auto=format&fit=crop&w=1600&q=80'],
                ['air-commandant-progress-review','Commandant Progress Review','https://images.unsplash.com/photo-1524177813758-c1d9f3b70437?auto=format&fit=crop&w=1600&q=80'],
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
