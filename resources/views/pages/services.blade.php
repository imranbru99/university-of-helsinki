@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Helsinkwell offers Baltic Skills Diagnostic, Data Science Coaching, Open Science Review Block, Winter Lab Studio, Graduate Baltic Cohort, and Dean Progress Review across Helsinki, Espoo, Vantaa, Tampere & Southern Finland.</p>
        <div class="grid-3">
            @foreach([
                ['baltic-skills-diagnostic','Baltic Skills Diagnostic','https://images.unsplash.com/photo-1451187583697-71c0209495ee?auto=format&fit=crop&w=1600&q=80'],
                ['data-science-coaching','Data Science Coaching','https://images.unsplash.com/photo-1504917591158-50959af42fc4?auto=format&fit=crop&w=1600&q=80'],
                ['open-science-review-block','Open Science Review Block','https://images.unsplash.com/photo-1560523160-4ca8c7921c24?auto=format&fit=crop&w=1600&q=80'],
                ['winter-lab-studio','Winter Lab Studio','https://images.unsplash.com/photo-1532619576448-2c9c4443d03c?auto=format&fit=crop&w=1600&q=80'],
                ['graduate-baltic-cohort','Graduate Baltic Cohort','https://images.unsplash.com/photo-1629909613654-28e377c37b09?auto=format&fit=crop&w=1600&q=80'],
                ['dean-progress-review','Dean Progress Review','https://images.unsplash.com/photo-1576678922294-8b40e3331ce7?auto=format&fit=crop&w=1600&q=80'],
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
