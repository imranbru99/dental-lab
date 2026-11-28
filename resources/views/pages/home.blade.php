@extends('layouts.app')

@section('title', 'Crownforge Dental Lab')
@section('meta_description', 'Twin Cities dental lab for zirconia crowns, bridges, and implant abutments — case statuses, shade notes, and remake flags live in one ERP.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Crownforge<br>Dental Lab</h1>
        <p>Twin Cities dental lab for zirconia crowns, bridges, and implant abutments — case statuses, shade notes, and remake flags live in one ERP.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Submit a case</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View lab services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Crownforge fabricates zirconia crowns, bridges, implant abutments, night guards, diagnostic wax-ups, and rush remakes for Twin Cities dental practices.</p>
        <div class="grid-3">
            @foreach([
                ['zirconia-crown','Zirconia Crown','Digital crowns with shade notes.','https://images.unsplash.com/photo-1598256989800-fe5f95da9787?auto=format&fit=crop&w=1600&q=80'],
                ['implant-abutment','Implant Abutment','Custom abutments by platform.','https://images.unsplash.com/photo-1629909613654-28e377c37b09?auto=format&fit=crop&w=1600&q=80'],
                ['rush-remake','Rush Remake','Priority remakes with root-cause logs.','https://images.unsplash.com/photo-1609840114035-3c981b782dfe?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Twin Cities dentists choose Crownforge</h2>
        <p class="lede">A lab that treats scan intake, design approvals, and shipping SLAs as one pipeline — not sticky notes on a milling machine.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Digital-first intake</h3>
                <p>IOS scans and classic impressions both enter the same case board.</p>
            </div>
            <div class="panel">
                <h3>Shade & photo notes</h3>
                <p>Designers see shade tabs and chairside photos before milling.</p>
            </div>
            <div class="panel">
                <h3>ERP remake tracking</h3>
                <p>Remakes, rush flags, and invoice holds stay attached to the case.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Crownforge ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>94</strong> Open cases</div>
                    <div class="metric"><strong>$128k</strong> Pipeline</div>
                    <div class="metric"><strong>11</strong> Rush due</div>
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
