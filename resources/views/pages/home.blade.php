@extends('layouts.app')

@section('title', 'Batchlane Meals')
@section('meta_description', 'Macro-labeled weekly boxes, corporate lunch drops, and athlete packs for Nashville — cook days and delivery windows tracked like production, not hope.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Batchlane<br>Meals</h1>
        <p>Macro-labeled weekly boxes, corporate lunch drops, and athlete packs for Nashville — cook days and delivery windows tracked like production, not hope.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Start a meal plan</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View meal prep plans</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Batchlane offers weekly personal meal plans, athlete high-protein packs, corporate lunch programs, family bulk trays, custom macro builds, and trial starter boxes across Nashville.</p>
        <div class="grid-3">
            @foreach([
                ['weekly-personal-plan','Weekly Personal Plan','Macro-labeled boxes on a cook calendar.','https://images.unsplash.com/photo-1546069901-ba9599a7e63c?auto=format&fit=crop&w=1600&q=80'],
                ['corporate-lunch','Corporate Lunch','Desk drops with recurring invoices.','https://images.unsplash.com/photo-1512621776951-a57141f2eefd?auto=format&fit=crop&w=1600&q=80'],
                ['athlete-pack','Athlete Pack','Higher-protein packs for training blocks.','https://images.unsplash.com/photo-1490645935967-10de6ba17061?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Nashville batches with Batchlane</h2>
        <p class="lede">A prep kitchen that publishes cook calendars and macro labels — so desks and gyms know what arrives and when.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Macro-labeled boxes</h3>
                <p>Every container lists protein, carbs, and allergens before it leaves the line.</p>
            </div>
            <div class="panel">
                <h3>Honest delivery windows</h3>
                <p>Routes and door codes live on the order — not a last-minute text.</p>
            </div>
            <div class="panel">
                <h3>ERP-run prep</h3>
                <p>Protein, containers, and weekly slots stay visible for cook-day planning.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Batchlane ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>210</strong> Boxes/week</div>
                    <div class="metric"><strong>$91k</strong> Pipeline</div>
                    <div class="metric"><strong>48</strong> Corporate seats</div>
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
