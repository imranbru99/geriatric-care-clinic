@extends('layouts.app')

@section('title', 'Oakspan Geriatric Care')
@section('meta_description', 'Scottsdale geriatric care with medication boards, fall-risk plans, and caregiver check-ins — so every senior plan stays visible between visits.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Oakspan<br>Geriatric Care</h1>
        <p>Scottsdale geriatric care with medication boards, fall-risk plans, and caregiver check-ins — so every senior plan stays visible between visits.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Schedule a senior visit</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse geriatric services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Oakspan provides comprehensive geriatric assessments, medication reconciliation, cognitive screening, fall-risk programs, chronic care management, and caregiver coaching across the Phoenix East Valley.</p>
        <div class="grid-3">
            @foreach([
                ['comprehensive-geriatric-assessment','Comprehensive Geriatric Assessment','Full functional and medical review.','https://images.unsplash.com/photo-1576765608535-5f04d1e3f289?auto=format&fit=crop&w=1600&q=80'],
                ['medication-reconciliation','Medication Reconciliation','Bottle-by-bottle review with pharmacy flags.','https://images.unsplash.com/photo-1559839734-2b71ea197ec2?auto=format&fit=crop&w=1600&q=80'],
                ['fall-risk-program','Fall-Risk Program','Home hazards plus PT referral.','https://images.unsplash.com/photo-1582750433449-648ed127bb54?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$blurb,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad">
                        <h3>{{ $title }}</h3>
                        <p>{{ $blurb }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Why East Valley families choose Oakspan</h2>
        <p class="lede">A geriatric clinic that treats med lists, fall risks, and caregiver notes as one board — not three binders on a kitchen counter.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Medication boards that stick</h3>
                <p>Reconciliations live on the care plan job.</p>
            </div>
            <div class="panel">
                <h3>Fall-risk plans tracked</h3>
                <p>Home hazards and PT referrals share one file.</p>
            </div>
            <div class="panel">
                <h3>ERP-run senior ops</h3>
                <p>Visits, kits, invoices, and caregiver clinics stay synchronized.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Oakspan ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>54</strong> Visits this week</div>
                    <div class="metric"><strong>$128k</strong> Pipeline</div>
                    <div class="metric"><strong>31</strong> Open care plans</div>
                </div>
                <div class="bars">
                    <span style="height:45%"></span><span style="height:70%"></span><span style="height:55%"></span>
                    <span style="height:85%"></span><span style="height:60%"></span><span style="height:92%"></span>
                    <span style="height:68%"></span>
                </div>
            </div>
            <div>
                <h3 style="font-family:var(--font-display);margin-top:0">Live modules</h3>
                <ul style="line-height:1.9;padding-left:1.1rem;color:rgba(255,255,255,.86)">
                    <li>Customers & jobs</li>
                    <li>Inventory / products</li>
                    <li>Invoices & payments</li>
                    <li>Appointments</li>
                    <li>AI Studio & chatbot logs</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>From the journal</h2>
        <p class="lede">Practical notes for customers and crews.</p>
        <div class="grid-3">
            @foreach($posts as $post)
                <a class="panel" href="{{ route('blog.show', $post->slug) }}">
                    <h3>{{ $post->title }}</h3>
                    <p>{{ $post->excerpt }}</p>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
