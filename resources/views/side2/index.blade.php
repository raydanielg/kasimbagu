@extends('side2.layout')

@section('content')

{{-- ══════════════════════════════════════════
     HERO SLIDER
══════════════════════════════════════════ --}}
<style>
    .k2-hero { height: 650px; }
    .k2-hero .swiper-slide { background-size: cover; background-position: center; display: flex; align-items: center; position: relative; }
    .k2-hero .swiper-slide::before { content:''; position:absolute; inset:0; background:linear-gradient(120deg,rgba(1,12,28,0.78) 40%,rgba(1,12,28,0.3)); z-index:1; }
    .k2-hero-content { position:relative; z-index:2; }
    .k2-hero-badge { background:rgba(56,189,248,0.18); border:1px solid rgba(56,189,248,0.4); color:#7dd3fc; padding:6px 18px; border-radius:50px; display:inline-block; font-size:0.78rem; font-weight:700; letter-spacing:1px; text-transform:uppercase; margin-bottom:20px; }
    .k2-hero .swiper-pagination-bullet { width:12px; height:12px; background:#fff; opacity:0.4; }
    .k2-hero .swiper-pagination-bullet-active { width:32px; border-radius:20px; background:#38bdf8; opacity:1; }
    .k2-hero-arrow { position:absolute; top:50%; transform:translateY(-50%); z-index:10; width:46px; height:46px; background:rgba(255,255,255,0.1); border:1px solid rgba(255,255,255,0.2); color:white; border-radius:50%; display:flex; align-items:center; justify-content:center; cursor:pointer; backdrop-filter:blur(4px); transition:all 0.3s; }
    .k2-hero-arrow:hover { background:rgba(56,189,248,0.5); }
    .k2-hero-prev { left:20px; } .k2-hero-next { right:20px; }
    @media(max-width:768px){ .k2-hero { height:500px; } }
</style>
<div class="swiper k2-hero position-relative">
    <div class="swiper-wrapper">
        <div class="swiper-slide" style="background-image:url('https://images.unsplash.com/photo-1436491865332-7a61a109cc05?w=1600&q=80');">
            <div class="container k2-hero-content">
                <div class="col-lg-7">
                    <span class="k2-hero-badge"><i class="bi bi-airplane-fill me-2"></i>Flight Ticketing</span>
                    <h1 class="display-2 fw-bold text-white mb-4 animate__animated animate__fadeInUp" style="line-height:1.1;">Your Journey <span style="background:linear-gradient(90deg,#38bdf8,#22c55e);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;">Starts Here</span></h1>
                    <p class="lead text-white mb-5" style="opacity:0.88;">Same-day flight tickets, competitive fares, and full booking support for 50+ global destinations.</p>
                    <div class="d-flex gap-3 flex-wrap">
                        <a href="javascript:void(0)" onclick="openBookingModal('', 'flight')" class="btn btn-lg px-5 rounded-0 fw-bold shadow text-dark" style="background:#38bdf8;">Book a Flight</a>
                        <a href="#destinations" class="btn btn-outline-light btn-lg px-5 rounded-0">View Destinations</a>
                    </div>
                </div>
            </div>
        </div>
        <div class="swiper-slide" style="background-image:url('https://images.unsplash.com/photo-1512453979798-5ea266f8880c?w=1600&q=80');">
            <div class="container k2-hero-content text-center">
                <div class="col-lg-8 mx-auto">
                    <span class="k2-hero-badge"><i class="bi bi-globe2 me-2"></i>Visa Assistance</span>
                    <h1 class="display-2 fw-bold text-white mb-4" style="line-height:1.1;">Visa Approved. <span style="color:#38bdf8;">Stress-Free.</span></h1>
                    <p class="lead text-white mb-5" style="opacity:0.88;">Expert visa processing for UAE, UK, USA, Schengen, China, India, Turkey and more — fast, accurate, and hassle-free.</p>
                    <a href="javascript:void(0)" onclick="openBookingModal('', 'visa')" class="btn btn-lg px-5 rounded-0 fw-bold shadow text-dark" style="background:#38bdf8;">Apply for Visa</a>
                </div>
            </div>
        </div>
        <div class="swiper-slide" style="background-image:url('https://images.unsplash.com/photo-1513635269975-59663e0ac1ad?w=1600&q=80');">
            <div class="container k2-hero-content">
                <div class="col-lg-7 ms-auto text-end">
                    <span class="k2-hero-badge"><i class="bi bi-map-fill me-2"></i>Tour Packages</span>
                    <h1 class="display-2 fw-bold text-white mb-4" style="line-height:1.1;">Explore the <span style="color:#38bdf8;">World</span> With Us</h1>
                    <p class="lead text-white mb-5" style="opacity:0.88;">Curated international tour packages with hotel, transport, and guide — tailored to your budget and interests.</p>
                    <a href="javascript:void(0)" onclick="openBookingModal('', 'tour')" class="btn btn-lg px-5 rounded-0 fw-bold shadow text-dark" style="background:#38bdf8;">Get a Package Quote</a>
                </div>
            </div>
        </div>
    </div>
    <div class="swiper-pagination" style="bottom:28px;"></div>
    <div class="k2-hero-prev k2-hero-arrow"><i class="bi bi-chevron-left"></i></div>
    <div class="k2-hero-next k2-hero-arrow"><i class="bi bi-chevron-right"></i></div>
</div>

{{-- ══════════════════════════════════════════
     STATS BAR
══════════════════════════════════════════ --}}
<div style="background:#020c1d;border-bottom:1px solid rgba(255,255,255,0.06);">
    <div class="container py-4">
        <div class="row g-3 text-center">
            @foreach([['50+','Destinations'],['500+','Safaris and Tour Guests'],['100%','Visa Success Rate'],['24/7','Support']] as $s)
            <div class="col-6 col-md-3">
                <div class="py-2">
                    <div class="fw-bold" style="font-size:2rem;color:#38bdf8;line-height:1;">{{ $s[0] }}</div>
                    <div style="color:#64748b;font-size:0.82rem;margin-top:4px;">{{ $s[1] }}</div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>

{{-- ══════════════════════════════════════════
     INTERNATIONAL DESTINATIONS
══════════════════════════════════════════ --}}
<section class="py-5 overflow-hidden" id="destinations" style="background:#f0f9ff;">
    <div class="container py-4">
        <div class="row align-items-end mb-5">
            <div class="col-lg-6">
                <span class="badge rounded-0 px-3 py-2 mb-3" style="background:rgba(2,132,199,0.1);color:#0284c7;font-size:0.73rem;letter-spacing:1px;font-weight:700;">INTERNATIONAL DESTINATIONS</span>
                <h2 class="display-5 fw-bold mb-3">Explore the <br><span style="color:#0284c7;">World</span></h2>
                <p class="text-secondary lead">International destinations with visa assistance — all bookings handled from Dar es Salaam.</p>
            </div>
            <div class="col-lg-6 text-lg-end">
                <a href="#contact" class="btn btn-lg rounded-0 px-5 fw-bold text-white" style="background:#0284c7;">Get Visa Quote <i class="bi bi-arrow-right ms-2"></i></a>
            </div>
        </div>
        <div class="row g-4">
            @if(isset($destinations) && $destinations->count() > 0)
                @foreach($destinations->where('visa_required', true) as $d)
                <div class="col-lg-4 col-md-6" onclick="openBookingModal('{{ $d->name }}', 'visa')">
                    <div class="k2-dest-card rounded-4 overflow-hidden position-relative shadow-sm" style="height:260px;">
                        @if($d->image_url)
                            <img src="{{ $d->image_url }}" alt="{{ $d->name }}" class="w-100 h-100 k2-dest-img" style="object-fit:cover;transition:transform 0.5s ease;">
                        @else
                            <div class="w-100 h-100 d-flex align-items-center justify-content-center bg-dark text-white"><i class="bi bi-image" style="font-size: 2rem;"></i></div>
                        @endif
                        <div class="position-absolute inset-0 top-0 start-0 w-100 h-100" style="background:linear-gradient(to top,rgba(1,12,28,0.85) 0%,rgba(1,12,28,0.1) 60%);"></div>
                        <div class="position-absolute bottom-0 start-0 p-4 w-100">
                            <div class="d-flex align-items-end justify-content-between">
                                <div>
                                    <div style="margin-bottom:8px;"><i class="bi bi-geo-alt-fill text-info" style="font-size:1.4rem;"></i></div>
                                    <h5 class="text-white fw-bold mb-0">{{ $d->name }}</h5>
                                    <div style="color:rgba(255,255,255,0.65);font-size:0.8rem;">{{ $d->country }}</div>
                                </div>
                                <span class="badge rounded-0 px-3 py-2" style="background:rgba(56,189,248,0.25);border:1px solid rgba(56,189,248,0.4);color:#7dd3fc;font-size:0.7rem;">
                                    {{ $d->visa_type ?? 'Visa Required' }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            @else
                <div class="col-12 text-center py-5">
                    <p class="text-secondary">No international destinations available yet.</p>
                </div>
            @endif
        </div>
    </div>
</section>
<style>
    .k2-dest-card:hover .k2-dest-img { transform: scale(1.07); }
    .k2-dest-card { cursor: pointer; transition: box-shadow 0.3s; }
    .k2-dest-card:hover { box-shadow: 0 20px 50px rgba(0,0,0,0.18) !important; }
</style>

{{-- ══════════════════════════════════════════
     TRAVEL SERVICES
══════════════════════════════════════════ --}}
<section id="travel-services" class="py-5 position-relative overflow-hidden" style="background:linear-gradient(155deg,#0a1c38 0%,#162c56 100%);">
    <div style="position:absolute;top:-50px;right:-50px;width:400px;height:400px;background:radial-gradient(circle,rgba(56,189,248,0.14),transparent);border-radius:50%;filter:blur(60px);pointer-events:none;"></div>
    <div class="container py-4 position-relative" style="z-index:1;">
        <div class="text-center mb-5">
            <span class="badge rounded-0 px-3 py-2 mb-3" style="background:rgba(56,189,248,0.12);border:1px solid rgba(56,189,248,0.3);color:#7dd3fc;font-size:0.73rem;letter-spacing:1px;font-weight:700;"><i class="bi bi-airplane-engined me-2"></i>TRAVEL SERVICES</span>
            <h2 class="display-5 fw-bold text-white mt-2">We Love Helping Our <span style="color:#38bdf8;">Customers</span></h2>
            <p class="text-white mt-3 mx-auto" style="opacity:0.8;font-size:1.05rem;line-height:1.7;max-width:560px;">The services we provide for your travel needs</p>
        </div>
        <div class="row g-4">
            @php
            $travelServices = [
                ['icon' => 'bi-airplane', 'title' => 'Airline Ticketing', 'description' => 'Fortune Travel is a registered IATA member since 1997. We offer air tickets for all major airlines around the world, both international and domestic.', 'link' => 'Contact Us'],
                ['icon' => 'bi-suitcase', 'title' => 'Tour Packages', 'description' => 'From safaris in Tanzania and relaxing Zanzibar beaches to international locations, we perfectly plan everything for you.', 'link' => 'Write to us'],
                ['icon' => 'bi-stars', 'title' => 'Pilgrimage Packages', 'description' => 'Give us the opportunity to facilitate your spiritual journeys to holy places around the world.', 'link' => 'Learn More'],
                ['icon' => 'bi-passport', 'title' => 'Visa Services', 'description' => 'We assist and facilitate the process of obtaining visas for Dubai, Tanzania, Thailand, Turkey, India, Egypt and many more.', 'link' => 'Contact Us'],
            ];
            @endphp
            @foreach($travelServices as $service)
            <div class="col-lg-3 col-md-6">
                <div class="p-4 rounded-4 h-100" style="background:rgba(255,255,255,0.05);border:1px solid rgba(56,189,248,0.2);transition:all 0.3s ease;">
                    <div style="width:56px;height:56px;background:rgba(56,189,248,0.12);border:1px solid rgba(56,189,248,0.35);border-radius:14px;display:flex;align-items:center;justify-content:center;margin-bottom:20px;">
                        <i class="bi {{ $service['icon'] }}" style="font-size:1.5rem;color:#38bdf8;"></i>
                    </div>
                    <h3 class="h5 fw-bold text-white mb-3">{{ $service['title'] }}</h3>
                    <p class="text-white mb-4" style="opacity:0.75;font-size:0.9rem;line-height:1.7;">{{ $service['description'] }}</p>
                    <a href="#contact" class="fw-bold text-decoration-none small" style="color:#38bdf8;">{{ $service['link'] }} <i class="bi bi-arrow-right ms-1"></i></a>
                </div>
            </div>
            @endforeach
        </div>
        <div class="text-center mt-5">
            <div class="d-inline-flex flex-wrap align-items-center justify-content-center gap-3 p-4 rounded-4" style="background:rgba(56,189,248,0.08);border:1px solid rgba(56,189,248,0.25);">
                <div class="text-start">
                    <div class="fw-bold text-white" style="font-size:1.1rem;">Kasimbagu Travel Services</div>
                    <div class="text-white" style="opacity:0.7;font-size:0.9rem;">Your trusted travel partner</div>
                </div>
                <div class="d-flex flex-column gap-2 ms-md-3 text-start" style="font-size:0.88rem;">
                    <a href="tel:+255690075672" class="text-decoration-none text-white d-flex gap-2"><i class="bi bi-telephone-fill" style="color:#38bdf8;"></i>+255 690 075 672</a>
                    <a href="mailto:info@kasimbagu.com" class="text-decoration-none text-white d-flex gap-2"><i class="bi bi-envelope-fill" style="color:#38bdf8;"></i>info@kasimbagu.com</a>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ══════════════════════════════════════════
     TANZANIA DESTINATIONS
══════════════════════════════════════════ --}}
<section class="py-5 overflow-hidden" id="tanzania-destinations" style="background:#020c1d;">
    <div class="container py-4">
        <div class="row align-items-end mb-5">
            <div class="col-lg-6">
                <span class="badge rounded-0 px-3 py-2 mb-3" style="background:rgba(34,197,94,0.15);border-color:rgba(34,197,94,0.3);color:#22c55e;font-size:0.73rem;letter-spacing:1px;font-weight:700;">TANZANIA DESTINATIONS</span>
                <h2 class="display-5 fw-bold mb-3 text-white">Discover <span style="color:#22c55e;">Tanzania</span></h2>
                <p class="text-secondary lead">Explore Tanzania's national parks, beaches, and natural wonders — no visa required for citizens.</p>
            </div>
            <div class="col-lg-6 text-lg-end">
                <a href="#contact" class="btn btn-lg rounded-0 px-5 fw-bold text-white" style="background:#22c55e;">Book Safari <i class="bi bi-arrow-right ms-2"></i></a>
            </div>
        </div>
        <div class="row g-4">
            @if(isset($destinations) && $destinations->count() > 0)
                @foreach($destinations->where('visa_required', false) as $d)
                <div class="col-lg-4 col-md-6" onclick="openBookingModal('{{ $d->name }}', 'safari')">
                    <div class="k2-dest-card rounded-4 overflow-hidden position-relative shadow-sm" style="height:260px;">
                        @if($d->image_url)
                            <img src="{{ $d->image_url }}" alt="{{ $d->name }}" class="w-100 h-100 k2-dest-img" style="object-fit:cover;transition:transform 0.5s ease;">
                        @else
                            <div class="w-100 h-100 d-flex align-items-center justify-content-center bg-dark text-white"><i class="bi bi-image" style="font-size: 2rem;"></i></div>
                        @endif
                        <div class="position-absolute inset-0 top-0 start-0 w-100 h-100" style="background:linear-gradient(to top,rgba(2,12,28,0.9) 0%,rgba(2,12,28,0.2) 60%);"></div>
                        <div class="position-absolute bottom-0 start-0 p-4 w-100">
                            <div class="d-flex align-items-end justify-content-between">
                                <div>
                                    <div style="margin-bottom:8px;"><i class="bi bi-geo-alt-fill" style="color:#22c55e;font-size:1.4rem;"></i></div>
                                    <h5 class="text-white fw-bold mb-0">{{ $d->name }}</h5>
                                    <div style="color:rgba(255,255,255,0.65);font-size:0.8rem;">{{ $d->country }}</div>
                                </div>
                                <span class="badge rounded-0 px-3 py-2" style="background:rgba(34,197,94,0.25);border:1px solid rgba(34,197,94,0.4);color:#22c55e;font-size:0.7rem;">
                                    No Visa Required
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            @else
                <div class="col-12 text-center py-5">
                    <p class="text-secondary">No Tanzania destinations available yet.</p>
                </div>
            @endif
        </div>
    </div>
</section>

{{-- ══════════════════════════════════════════
     SPECIALIZED TRAVEL SERVICES
══════════════════════════════════════════ --}}
<section class="py-5 bg-white" id="specialized-services">
    <div class="container py-4">
        <div class="text-center mb-5">
            <span class="badge rounded-0 px-3 py-2 mb-3" style="background:rgba(2,132,199,0.1);color:#0284c7;font-size:0.73rem;letter-spacing:1px;font-weight:700;">SPECIALIZED SERVICES</span>
            <h2 class="display-5 fw-bold mb-3">Beyond <span style="color:#0284c7;">Ordinary Travel</span></h2>
            <p class="text-secondary mx-auto" style="max-width:560px;">Specialized travel services for students, medical patients, businesses, and trade professionals.</p>
        </div>
        <div class="row g-4">
            @php
            $specialServices = [
                [
                    'icon'=>'bi-mortarboard-fill',
                    'color'=>'#7c3aed',
                    'bg'=>'rgba(124,58,237,0.08)',
                    'title'=>'Study Abroad',
                    'desc'=>'Complete support for students studying abroad — university applications, student visas, accommodation, and travel arrangements.',
                    'highlights'=>['University Admission','Student Visa Processing','Accommodation Booking','Flight Tickets']
                ],
                [
                    'icon'=>'bi-heart-pulse-fill',
                    'color'=>'#dc2626',
                    'bg'=>'rgba(220,38,38,0.08)',
                    'title'=>'Medical Tourism',
                    'desc'=>'Access world-class medical treatment abroad. We handle hospital bookings, medical visas, travel, and accommodation for patients and families.',
                    'highlights'=>['Hospital Booking','Medical Visa','Travel Arrangements','Family Accommodation']
                ],
                [
                    'icon'=>'bi-briefcase-fill',
                    'color'=>'#0284c7',
                    'bg'=>'rgba(2,132,199,0.08)',
                    'title'=>'Business Travel',
                    'desc'=>'Corporate travel solutions for business meetings, conferences, and trade shows. Streamlined booking, visa support, and expense management.',
                    'highlights'=>['Corporate Booking','Business Visa','Conference Registration','Expense Management']
                ],
                [
                    'icon'=>'bi-people-fill',
                    'color'=>'#059669',
                    'bg'=>'rgba(5,150,105,0.08)',
                    'title'=>'Meetings & Conferences',
                    'desc'=>'Complete event management for international meetings, conferences, and seminars. Venue booking, delegate travel, accommodation, and logistics.',
                    'highlights'=>['Venue Booking','Delegate Travel','Accommodation','Event Logistics']
                ],
                [
                    'icon'=>'bi-cart-fill',
                    'color'=>'#d97706',
                    'bg'=>'rgba(217,119,6,0.08)',
                    'title'=>'Trade Services',
                    'desc'=>'International trade facilitation including trade fair participation, business matching, import/export documentation, and market research.',
                    'highlights'=>['Trade Fair Booking','Business Matching','Import/Export Docs','Market Research']
                ],
            ];
            @endphp
            @foreach($specialServices as $i => $s)
            <div class="col-lg-3 col-md-6">
                <div class="p-4 rounded-4 h-100" style="background:{{ $s['bg'] }};border:1px solid transparent;transition:all 0.3s;">
                    <div style="width:52px;height:52px;background:{{ $s['color'] }};border-radius:14px;display:flex;align-items:center;justify-content:center;margin-bottom:18px;box-shadow:0 4px 15px rgba(0,0,0,0.15);">
                        <i class="bi {{ $s['icon'] }} text-white" style="font-size:1.25rem;"></i>
                    </div>
                    <h5 class="fw-bold mb-2" style="color:#1a202c;">{{ $s['title'] }}</h5>
                    <p class="text-secondary mb-3" style="font-size:0.88rem;line-height:1.6;">{{ $s['desc'] }}</p>
                    <ul class="list-unstyled mb-3">
                        @foreach($s['highlights'] as $h)
                        <li class="small text-secondary mb-1" style="font-size:0.8rem;"><i class="bi bi-check-circle-fill me-2" style="color:{{ $s['color'] }};"></i>{{ $h }}</li>
                        @endforeach
                    </ul>
                    <a href="#contact" class="fw-bold text-decoration-none small" style="color:{{ $s['color'] }};">Learn More <i class="bi bi-arrow-right ms-1"></i></a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
<style>
    #specialized-services .rounded-4:hover { transform: translateY(-7px); border-color: rgba(2,132,199,0.25) !important; box-shadow: 0 20px 50px rgba(0,0,0,0.08); }
</style>

{{-- ══════════════════════════════════════════
     KASIMBAGU
══════════════════════════════════════════ --}}
<section class="py-5" style="background:#f0f9ff;" id="kasimbagu">
    <div class="container py-4">
        <div class="text-center mb-5">
            <span class="badge rounded-0 px-3 py-2 mb-3" style="background:rgba(2,132,199,0.1);color:#0284c7;font-size:0.73rem;letter-spacing:1px;font-weight:700;">KASIMBAGU</span>
            <h2 class="display-5 fw-bold mb-3">Serving <span style="color:#0284c7;">Diverse Clients</span></h2>
            <p class="text-secondary mx-auto" style="max-width:560px;">Kasimbagu serves a wide range of clients with tailored travel and visa solutions.</p>
        </div>
        <div class="row g-4">
            @php
            $clients = [
                [
                    'icon'=>'bi-building-fill',
                    'color'=>'#0284c7',
                    'title'=>'Private Companies',
                    'desc'=>'Corporate travel management, employee visa processing, and business trip coordination for private sector organizations.'
                ],
                [
                    'icon'=>'bi-bank-fill',
                    'color'=>'#7c3aed',
                    'title'=>'Government Sectors',
                    'desc'=>'Official travel arrangements, diplomatic visa processing, and government delegation management.'
                ],
                [
                    'icon'=>'bi-graph-up-arrow',
                    'color'=>'#059669',
                    'title'=>'Business & Investors',
                    'desc'=>'Trade missions, investment travel, business visa facilitation, and market exploration trips.'
                ],
                [
                    'icon'=>'bi-mortarboard-fill',
                    'color'=>'#d97706',
                    'title'=>'Students',
                    'desc'=>'Study abroad programs, university admissions, student visas, and accommodation for international education.'
                ],
                [
                    'icon'=>'bi-globe2',
                    'color'=>'#dc2626',
                    'title'=>'Global Travellers',
                    'desc'=>'Leisure travel, tourism packages, adventure trips, and personalized vacation planning for worldwide destinations.'
                ],
            ];
            @endphp
            @foreach($clients as $c)
            <div class="col-lg-4 col-md-6">
                <div class="p-4 rounded-4 h-100 text-center" style="background:white;border:1px solid #e0f2fe;transition:all 0.3s;">
                    <div style="width:64px;height:64px;background:{{ $c['color'] }};border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 18px;box-shadow:0 4px 15px rgba(0,0,0,0.1);">
                        <i class="bi {{ $c['icon'] }} text-white" style="font-size:1.5rem;"></i>
                    </div>
                    <h5 class="fw-bold mb-2" style="color:#1a202c;">{{ $c['title'] }}</h5>
                    <p class="text-secondary mb-0" style="font-size:0.88rem;line-height:1.6;">{{ $c['desc'] }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
<style>
    #kasimbagu .rounded-4:hover { transform: translateY(-5px); border-color: rgba(2,132,199,0.3) !important; box-shadow: 0 15px 40px rgba(0,0,0,0.08); }
</style>

{{-- ══════════════════════════════════════════
     SERVICES
══════════════════════════════════════════ --}}
<section class="py-5 bg-white" id="services">
    <div class="container py-4">
        <div class="text-center mb-5">
            <span class="badge rounded-0 px-3 py-2 mb-3" style="background:rgba(2,132,199,0.1);color:#0284c7;font-size:0.73rem;letter-spacing:1px;font-weight:700;">WHAT WE OFFER</span>
            <h2 class="display-5 fw-bold mb-3">Complete Safaris and Tour Services</h2>
            <p class="text-secondary mx-auto" style="max-width:560px;">Everything you need for a perfect trip — from booking to landing.</p>
        </div>
        <div class="row g-4 justify-content-center">
            @php
            $svcs = [
                ['icon'=>'bi-airplane-fill','color'=>'#0284c7','bg'=>'rgba(2,132,199,0.08)','title'=>'Flight Tickets','desc'=>'Domestic and international flight bookings across all major airlines. Best rates, same-day issuance, flexible options.'],
                ['icon'=>'bi-passport-fill','color'=>'#7c3aed','bg'=>'rgba(124,58,237,0.08)','title'=>'Visa Assistance','desc'=>'Expert documentation guidance and processing for UAE, UK, USA, Schengen, China, India, Turkey and 40+ countries.'],
                ['icon'=>'bi-building','color'=>'#047857','bg'=>'rgba(4,120,87,0.08)','title'=>'Hotel Booking','desc'=>'Wide selection of hotels, lodges, and resorts at competitive prices — from budget-friendly to luxury stays worldwide.'],
                ['icon'=>'bi-map-fill','color'=>'#d97706','bg'=>'rgba(217,119,6,0.08)','title'=>'Tour Packages','desc'=>'Curated local and international tour packages with accommodation, transport, guided tours, and itinerary planning.'],
                ['icon'=>'bi-car-front-fill','color'=>'#dc2626','bg'=>'rgba(220,38,38,0.08)','title'=>'Airport Pickup','desc'=>'Reliable airport transfers and on-ground support. We ensure a seamless arrival experience at your destination.'],
            ];
            @endphp
            @foreach($svcs as $i => $sv)
            <div class="col-lg-4 col-md-6 {{ $i===4 ? 'col-lg-8' : '' }}">
                <div class="p-4 rounded-4 h-100 k2-svc-card" style="background:{{ $sv['bg'] }};border:1px solid transparent;">
                    <div style="width:52px;height:52px;background:{{ $sv['color'] }};border-radius:14px;display:flex;align-items:center;justify-content:center;margin-bottom:18px;box-shadow:0 4px 15px rgba(0,0,0,0.15);">
                        <i class="bi {{ $sv['icon'] }} text-white" style="font-size:1.25rem;"></i>
                    </div>
                    <h5 class="fw-bold mb-2" style="color:#1a202c;">{{ $sv['title'] }}</h5>
                    <p class="text-secondary mb-3" style="font-size:0.91rem;line-height:1.7;">{{ $sv['desc'] }}</p>
                    <a href="#contact" class="fw-bold text-decoration-none small" style="color:{{ $sv['color'] }};">Book Now <i class="bi bi-arrow-right ms-1"></i></a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
<style>
    .k2-svc-card { transition: all 0.3s ease; }
    .k2-svc-card:hover { transform: translateY(-7px); border-color: rgba(2,132,199,0.25) !important; box-shadow: 0 20px 50px rgba(0,0,0,0.08); }
</style>

{{-- ══════════════════════════════════════════
     WHY CHOOSE US
══════════════════════════════════════════ --}}
<section class="position-relative overflow-hidden py-5" id="why-us" style="background:#020c1d;">
    <div style="position:absolute;top:-80px;left:-120px;width:450px;height:450px;background:radial-gradient(circle,#0284c7,transparent);border-radius:50%;filter:blur(80px);opacity:0.18;pointer-events:none;"></div>
    <div style="position:absolute;bottom:-60px;right:-80px;width:380px;height:380px;background:radial-gradient(circle,#22c55e,transparent);border-radius:50%;filter:blur(80px);opacity:0.15;pointer-events:none;"></div>
    <div class="container py-4 position-relative" style="z-index:1;">
        <div class="row align-items-center g-5">
            <div class="col-lg-5">
                <span class="badge rounded-0 px-3 py-2 mb-3" style="background:rgba(56,189,248,0.12);color:#7dd3fc;border:1px solid rgba(56,189,248,0.25);font-size:0.73rem;letter-spacing:1px;font-weight:700;">WHY SAFARIS AND TOUR WITH US</span>
                <h2 class="display-4 fw-bold text-white mb-4">Your Trip. <span style="background:linear-gradient(90deg,#38bdf8,#22c55e);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;">Our Promise.</span></h2>
                <p style="color:#94a3b8;font-size:1rem;line-height:1.8;margin-bottom:2rem;">We don't just book trips. We craft seamless safaris and tour experiences backed by expertise, speed, and personal service from first inquiry to safe return.</p>
                <a href="#contact" class="btn btn-lg rounded-0 px-5 fw-bold text-dark" style="background:#38bdf8;">Plan My Trip <i class="bi bi-arrow-right ms-2"></i></a>
            </div>
            <div class="col-lg-7">
                <div class="row g-3">
                    @php
                    $whys = [
                        ['icon'=>'bi-lightning-charge-fill','color'=>'#38bdf8','title'=>'Same-Day Ticketing','desc'=>'Flight tickets issued the same day. No delays, no excuses.'],
                        ['icon'=>'bi-shield-fill-check','color'=>'#22c55e','title'=>'100% Visa Success','desc'=>'Our visa applications have a near-perfect approval track record.'],
                        ['icon'=>'bi-headset','color'=>'#a78bfa','title'=>'24/7 Support','desc'=>'We are reachable around the clock via WhatsApp, call and email.'],
                        ['icon'=>'bi-cash-coin','color'=>'#fbbf24','title'=>'Best Price Guarantee','desc'=>'Competitive fares and packages — no hidden fees, ever.'],
                        ['icon'=>'bi-globe2','color'=>'#34d399','title'=>'50+ Destinations','desc'=>'Flights and visas to over 50 countries across all continents.'],
                        ['icon'=>'bi-person-check-fill','color'=>'#f87171','title'=>'Dedicated Agent','desc'=>'One personal agent handles your booking end-to-end.'],
                    ];
                    @endphp
                    @foreach($whys as $w)
                    <div class="col-sm-6">
                        <div class="d-flex gap-3 p-3 rounded-3 k2-why-mini">
                            <div style="width:42px;height:42px;background:rgba(255,255,255,0.06);border-radius:11px;display:flex;align-items:center;justify-content:center;flex-shrink:0;font-size:1.1rem;color:{{ $w['color'] }};">
                                <i class="bi {{ $w['icon'] }}"></i>
                            </div>
                            <div>
                                <div class="fw-bold text-white" style="font-size:0.92rem;margin-bottom:3px;">{{ $w['title'] }}</div>
                                <div style="color:#64748b;font-size:0.8rem;line-height:1.5;">{{ $w['desc'] }}</div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
<style>
    .k2-why-mini { background:rgba(255,255,255,0.03); border:1px solid rgba(255,255,255,0.06); transition:all 0.3s; }
    .k2-why-mini:hover { background:rgba(56,189,248,0.07); border-color:rgba(56,189,248,0.2); transform:translateY(-3px); }
</style>

{{-- ══════════════════════════════════════════
     TESTIMONIALS
══════════════════════════════════════════ --}}
<section class="py-5" style="background:#f0f9ff;" id="testimonials">
    <div class="container py-4">
        <div class="text-center mb-5">
            <span class="badge rounded-0 px-3 py-2 mb-3" style="background:rgba(2,132,199,0.1);color:#0284c7;font-size:0.73rem;letter-spacing:1px;font-weight:700;">TESTIMONIALS</span>
            <h2 class="display-5 fw-bold mb-3">What Our Safaris and Tour Guests Say</h2>
        </div>
        <div class="swiper k2-testi pb-5">
            <div class="swiper-wrapper">
                @php
                $testimonials = [
                    ['quote'=>'Kasimbagu sorted my Dubai visa in 2 days and booked the best hotel deal I could find. Absolutely seamless from start to finish!','name'=>'Amina Juma','role'=>'Business Traveller, Dar es Salaam','init'=>'AJ'],
                    ['quote'=>'I was worried about my UK visa but the team guided me perfectly. Everything was approved without a single problem. Highly recommended!','name'=>'Hassan Mwangi','role'=>'Student, Nairobi','init'=>'HM'],
                    ['quote'=>'We used them for our company retreat to Istanbul. The tour package, hotels and flights were all handled flawlessly. Will use again!','name'=>'Grace Kimani','role'=>'HR Manager, Mombasa','init'=>'GK'],
                    ['quote'=>'Same-day ticket to London when I had an emergency. I didn\'t think it was possible but Kasimbagu made it happen. Lifesavers!','name'=>'Omar Rashid','role'=>'Entrepreneur, Zanzibar','init'=>'OR'],
                ];
                @endphp
                @foreach($testimonials as $t)
                <div class="swiper-slide">
                    <div class="p-4 p-md-5 rounded-4 shadow-sm mx-2" style="background:white;border:1px solid #e0f2fe;">
                        <div class="mb-4" style="color:#38bdf8;font-size:3rem;line-height:1;">&ldquo;</div>
                        <p class="mb-4" style="font-size:1.05rem;line-height:1.8;color:#334155;">{{ $t['quote'] }}</p>
                        <div class="d-flex align-items-center gap-3">
                            <div style="width:48px;height:48px;background:linear-gradient(135deg,#0284c7,#38bdf8);border-radius:50%;display:flex;align-items:center;justify-content:center;color:white;font-weight:700;flex-shrink:0;">{{ $t['init'] }}</div>
                            <div>
                                <div class="fw-bold" style="color:#1a202c;">{{ $t['name'] }}</div>
                                <div class="small text-secondary">{{ $t['role'] }}</div>
                            </div>
                            <div class="ms-auto" style="color:#fbbf24;font-size:0.9rem;">
                                @for($i=0;$i<5;$i++) <i class="bi bi-star-fill"></i> @endfor
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            <div class="swiper-pagination" style="bottom:0;"></div>
        </div>
    </div>
</section>

{{-- ══════════════════════════════════════════
     SAFARIS AND TOUR BLOG / INSIGHTS
═══════════════════════════════════════════ --}}
<section class="py-5 bg-white" id="blog">
    <div class="container py-4">
        <div class="row align-items-end mb-5">
            <div class="col-lg-7">
                <span class="badge rounded-0 px-3 py-2 mb-3" style="background:rgba(2,132,199,0.1);color:#0284c7;font-size:0.73rem;letter-spacing:1px;font-weight:700;">SAFARIS AND TOUR INSIGHTS</span>
                <h2 class="display-5 fw-bold mb-3">Safaris and Tour Tips & <span style="color:#0284c7;">Stories</span></h2>
                <p class="text-secondary lead">Expert safaris and tour advice, destination guides, and visa tips.</p>
            </div>
            <div class="col-lg-5 text-lg-end">
                <a href="{{ route('blog.index') }}" class="btn btn-lg rounded-0 px-5 fw-bold text-white" style="background:#0284c7;">View All Blogs <i class="bi bi-arrow-right ms-2"></i></a>
            </div>
        </div>
        <div class="row g-4">
            @php
            $travelBlogs = \App\Models\Blog::where('is_published', true)
                ->whereIn('category', ['Safari', 'Adventure', 'Beach', 'Wildlife', 'Travel', 'Tourism'])
                ->orderBy('published_at', 'desc')
                ->orderBy('sort_order')
                ->take(3)
                ->get();
            @endphp
            @forelse($travelBlogs as $blog)
            <div class="col-lg-4 col-md-6">
                <div class="rounded-4 overflow-hidden shadow-sm" style="background:white;border:1px solid #e0f2fe;transition:all 0.3s;">
                    <div style="overflow:hidden;">
                        <img src="{{ $blog->image_url ?? asset('images/blog-placeholder.svg') }}" alt="{{ $blog->title }}" style="height: 200px; width: 100%; object-fit: cover;">
                        @else
                        <div style="height: 200px; background: linear-gradient(135deg, #0284c7, #38bdf8); display: flex; align-items: center; justify-content: center;">
                            <i class="bi bi-airplane text-white" style="font-size: 3rem; opacity: 0.5;"></i>
                        </div>
                        @endif
                    </div>
                    <div class="p-4">
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <span class="badge rounded-0 px-2 py-1" style="background:rgba(2,132,199,0.1);color:#0284c7;font-size:0.72rem;">{{ $blog->category }}</span>
                            <span class="text-secondary small">{{ $blog->published_at ? $blog->published_at->format('M Y') : '' }}</span>
                        </div>
                        <h5 class="fw-bold mb-2" style="font-size:1.1rem;line-height:1.4;">{{ $blog->title }}</h5>
                        <p class="text-secondary mb-3" style="font-size:0.88rem;line-height:1.7;">{{ Str::limit($blog->excerpt, 100) }}</p>
                        <a href="{{ route('blog.show', $blog->slug) }}" class="fw-bold text-decoration-none small" style="color:#0284c7;">Read More <i class="bi bi-arrow-right ms-1"></i></a>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center py-5">
                <p class="text-secondary">No travel blog posts available yet.</p>
            </div>
            @endforelse
        </div>
    </div>
</section>

{{-- ══════════════════════════════════════════
     CONTACT / BOOKING FORM
══════════════════════════════════════════ --}}
<section class="py-5 bg-white" id="contact">
    <div class="container py-4">
        <div class="row g-5 align-items-center">
            <div class="col-lg-5">
                <span class="badge rounded-0 px-3 py-2 mb-3" style="background:rgba(2,132,199,0.1);color:#0284c7;font-size:0.73rem;letter-spacing:1px;font-weight:700;">BOOK YOUR SAFARIS AND TOUR</span>
                <h2 class="display-5 fw-bold mb-4">Ready to <br><span style="color:#0284c7;">Take Off?</span></h2>
                <p class="text-secondary lead mb-5">Tell us your destination, dates, and requirements. We'll get back to you with a full quote within a few hours.</p>
                <div class="d-flex flex-column gap-3">
                    <div class="d-flex align-items-center gap-3">
                        <div style="width:46px;height:46px;background:#0284c7;border-radius:12px;display:flex;align-items:center;justify-content:center;flex-shrink:0;"><i class="bi bi-envelope-fill text-white"></i></div>
                        <div>
                            <div class="small fw-bold text-uppercase" style="color:#94a3b8;letter-spacing:1px;">Email</div>
                            <a href="mailto:info@kasimbagu.com" class="text-dark fw-semibold text-decoration-none">info@kasimbagu.com</a>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-3">
                        <div style="width:46px;height:46px;background:#25d366;border-radius:12px;display:flex;align-items:center;justify-content:center;flex-shrink:0;"><i class="bi bi-whatsapp text-white"></i></div>
                        <div>
                            <div class="small fw-bold text-uppercase" style="color:#94a3b8;letter-spacing:1px;">WhatsApp</div>
                            <a href="https://wa.me/255653291058" class="text-dark fw-semibold text-decoration-none">+255 653 291 058</a>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-3">
                        <div style="width:46px;height:46px;background:#f59e0b;border-radius:12px;display:flex;align-items:center;justify-content:center;flex-shrink:0;"><i class="bi bi-geo-alt-fill text-white"></i></div>
                        <div>
                            <div class="small fw-bold text-uppercase" style="color:#94a3b8;letter-spacing:1px;">Office</div>
                            <span class="text-dark fw-semibold">Dar es Salaam, Tanzania</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-7">
                <div class="p-4 p-md-5 rounded-4 shadow-sm" style="border:1px solid #e0f2fe;">
                    <form id="bottomBookingForm" action="{{ route('bookings.store') }}" method="POST">
                        @csrf
                        <div class="row g-3">
                            <div class="col-sm-6">
                                <label class="form-label fw-semibold small text-dark">Full Name</label>
                                <input type="text" name="name" class="form-control rounded-3 py-3 border-0 bg-light text-dark" placeholder="Your full name" required>
                            </div>
                            <div class="col-sm-6">
                                <label class="form-label fw-semibold small text-dark">Phone / WhatsApp</label>
                                <input type="text" name="phone" class="form-control rounded-3 py-3 border-0 bg-light text-dark" placeholder="+255 690 075 672" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold small text-dark">Email Address</label>
                                <input type="email" name="email" class="form-control rounded-3 py-3 border-0 bg-light text-dark" placeholder="your@email.com" required>
                            </div>
                            <div class="col-sm-6">
                                <label class="form-label fw-semibold small text-dark">Service Required</label>
                                <select name="booking_type" class="form-select rounded-3 py-3 border-0 bg-light text-dark" required>
                                    <option value="">Select service...</option>
                                    <option value="flight">Flight Ticket</option>
                                    <option value="visa">Visa Assistance</option>
                                    <option value="hotel">Hotel Booking</option>
                                    <option value="tour">Tour Package</option>
                                    <option value="pickup">Airport Pickup</option>
                                </select>
                            </div>
                            <div class="col-sm-6">
                                <label class="form-label fw-semibold small text-dark">Destination</label>
                                <input type="text" name="destination" class="form-control rounded-3 py-3 border-0 bg-light text-dark" placeholder="e.g. Dubai, London...">
                            </div>
                            <input type="hidden" name="passengers" value="1">
                            <div class="col-12">
                                <label class="form-label fw-semibold small text-dark">Additional Details</label>
                                <textarea name="message" class="form-control rounded-3 border-0 bg-light text-dark" rows="4" placeholder="Travel dates, number of passengers, any special requirements..." required></textarea>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-lg w-100 rounded-0 fw-bold py-3 text-white shadow-sm" style="background:#0284c7;border-color:#0284c7;">
                                    <i class="bi bi-send-fill me-2"></i>Send Booking Request
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ══════════════════════════════════════════
     BOOKING POP-UP MODAL (BOOTSTRAP)
     ══════════════════════════════════════════ --}}
<div class="modal fade" id="bookingModal" tabindex="-1" aria-labelledby="bookingModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 rounded-4 shadow-lg overflow-hidden">
            <div class="modal-header text-white border-0 py-3" style="background: linear-gradient(135deg, #0284c7 0%, #38bdf8 100%);">
                <div class="d-flex align-items-center gap-3">
                    <div style="width:38px;height:38px;background:rgba(255,255,255,0.2);border-radius:10px;display:flex;align-items:center;justify-content:center;">
                        <i class="bi bi-airplane" style="font-size: 1.25rem;"></i>
                    </div>
                    <div>
                        <h5 class="modal-title fw-bold" id="bookingModalLabel">Book Your Next Journey</h5>
                        <p class="mb-0 small text-white-50">Quick, easy, and trusted bookings across East Africa</p>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4 bg-light">
                <form id="ajaxBookingForm">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-dark small">Full Name</label>
                            <input type="text" name="name" class="form-control rounded-3 py-2 border-secondary-subtle" placeholder="Your full name" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-dark small">Phone / WhatsApp</label>
                            <input type="text" name="phone" class="form-control rounded-3 py-2 border-secondary-subtle" placeholder="+255 690 075 672" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-dark small">Email Address</label>
                            <input type="email" name="email" class="form-control rounded-3 py-2 border-secondary-subtle" placeholder="your@email.com" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-dark small">Booking Type</label>
                            <select name="booking_type" id="modalBookingType" class="form-select rounded-3 py-2 border-secondary-subtle" required>
                                <option value="flight">Flight Ticket Only</option>
                                <option value="visa">Visa Assistance</option>
                                <option value="hotel">Hotel Reservation</option>
                                <option value="tour">Tour Package</option>
                                <option value="pickup">Airport Pickup</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-dark small">Destination</label>
                            <input type="text" name="destination" id="modalDestination" class="form-control rounded-3 py-2 border-secondary-subtle" placeholder="e.g. Dubai, London, Turkey">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-dark small">Number of Passengers</label>
                            <input type="number" name="passengers" class="form-control rounded-3 py-2 border-secondary-subtle" value="1" min="1" max="10" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-dark small">Departure Date</label>
                            <input type="date" name="departure_date" class="form-control rounded-3 py-2 border-secondary-subtle">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-dark small">Return Date (Optional)</label>
                            <input type="date" name="return_date" class="form-control rounded-3 py-2 border-secondary-subtle">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold text-dark small">Special Requirements or Messages</label>
                            <textarea name="message" class="form-control rounded-3 border-secondary-subtle" rows="3" placeholder="Tell us if you have any special requirements, dates, airlines preferences..."></textarea>
                        </div>
                    </div>
                    <div class="mt-4 d-flex justify-content-end gap-2">
                        <button type="button" class="btn btn-secondary px-4 py-2 rounded-0 fw-bold" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn text-white px-5 py-2 rounded-0 fw-bold shadow" style="background: #0284c7;">Submit Booking Request <i class="bi bi-send ms-2"></i></button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    new Swiper('.k2-hero', {
        loop: true,
        autoplay: { delay: 5500, disableOnInteraction: false },
        pagination: { el: '.k2-hero .swiper-pagination', clickable: true },
        navigation: { nextEl: '.k2-hero-next', prevEl: '.k2-hero-prev' },
    });
    new Swiper('.k2-testi', {
        loop: true,
        autoplay: { delay: 4500, disableOnInteraction: false },
        pagination: { el: '.k2-testi .swiper-pagination', clickable: true },
        slidesPerView: 1,
        spaceBetween: 24,
        breakpoints: { 768: { slidesPerView: 2 } },
    });

    // Modal Operations
    const bookingModalEl = document.getElementById('bookingModal');
    let bsBookingModal = null;
    if (bookingModalEl) {
        bsBookingModal = new bootstrap.Modal(bookingModalEl);
    }

    function openBookingModal(dest = '', type = 'flight') {
        if (document.getElementById('modalDestination')) {
            document.getElementById('modalDestination').value = dest;
        }
        if (document.getElementById('modalBookingType')) {
            document.getElementById('modalBookingType').value = type;
        }
        if (bsBookingModal) {
            bsBookingModal.show();
        }
    }

    // Ajax Form Submission
    document.getElementById('ajaxBookingForm')?.addEventListener('submit', function(e) {
        e.preventDefault();
        const formData = new FormData(this);
        const submitBtn = this.querySelector('button[type="submit"]');
        const origBtnText = submitBtn.innerHTML;

        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Processing...';

        fetch("{{ route('bookings.store') }}", {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not OK');
            }
            return response.json();
        })
        .then(data => {
            submitBtn.disabled = false;
            submitBtn.innerHTML = origBtnText;
            if (data.success) {
                bsBookingModal.hide();
                Swal.fire({
                    icon: 'success',
                    title: 'Booking Received!',
                    text: data.message,
                    confirmButtonColor: '#0284c7'
                });
                document.getElementById('ajaxBookingForm').reset();
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Booking Failed',
                    text: 'Something went wrong, please try again.',
                    confirmButtonColor: '#0284c7'
                });
            }
        })
        .catch(err => {
            submitBtn.disabled = false;
            submitBtn.innerHTML = origBtnText;
            Swal.fire({
                icon: 'error',
                title: 'Error Submitting',
                text: 'Please check your connection and input requirements.',
                confirmButtonColor: '#0284c7'
            });
        });
    });

    // Bottom Booking Form Ajax Submission
    document.getElementById('bottomBookingForm')?.addEventListener('submit', function(e) {
        e.preventDefault();
        const formData = new FormData(this);
        const submitBtn = this.querySelector('button[type="submit"]');
        const origBtnText = submitBtn.innerHTML;

        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Sending...';

        fetch("{{ route('bookings.store') }}", {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not OK');
            }
            return response.json();
        })
        .then(data => {
            submitBtn.disabled = false;
            submitBtn.innerHTML = origBtnText;
            if (data.success) {
                Swal.fire({
                    icon: 'success',
                    title: 'Booking Received!',
                    text: data.message,
                    confirmButtonColor: '#0284c7'
                });
                document.getElementById('bottomBookingForm').reset();
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Submission Failed',
                    text: 'Something went wrong, please try again.',
                    confirmButtonColor: '#0284c7'
                });
            }
        })
        .catch(err => {
            submitBtn.disabled = false;
            submitBtn.innerHTML = origBtnText;
            Swal.fire({
                icon: 'error',
                title: 'Error Submitting',
                text: 'Please check your connection and try again.',
                confirmButtonColor: '#0284c7'
            });
        });
    });

    // Fallback session success check
    @if(session('success_booking'))
    Swal.fire({
        icon: 'success',
        title: 'Booking Received!',
        text: "{{ session('success_booking') }}",
        confirmButtonColor: '#0284c7'
    });
    @endif
</script>
@endsection
