@extends('layouts.site')

@section('title', 'Physics illustration gallery')

@section('content')
    <section class="page-hero section-wrap">
        <div class="eyebrow"><span class="eyebrow-line"></span>Physics, made visual</div>
        <h1>See the ideas behind the equations.</h1>
        <p>Use diagrams to picture how light bends, waves combine, charges interact and objects move.</p>
    </section>
    <section class="section-wrap gallery-grid">
        @forelse ($items as $item)
            <figure class="gallery-card">
                @if ($item->image_path)
                    <img class="gallery-image" src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($item->image_path) }}" alt="{{ $item->caption }}" loading="lazy">
                @else
                    <svg class="science-illustration" viewBox="0 0 320 200" role="img" aria-label="{{ $item->caption }}">
                        <path class="diagram-axis" d="M25 100H295M160 20V180"/>
                        @switch($item->illustration_key)
                            @case('prism-dispersion')
                                <path class="diagram-ray" d="M32 92H135M32 108H135"/>
                                <path class="diagram-shape" d="M135 50L200 100L135 150Z"/>
                                <path class="diagram-ray" d="M200 100L286 60M200 100L286 80M200 100L286 100M200 100L286 120M200 100L286 140"/>
                                @break
                            @case('convex-lens')
                                <path class="diagram-shape" d="M150 40Q195 100 150 160M170 40Q125 100 170 160"/>
                                <path class="diagram-object" d="M55 130V72M47 82L55 72L63 82"/>
                                <path class="diagram-ray" d="M55 72H160L272 117M55 72L160 72L272 117"/>
                                <circle class="diagram-point" cx="272" cy="117" r="5"/>
                                @break
                            @case('electric-dipole')
                                <path class="diagram-ray" d="M76 100C80 32 240 32 244 100M76 100C80 168 240 168 244 100M76 100C100 55 220 55 244 100M76 100C100 145 220 145 244 100"/>
                                <circle class="diagram-positive" cx="76" cy="100" r="15"/><circle class="diagram-negative" cx="244" cy="100" r="15"/>
                                <text x="71" y="106" class="diagram-label">+</text><text x="239" y="106" class="diagram-label">−</text>
                                @break
                            @case('wave-interference')
                                <path class="diagram-ray" d="M38 52C64 26 90 78 116 52S168 78 194 52S246 78 282 52"/>
                                <path class="diagram-ray" d="M38 148C64 122 90 174 116 148S168 174 194 148S246 174 282 148"/>
                                <path class="diagram-wave" d="M38 100C64 48 90 152 116 100S168 152 194 100S246 152 282 100"/>
                                <circle class="diagram-point" cx="38" cy="52" r="5"/><circle class="diagram-point" cx="38" cy="148" r="5"/>
                                @break
                            @case('standing-waves')
                                <path class="diagram-ray" d="M42 100H278"/>
                                <path class="diagram-wave" d="M42 100C75 30 110 30 145 100S215 170 250 100S270 30 278 100"/>
                                <circle class="diagram-point" cx="42" cy="100" r="5"/><circle class="diagram-point" cx="145" cy="100" r="5"/><circle class="diagram-point" cx="250" cy="100" r="5"/><circle class="diagram-point" cx="278" cy="100" r="5"/>
                                @break
                            @case('pendulum')
                                <path class="diagram-shape" d="M108 45H212M160 45L220 140"/>
                                <path class="diagram-arc" d="M115 96A72 72 0 0 1 205 96"/>
                                <circle class="diagram-point" cx="160" cy="45" r="7"/><circle class="diagram-positive" cx="220" cy="140" r="13"/>
                                <path class="diagram-axis" d="M220 153V175"/><text x="229" y="167" class="diagram-small">g</text>
                                @break
                            @case('internal-resistance')
                                <path class="diagram-shape" d="M55 65H125M195 65H265V145H55V65M125 54V76M140 47V83M195 54V76"/>
                                <path class="diagram-ray" d="M125 65H145M175 65H195"/>
                                <text x="100" y="48" class="diagram-small">r</text><text x="150" y="112" class="diagram-small">E</text>
                                <circle class="diagram-point" cx="264" cy="105" r="8"/>
                                @break
                            @case('hydrogen-spectrum')
                                <path class="diagram-shape" d="M70 150H250M90 120H230M110 90H210M130 60H190"/>
                                <path class="diagram-ray" d="M155 60V150M155 90L155 150M155 120V150"/>
                                <path class="diagram-object" d="M155 145L149 135H161Z"/>
                                <text x="258" y="154" class="diagram-small">n=1</text><text x="238" y="124" class="diagram-small">n=2</text>
                                @break
                            @case('planetary-orbits')
                                <ellipse class="diagram-ray" cx="160" cy="100" rx="112" ry="48"/>
                                <ellipse class="diagram-arc" cx="160" cy="100" rx="75" ry="80" transform="rotate(42 160 100)"/>
                                <circle class="diagram-positive" cx="160" cy="100" r="13"/>
                                <circle class="diagram-point" cx="253" cy="78" r="7"/>
                                <circle class="diagram-point" cx="104" cy="29" r="6"/>
                                @break
                            @default
                                <circle class="diagram-positive" cx="160" cy="100" r="22"/>
                        @endswitch
                    </svg>
                @endif
                <figcaption><span class="feature-number">PHYSICS DIAGRAM {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span><strong>{{ $item->caption }}</strong></figcaption>
            </figure>
        @empty
            <div class="empty-state"><h2>New illustrations are on the way.</h2><p>Please check back soon for diagrams that bring physics concepts to life.</p></div>
        @endforelse
    </section>
@endsection
