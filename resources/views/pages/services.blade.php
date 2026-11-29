@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Oasisfold provides Middle East briefs, desert desks, souk stacks, heritage itineraries, kit routing, and tour-week support for Houston and Texas Gulf Coast travelers.</p>
        <div class="grid-3">
            @foreach([
                ['middle-east-brief','Middle East Brief','https://images.unsplash.com/photo-1512453979798-5ea266f8880c?auto=format&fit=crop&w=1600&q=80'],
                ['desert-desk','Desert Desk','https://images.unsplash.com/photo-1518684079-3c930d537eca?auto=format&fit=crop&w=1600&q=80'],
                ['souk-stack','Souk Stack','https://images.unsplash.com/photo-1580674684081-7617fbf3d745?auto=format&fit=crop&w=1600&q=80'],
                ['heritage-itinerary','Heritage Itinerary','https://images.unsplash.com/photo-1546412414-e1885256303f?auto=format&fit=crop&w=1600&q=80'],
                ['desert-kit-routing','Desert-Kit Routing','https://images.unsplash.com/photo-1518548419970-58e3b4079ab2?auto=format&fit=crop&w=1600&q=80'],
                ['tour-week-support','Tour-Week Support','https://images.unsplash.com/photo-1466442929977-17f833a4aeae?auto=format&fit=crop&w=1600&q=80'],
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
