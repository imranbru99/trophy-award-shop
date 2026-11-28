@extends('layouts.app')

@section('title', 'Laurelcrown Awards')
@section('meta_description', 'Columbus trophies and awards with engraving proofs, column kits, and ERP-tracked medal stock — so ceremonies get name-true pieces, not rushed shelf grabs.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Laurelcrown<br>Awards</h1>
        <p>Columbus trophies and awards with engraving proofs, column kits, and ERP-tracked medal stock — so ceremonies get name-true pieces, not rushed shelf grabs.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Request an award quote</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse award services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Laurelcrown offers custom trophies, plaques, medals, acrylic awards, nameplate engraving, and banquet kits across Central Ohio.</p>
        <div class="grid-3">
            @foreach([
                ['custom-trophy','Custom Trophy','Kits with engraving proofs.','https://images.unsplash.com/photo-1567427017947-545c5f8d16ad?auto=format&fit=crop&w=1600&q=80'],
                ['plaque-award','Plaque Award','Name lists on the ticket.','https://images.unsplash.com/photo-1589939705384-5185137a7f0f?auto=format&fit=crop&w=1600&q=80'],
                ['banquet-kit','Banquet Kit','Ceremony dates in ERP.','https://images.unsplash.com/photo-1519682337058-a94d519337bc?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Central Ohio chooses Laurelcrown</h2>
        <p class="lede">An award shop that treats name lists, engraving proofs, and kit inventory as one order — not sticky notes on a laser.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Proofed engraving</h3>
                <p>Name lists close before laser runs.</p>
            </div>
            <div class="panel">
                <h3>Kit inventory truth</h3>
                <p>Columns, lids, and medals stay stocked-visible.</p>
            </div>
            <div class="panel">
                <h3>ERP-run ceremonies</h3>
                <p>Estimates, engraving slots, and invoices share one record.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Laurelcrown ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>26</strong> Open jobs</div>
                    <div class="metric"><strong>$29k</strong> Pipeline</div>
                    <div class="metric"><strong>310</strong> Medal packs</div>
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
