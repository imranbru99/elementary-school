@extends('layouts.app')

@section('title', 'Maplewick Elementary')
@section('meta_description', 'Columbus K-5 elementary with STEM rotations, IEP meeting logs, and activity fees on one ERP — so teachers, specialists, and the office stop duplicating pupil data.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Maplewick<br>Elementary</h1>
        <p>Columbus K-5 elementary with STEM rotations, IEP meeting logs, and activity fees on one ERP — so teachers, specialists, and the office stop duplicating pupil data.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Schedule an intake visit</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View elementary pathways</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Maplewick offers K-5 enrollment, STEM lab rotations, IEP coordination, field-trip billing, extracurricular clubs, and family resource nights across Franklin County.</p>
        <div class="grid-3">
            @foreach([
                ['k5-enrollment','K-5 Enrollment','Pathway placement and tuition setup.','https://images.unsplash.com/photo-1503676260728-1c00da094a0b?auto=format&fit=crop&w=1600&q=80'],
                ['stem-lab','STEM Lab Rotation','Grade-band labs with stocked kits.','https://images.unsplash.com/photo-1588072432836-e10032774350?auto=format&fit=crop&w=1600&q=80'],
                ['iep-coordination','IEP Coordination','Documented specialist support.','https://images.unsplash.com/photo-1577896854776-1c14d1b15f0b?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Central Ohio families choose Maplewick</h2>
        <p class="lede">An elementary campus that connects homeroom, specialists, and billing on one learner record — not three different apps.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>STEM rotations that stick</h3>
                <p>Lab blocks rotate by grade with inventory-tracked kits so science days do not stall.</p>
            </div>
            <div class="panel">
                <h3>IEP notes in one place</h3>
                <p>Specialist meetings and accommodations log next to homeroom progress.</p>
            </div>
            <div class="panel">
                <h3>Events without invoice chaos</h3>
                <p>Field trips and clubs bill through the same tuition account parents already use.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Maplewick ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>412</strong> Enrolled pupils</div>
                    <div class="metric"><strong>$521k</strong> Tuition pipeline</div>
                    <div class="metric"><strong>22</strong> Class seats open</div>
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
