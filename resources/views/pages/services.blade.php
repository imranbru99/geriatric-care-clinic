@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Oakspan provides comprehensive geriatric assessments, medication reconciliation, cognitive screening, fall-risk programs, chronic care management, and caregiver coaching across the Phoenix East Valley.</p>
        <div class="grid-3">
            @foreach([
                ['comprehensive-geriatric-assessment','Comprehensive Geriatric Assessment','https://images.unsplash.com/photo-1576765608535-5f04d1e3f289?auto=format&fit=crop&w=1600&q=80'],
                ['medication-reconciliation','Medication Reconciliation','https://images.unsplash.com/photo-1559839734-2b71ea197ec2?auto=format&fit=crop&w=1600&q=80'],
                ['cognitive-screening','Cognitive Screening','https://images.unsplash.com/photo-1582750433449-648ed127bb54?auto=format&fit=crop&w=1600&q=80'],
                ['fall-risk-program','Fall-Risk Program','https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=1600&q=80'],
                ['chronic-care-management','Chronic Care Management','https://images.unsplash.com/photo-1516574187841-cb9cc2ca948b?auto=format&fit=crop&w=1600&q=80'],
                ['caregiver-coaching-visit','Caregiver Coaching Visit','https://images.unsplash.com/photo-1526256262350-7b537303c061?auto=format&fit=crop&w=1600&q=80'],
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
