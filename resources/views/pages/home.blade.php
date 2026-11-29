@extends('layouts.app')

@section('title', 'Windrail Ranch Escapes')
@section('meta_description', 'Cody ranch vacations with pasture boards, cabin windows, and corral holds on one chart - not a brochure that loses the next morning ride.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Windrail<br>Ranch Escapes</h1>
        <p>Cody ranch vacations with pasture boards, cabin windows, and corral holds on one chart - not a brochure that loses the next morning ride.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Plan a ranch stay</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse ranch services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Windrail provides ranch briefs, cabin-match desks, pasture stacks, kit routing, meal logistics, and stay-week support across Cody ranch vacation corridors.</p>
        <div class="grid-3">
            @foreach([
                ['ranch-brief','Ranch Brief','Dates and cabins captured first.','https://images.unsplash.com/photo-1506905925346-21bda4d32df4?auto=format&fit=crop&w=1600&q=80'],
                ['cabin-match-desk','Cabin Match Desk','Cabin notes before tickets.','https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?auto=format&fit=crop&w=1600&q=80'],
                ['pasture-stack','Pasture Stack','Rides through last corral morning.','https://images.unsplash.com/photo-1441974231531-c6227db76b6e?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Cody guests choose Windrail</h2>
        <p class="lede">A ranch vacation operator that treats stay briefs, cabin desks, and pasture logistics as one continuum guests can actually follow.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Pasture boards that stick</h3>
                <p>Cabins and ride notes live with the stay.</p>
            </div>
            <div class="panel">
                <h3>Cabin windows that do not drift</h3>
                <p>Corral holds sit beside meal maps.</p>
            </div>
            <div class="panel">
                <h3>ERP-run ranch ops</h3>
                <p>Stays, kit packs, invoices, and support stay synchronized.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Windrail ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>36</strong> Ranch stays in pipeline</div>
                    <div class="metric"><strong>$510k</strong> Booking pipeline</div>
                    <div class="metric"><strong>12</strong> Open brief slots</div>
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
