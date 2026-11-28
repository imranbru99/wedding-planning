@extends('layouts.app')

@section('title', 'Vowspan Planning')
@section('meta_description', 'Austin wedding planning with vendor trackers, day-of run sheets, and ERP-managed budgets — so ceremony hour is not improvisation.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Vowspan<br>Planning</h1>
        <p>Austin wedding planning with vendor trackers, day-of run sheets, and ERP-managed budgets — so ceremony hour is not improvisation.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book a planning consult</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">See planning packages</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Vowspan offers full-service planning, month-of coordination, elopement support, vendor sourcing, and day-of timeline management across Central Texas.</p>
        <div class="grid-3">
            @foreach([
                ['full-service-planning','Full-Service Planning','Vendors, budget, and day-of leadership.','https://images.unsplash.com/photo-1519741497674-611481863552?auto=format&fit=crop&w=1600&q=80'],
                ['month-of-coordination','Month-Of Coordination','Final-month run sheets and confirmations.','https://images.unsplash.com/photo-1465495976277-4387d4b0b4c6?auto=format&fit=crop&w=1600&q=80'],
                ['day-of-management','Day-Of Management','On-site cues when it counts.','https://images.unsplash.com/photo-1520854221256-17451cc331bf?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Austin couples hire Vowspan</h2>
        <p class="lede">A planning studio that treats budgets, vendor contacts, and minute-by-minute timelines as one wedding file — not twelve group chats.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Timeline discipline</h3>
                <p>Day-of run sheets name owners for every cue.</p>
            </div>
            <div class="panel">
                <h3>Vendor truth</h3>
                <p>Contracts and deposits live beside the couple\'s budget.</p>
            </div>
            <div class="panel">
                <h3>ERP-run weddings</h3>
                <p>Appointments, invoices, and prop inventory share one project.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Vowspan ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>14</strong> Active weddings</div>
                    <div class="metric"><strong>$128k</strong> Pipeline</div>
                    <div class="metric"><strong>67</strong> Vendor files</div>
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
