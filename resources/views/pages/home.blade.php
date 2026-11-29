@extends('layouts.app')

@section('title', 'Oasisfold Middle East Travel')
@section('meta_description', 'Houston Middle East tours with desert boards, souk windows, and guide holds on one chart - not a spreadsheet that loses the next dune call.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Oasisfold<br>Middle East Travel</h1>
        <p>Houston Middle East tours with desert boards, souk windows, and guide holds on one chart - not a spreadsheet that loses the next dune call.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Plan a Middle East tour</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse desert services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Oasisfold provides Middle East briefs, desert desks, souk stacks, heritage itineraries, kit routing, and tour-week support for Houston and Texas Gulf Coast travelers.</p>
        <div class="grid-3">
            @foreach([
                ['middle-east-brief','Middle East Brief','Regions and season captured first.','https://images.unsplash.com/photo-1512453979798-5ea266f8880c?auto=format&fit=crop&w=1600&q=80'],
                ['desert-desk','Desert Desk','Camp legs before souks.','https://images.unsplash.com/photo-1518684079-3c930d537eca?auto=format&fit=crop&w=1600&q=80'],
                ['souk-stack','Souk Stack','Markets sequenced with guides.','https://images.unsplash.com/photo-1580674684081-7617fbf3d745?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Houston travelers choose Oasisfold</h2>
        <p class="lede">A Middle East tour operator that treats deserts, souks, and heritage windows as one continuum travelers can actually follow.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Desert boards that stick</h3>
                <p>Camp legs and heat notes live with the itinerary.</p>
            </div>
            <div class="panel">
                <h3>Souk holds that do not drift</h3>
                <p>Guide pickup sits beside deposit dates.</p>
            </div>
            <div class="panel">
                <h3>ERP-run Middle East ops</h3>
                <p>Itineraries, kit inventory, invoices, and support stay synchronized.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Oasisfold ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>16</strong> ME trips in pipeline</div>
                    <div class="metric"><strong>$372k</strong> Booking pipeline</div>
                    <div class="metric"><strong>6</strong> Open brief slots</div>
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
