@extends('layouts.app')

@section('title', 'Shakerlane Mixology Studio')
@section('meta_description', 'Portland cocktail labs with technique-first coaching — seats, kits, and invoices tracked so your class night actually runs on time.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Shakerlane<br>Mixology Studio</h1>
        <p>Portland cocktail labs with technique-first coaching — seats, kits, and invoices tracked so your class night actually runs on time.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book a class seat</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse class tracks</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Shakerlane runs intro cocktail labs, advanced spirit tracks, private party classes, corporate team builds, bartender skills intensives, and at-home kit workshops across Portland.</p>
        <div class="grid-3">
            @foreach([
                ['intro-cocktail-lab','Intro Cocktail Lab','Foundational shaking and balance for newcomers.','https://images.unsplash.com/photo-1514362545857-3bc16c4c7d1b?auto=format&fit=crop&w=1600&q=80'],
                ['private-party-class','Private Party Class','Hosted mixology for birthdays and celebrations.','https://images.unsplash.com/photo-1551024709-8f23befc0f44?auto=format&fit=crop&w=1600&q=80'],
                ['bartender-skills-intensive','Bartender Skills Intensive','Speed, pacing, and service recovery drills.','https://images.unsplash.com/photo-1470337458703-46ad1756a187?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Portland hosts choose Shakerlane</h2>
        <p class="lede">Mixology education that teaches balance and workflow — not a slideshow of drink photos.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Technique before recipes</h3>
                <p>Stirring, shaking, dilution, and garnish timing are taught before the Instagram pour.</p>
            </div>
            <div class="panel">
                <h3>Kits that match the lesson</h3>
                <p>Spirit allotments and glassware are inventory-tracked per class job.</p>
            </div>
            <div class="panel">
                <h3>ERP-run events</h3>
                <p>Seats, deposits, and instructor slots sync so private parties are not sticky-note chaos.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Shakerlane ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>22</strong> Open classes</div>
                    <div class="metric"><strong>$94k</strong> Pipeline</div>
                    <div class="metric"><strong>48</strong> Bar kits</div>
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
