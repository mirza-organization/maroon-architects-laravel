@php
    $recentProjects = [
        [
            'name' => 'Tech Startup UAE',
            'image' => 'images/meeting.webp',
            'description' => 'Full mainland license acquisition.',
            'type' => 'Business Setup',
        ],
        [
            'name' => 'Golden Visa',
            'image' => 'images/team.webp',
            'description' => 'Processed 200+ golden visas for a group.',
            'type' => 'Visa Services',
        ],
        [
            'name' => 'Logistics Firm Expansion',
            'image' => 'images/documents.webp',
            'description' => 'Strategic documentation for a new branch.',
            'type' => 'Consulting',
        ],
    ];

    $services = [
        [
            'name' => 'Business Setup',
            'description' => 'Comprehensive setup services for mainland and offshore business formation.',
        ],
        [
            'name' => 'PRO Services',
            'description' => 'Professional corporate services for company licensing, labour quotas, and government liaison tasks.',
        ],
        [
            'name' => 'Golden Visa',
            'description' => 'Secure your long-term residency with our specialized Golden Visa processing services.',
        ],
        [
            'name' => 'All Emirates Family Visa',
            'description' => 'Sponsor your loved ones with ease. Complete assistance for spouse, children, and parents.',
            'is_popular' => true,
        ],
        [
            'name' => 'Domestic Visa',
            'description' => 'Sponsoring domestic workers, maids, and private drivers with full compliance.',
        ],
        [
            'name' => 'Maid Visa',
            'description' => 'Hassle-free processing for maid visas, ensuring all legal requirements are met.',
        ],
        [
            'name' => 'Driving License',
            'description' => 'Assistance with file opening, renewal, and replacement of driving licenses.',
        ],
        [
            'name' => 'Document Attestation',
            'description' => 'Official attestation for degree certificates, marriage certificates, and commercial documents.',
        ],
        [
            'name' => 'Legal Translation',
            'description' => 'Certified legal translation services for all types of documents for official use.',
        ],
        [
            'name' => 'Traffic Services',
            'description' => 'Vehicle registration, mulkiya renewal, and fine payments made simple.',
        ],
        [
            'name' => 'Vehicle Insurance',
            'description' => 'Comprehensive and third-party vehicle insurance policies at competitive rates.',
        ],
        [
            'name' => 'Health Insurance',
            'description' => 'Mandatory health insurance packages for individuals, families, and corporates.',
        ],
        [
            'name' => 'Visit Visa',
            'description' => 'Short and long-term visit visas for tourists and family members.',
        ],
        [
            'name' => 'Visa Extension',
            'description' => 'Extend your stay in Abu Dhabi seamlessly with our fast visa extension services.',
        ],
        [
            'name' => 'Air Ticket',
            'description' => 'Best deals on airline tickets for all destinations worldwide.',
        ],
        [
            'name' => 'Police Clearance (PCC)',
            'description' => 'Obtain your Good Conduct Certificate quickly for employment or immigration.',
        ],
    ];
@endphp

<x-layout
    title="Docs&Biz - Typing Services in UAE, UAE | Business Setup & PRO Services"
    description="Docs&Biz is a typing service provider in UAE, UAE. Business setup, PRO services, Golden Visa, family and visit visas, attestation, legal translation and insurance."
>
    <div id="landingPage">

        <main>
            <!-- ============ HERO ============ -->
            <section id="home" class="relative isolate flex min-h-svh items-end overflow-hidden bg-white">
                <img src="{{ asset('images/hero.webp') }}" alt="Modern corporate towers seen from street level" class="absolute inset-0 size-full object-cover" fetchpriority="high">
                <div class="absolute inset-0 bg-linear-to-t from-white via-white/85 to-white/40 lg:bg-linear-to-r lg:via-white/90 lg:via-60% lg:to-white/50 xl:to-white/10" aria-hidden="true"></div>
                <div class="relative mx-auto w-full max-w-[1384px] px-[clamp(24px,5.5556vw,80px)] pt-28 pb-[max(48px,calc(env(safe-area-inset-bottom,0px)_+_16px))] text-left md:pt-32 md:pb-[max(64px,calc(env(safe-area-inset-bottom,0px)_+_16px))] lg:pt-36 lg:pb-[max(80px,calc(env(safe-area-inset-bottom,0px)_+_16px))]">
                    <p class="mb-4 text-[11px] leading-[1.7] font-bold tracking-[.28em] md:leading-normal md:tracking-[.38em]">TRUSTED BUSINESS PARTNER</p>
                    <h1 class="max-w-[54rem] font-(family-name:--standard-heading-fonts) text-[length:clamp(2.35rem,11vw,3rem)] leading-[1.05] font-medium tracking-[-.02em] text-(--standard-royal-purple) text-pretty md:text-[56px] lg:text-[68px]"><x-two-tone text="Expert Typing Services for Business & Documentation in UAE, UAE" /></h1>
                    <p class="mt-4 max-w-[21rem] text-base leading-relaxed sm:leading-7 md:mt-6 md:max-w-xl md:text-lg md:leading-7">We simplify complex government processes, ensuring your business journey is smooth, compliant, and efficient.</p>
                    <div class="mt-6 flex flex-col items-start justify-start gap-4 md:flex-row md:items-center">
                        <x-start-button href="{{ route('contact') }}">Contact Us</x-start-button>
                        <a href="#services" class="hidden py-3 text-sm font-semibold underline decoration-black/40 underline-offset-8 hover:text-(--standard-royal-purple) hover:decoration-(--standard-royal-purple) md:inline-block">Explore Services</a>
                    </div>
                </div>
            </section>

            <!-- ============ STATS ============ -->
            <section aria-label="{{ config('sitedetails.name') }} in numbers" class="border-b border-black/10">
                <div class="mx-auto w-full max-w-[1384px] px-[clamp(24px,5.5556vw,80px)] grid grid-cols-2 lg:grid-cols-4">
                    <div data-reveal class="min-w-0 border-r border-black/10 px-2 py-8 text-center translate-y-2.5 transition-transform duration-700 ease-[ease] data-revealed:translate-none motion-reduce:translate-none motion-reduce:transition-none lg:px-4 lg:py-10">
                        <p class="font-(family-name:--standard-subheading-fonts) text-5xl text-(--standard-teal-blue) sm:text-6xl"><span data-target="3">3</span>+</p>
                        <p class="mt-2 text-[11px] font-bold tracking-[.12em] wrap-break-word">YEARS OF EXCELLENCE</p>
                    </div>
                    <div data-reveal class="min-w-0 lg:border-r lg:border-black/10 px-2 py-8 text-center translate-y-2.5 transition-transform duration-700 ease-[ease] data-revealed:translate-none motion-reduce:translate-none motion-reduce:transition-none lg:px-4 lg:py-10">
                        <p class="font-(family-name:--standard-subheading-fonts) text-5xl text-(--standard-royal-purple) sm:text-6xl"><span data-target="5000">5000</span>+</p>
                        <p class="mt-2 text-[11px] font-bold tracking-[.12em] wrap-break-word">HAPPY CLIENTS</p>
                    </div>
                    <div data-reveal class="min-w-0 border-t border-r border-black/10 px-2 py-8 text-center translate-y-2.5 transition-transform duration-700 ease-[ease] data-revealed:translate-none motion-reduce:translate-none motion-reduce:transition-none lg:border-t-0 lg:px-4 lg:py-10">
                        <p class="font-(family-name:--standard-subheading-fonts) text-5xl text-(--standard-teal-blue) sm:text-6xl"><span data-target="100">100</span>%</p>
                        <p class="mt-2 text-[11px] font-bold tracking-[.12em] wrap-break-word">COMPLIANCE RATE</p>
                    </div>
                    <div data-reveal class="min-w-0 border-t border-black/10 px-2 py-8 text-center translate-y-2.5 transition-transform duration-700 ease-[ease] data-revealed:translate-none motion-reduce:translate-none motion-reduce:transition-none lg:border-t-0 lg:px-4 lg:py-10">
                        <p class="font-(family-name:--standard-subheading-fonts) text-5xl text-(--standard-royal-purple) sm:text-6xl"><span data-target="16">16</span>+</p>
                        <p class="mt-2 text-[11px] font-bold tracking-[.12em] wrap-break-word">SERVICES OFFERED</p>
                    </div>
                </div>
            </section>

            <!-- ============ WHY CLIENTS TRUST US ============ -->
            <section aria-label="Why clients trust us" class="border-y border-black/10">
                <div class="mx-auto w-full max-w-[1384px] px-[clamp(24px,5.5556vw,80px)] py-12 md:py-14 lg:py-16">
                    <p data-reveal class="text-center text-[11px] font-bold tracking-[.38em] translate-y-2.5 transition-transform duration-700 ease-[ease] data-revealed:translate-none motion-reduce:translate-none motion-reduce:transition-none">WHY CLIENTS TRUST US</p>
                    <div data-reveal class="mt-8 grid grid-cols-2 lg:grid-cols-4 items-center gap-x-[clamp(16px,2.5vw,32px)] gap-y-6 translate-y-2.5 transition-transform duration-700 ease-[ease] data-revealed:translate-none motion-reduce:translate-none motion-reduce:transition-none">
                        <div class="flex min-h-10 min-w-0 items-center justify-center gap-2">
                            <svg class="shrink-0 text-(--standard-teal-blue)" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/><path d="m9 12 2 2 4-4"/></svg>
                            <span class="text-sm font-bold wrap-break-word">Trusted & Secure</span>
                        </div>
                        <div class="flex min-h-10 min-w-0 items-center justify-center gap-2">
                            <svg class="shrink-0 text-(--standard-royal-purple)" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                            <span class="text-sm font-bold wrap-break-word">Data Confidentiality</span>
                        </div>
                        <div class="flex min-h-10 min-w-0 items-center justify-center gap-2">
                            <svg class="shrink-0 text-(--standard-teal-blue)" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 14a1 1 0 0 1-.78-1.63l9.9-10.2a.5.5 0 0 1 .86.46l-1.92 6.02A1 1 0 0 0 13 10h7a1 1 0 0 1 .78 1.63l-9.9 10.2a.5.5 0 0 1-.86-.46l1.92-6.02A1 1 0 0 0 11 14z"/></svg>
                            <span class="text-sm font-bold wrap-break-word">Fast Processing</span>
                        </div>
                        <div class="flex min-h-10 min-w-0 items-center justify-center gap-2">
                            <svg class="shrink-0 text-(--standard-royal-purple)" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"/><path d="M14 2v4a2 2 0 0 0 2 2h4"/><path d="m9 15 2 2 4-4"/></svg>
                            <span class="text-sm font-bold wrap-break-word">Full Compliance</span>
                        </div>
                    </div>
                </div>
            </section>

            <!-- ============ PROJECTS ============ -->
            <section id="projects" class="mx-auto w-full max-w-[1384px] px-[clamp(24px,5.5556vw,80px)] scroll-mt-21 py-16 md:py-18 lg:py-24 lg:scroll-mt-20">
                <div data-reveal class="grid grid-cols-1 items-start justify-items-start gap-x-[clamp(24px,4.4444vw,64px)] gap-y-4 text-left translate-y-2.5 transition-transform duration-700 ease-[ease] data-revealed:translate-none motion-reduce:translate-none motion-reduce:transition-none md:gap-y-6 lg:grid-cols-2 lg:items-end">
                    <div class="min-w-0">
                        <h2 class="text-[11px] font-bold tracking-[.38em]">RECENT PROJECTS</h2>
                        <h3 class="mt-4 font-(family-name:--standard-heading-fonts) text-4xl leading-tight font-medium tracking-[-.015em] text-(--standard-royal-purple) sm:text-5xl sm:leading-none lg:text-6xl">
                            <x-two-tone text="Success Stories" />
                        </h3>
                    </div>
                    <div class="min-w-0">
                        <p class="leading-relaxed">Our team of experts navigates the complexities of government regulations so you can focus on what matters most: growing your business.</p>
                    </div>
                </div>

                <div data-reveal class="mt-8 flex flex-wrap gap-2 translate-y-2.5 transition-transform duration-700 ease-[ease] data-revealed:translate-none motion-reduce:translate-none motion-reduce:transition-none md:mt-10 lg:mt-12" role="group" aria-label="Filter projects by type">
                    <button type="button" class="min-h-11 cursor-pointer rounded-full border border-black/25 px-4 py-2 text-sm font-semibold transition-colors duration-250 ease-[ease] hover:border-(--standard-royal-purple) hover:bg-(--standard-royal-purple) hover:text-(--standard-light-text-color) data-active:border-(--standard-royal-purple) data-active:bg-(--standard-royal-purple) data-active:text-(--standard-light-text-color)" data-filter="all" data-active>
                        All
                    </button>
                    <button type="button" class="min-h-11 cursor-pointer rounded-full border border-black/25 px-4 py-2 text-sm font-semibold transition-colors duration-250 ease-[ease] hover:border-(--standard-royal-purple) hover:bg-(--standard-royal-purple) hover:text-(--standard-light-text-color) data-active:border-(--standard-royal-purple) data-active:bg-(--standard-royal-purple) data-active:text-(--standard-light-text-color)" data-filter="Business Setup">
                        Business Setup
                    </button>
                    <button type="button" class="min-h-11 cursor-pointer rounded-full border border-black/25 px-4 py-2 text-sm font-semibold transition-colors duration-250 ease-[ease] hover:border-(--standard-royal-purple) hover:bg-(--standard-royal-purple) hover:text-(--standard-light-text-color) data-active:border-(--standard-royal-purple) data-active:bg-(--standard-royal-purple) data-active:text-(--standard-light-text-color)" data-filter="Visa Services">
                        Visa Services
                    </button>
                    <button type="button" class="min-h-11 cursor-pointer rounded-full border border-black/25 px-4 py-2 text-sm font-semibold transition-colors duration-250 ease-[ease] hover:border-(--standard-royal-purple) hover:bg-(--standard-royal-purple) hover:text-(--standard-light-text-color) data-active:border-(--standard-royal-purple) data-active:bg-(--standard-royal-purple) data-active:text-(--standard-light-text-color)" data-filter="Consulting">
                        Consulting
                    </button>
                </div>

                <div id="projectGrid" class="mt-6 grid grid-cols-1 items-stretch gap-x-[clamp(16px,2.5vw,32px)] gap-y-10 md:grid-cols-2 md:gap-y-12 lg:mt-8 lg:grid-cols-3">
                    @foreach ($recentProjects as $project)
                        <article data-reveal class="group flex min-w-0 flex-col translate-y-2.5 transition-transform duration-700 ease-[ease] data-revealed:translate-none motion-reduce:translate-none motion-reduce:transition-none" data-type="{{ $project['type'] }}">
                            <div class="mb-4 flex items-baseline justify-between gap-2">
                                <h4 class="min-w-0 font-(family-name:--standard-subheading-fonts) text-2xl leading-snug wrap-break-word text-(--standard-royal-purple)">
                                    <x-two-tone :text="$project['name']" />
                                </h4>
                            </div>
                            <div class="w-full shrink-0 overflow-hidden rounded-2xl bg-neutral-100">
                                <img src="{{ asset($project['image']) }}" alt="{{ $project['name'] }}" class="aspect-square w-full object-cover transition-transform duration-800 ease-[cubic-bezier(.2,.6,.2,1)] group-hover:scale-105" loading="lazy">
                            </div>
                            <p class="mt-4 max-w-xl leading-relaxed">{{ $project['description'] }}</p>
                            <dl class="grid gap-y-2 pt-6 md:mt-auto">
                                <div class="flex items-baseline justify-between gap-4">
                                    <dt class="text-sm font-bold">Type of work:</dt>
                                    <dd class="text-right text-sm wrap-anywhere sm:text-base">{{ $project['type'] }}</dd>
                                </div>
                            </dl>
                        </article>
                    @endforeach
                </div>
                <p id="noProjects" class="hidden py-10 text-center">No projects in this category yet.</p>
            </section>

            <!-- ============ SERVICES ============ -->
            <section id="services" class="scroll-mt-21 bg-(--standard-light-background) lg:scroll-mt-20">
                <div class="mx-auto w-full max-w-[1384px] px-[clamp(24px,5.5556vw,80px)] py-16 md:py-18 lg:py-24">
                    <div data-reveal class="grid grid-cols-1 items-start justify-items-start gap-x-[clamp(24px,4.4444vw,64px)] gap-y-4 text-left translate-y-2.5 transition-transform duration-700 ease-[ease] data-revealed:translate-none motion-reduce:translate-none motion-reduce:transition-none md:gap-y-6 lg:grid-cols-2 lg:items-end">
                        <div class="min-w-0">
                            <h2 class="text-[11px] font-bold tracking-[.38em]">OUR SERVICES</h2>
                            <h3 class="mt-4 font-(family-name:--standard-heading-fonts) text-4xl leading-tight font-medium tracking-[-.015em] text-(--standard-royal-purple) sm:text-5xl sm:leading-none lg:text-6xl">
                                <x-two-tone text="Comprehensive Solutions" />
                            </h3>
                        </div>
                        <p class="min-w-0 leading-relaxed">Everything you need to start, run, and grow your business in UAE, all under one roof.</p>
                    </div>
                    <div class="mt-8 border-t border-black md:mt-10 lg:mt-12">
                        @foreach ($services as $service)
                            <div class="group/service -mx-2 grid grid-cols-1 gap-2 rounded-[18px] border-b border-black/15 px-[1.35rem] py-7 transition-[background-color,color] duration-300 ease-[ease] last:border-black hover:bg-(--standard-royal-purple) hover:text-(--standard-light-text-color) max-md:active:bg-(--standard-royal-purple) max-md:active:text-(--standard-light-text-color) md:mx-0 md:grid-cols-[48px_minmax(0,1fr)_minmax(0,1.25fr)] md:items-baseline md:gap-x-[clamp(16px,2.5vw,32px)] md:rounded-none md:px-4 md:py-6 lg:grid-cols-[56px_minmax(0,1fr)_minmax(0,1.25fr)_auto] lg:py-7">
                                <span class="min-w-0 text-sm font-bold">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                                <h3 class="min-w-0 font-(family-name:--standard-subheading-fonts) text-2xl text-(--standard-royal-purple) group-hover/service:text-(--standard-light-text-color) max-md:group-active/service:text-(--standard-light-text-color) sm:text-3xl">
                                    <x-two-tone :text="$service['name']" class="group-hover/service:text-(--standard-light-text-color) max-md:group-active/service:text-(--standard-light-text-color)" />
                                    @if ($service['is_popular'] ?? false)
                                        <span class="mt-2 block w-fit rounded-full bg-(--standard-teal-blue) px-3 py-1 font-(family-name:--standard-para-fonts) text-[11px] leading-normal font-bold text-(--standard-light-text-color)">Popular Choice</span>
                                    @endif
                                </h3>
                                <p class="min-w-0 leading-relaxed">{{ $service['description'] }}</p>
                                <a href="{{ config('sitedetails.whatsapp_url') }}?text={{ rawurlencode("I'm interested in {$service['name']}") }}" target="_blank" rel="noopener" aria-label="Enquire now about {{ $service['name'] }}" class="justify-self-start text-sm font-bold whitespace-nowrap underline-offset-4 hover:underline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-current text-(--standard-royal-purple) group-hover/service:text-(--standard-light-text-color) max-md:group-active/service:text-(--standard-light-text-color) md:col-start-3 lg:col-start-4">
                                    Enquire Now <span aria-hidden="true">&rarr;</span>
                                </a>
                            </div>
                        @endforeach
                    </div>

                    <div data-reveal class="mt-8 flex flex-col items-start justify-between gap-4 rounded-2xl border border-black/10 bg-white p-6 translate-y-2.5 transition-transform duration-700 ease-[ease] data-revealed:translate-none motion-reduce:translate-none motion-reduce:transition-none sm:flex-row sm:items-center md:mt-10 lg:mt-12 lg:gap-6 lg:p-8">
                        <div>
                            <h3 class="font-(family-name:--standard-subheading-fonts) text-2xl text-(--standard-royal-purple) sm:text-3xl">
                                <x-two-tone text="Ready to Get Started?" />
                            </h3>
                            <p class="mt-2">Contact us today and let our experts help you with all your business and documentation needs.</p>
                        </div>
                        <a href="{{ config('sitedetails.whatsapp_url') }}?text={{ rawurlencode("Hello, I'm interested in your services") }}"
                           target="_blank" rel="noopener" class="shrink-0 rounded-full bg-(--standard-royal-purple) px-7 py-3.5 text-sm font-bold text-(--standard-light-text-color) transition hover:bg-(--standard-teal-blue) focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-(--standard-royal-purple) max-sm:max-w-full max-sm:text-center">
                           Chat on WhatsApp
                        </a>
                    </div>
                </div>
            </section>

            <!-- ============ PROCESS ============ -->
            <section id="process" class="scroll-mt-21 bg-white lg:scroll-mt-20">
                <div class="mx-auto w-full max-w-[1384px] px-[clamp(24px,5.5556vw,80px)] py-16 md:py-18 lg:py-24">
                    <div data-reveal class="grid grid-cols-1 items-start justify-items-start gap-x-[clamp(24px,4.4444vw,64px)] gap-y-4 text-left translate-y-2.5 transition-transform duration-700 ease-[ease] data-revealed:translate-none motion-reduce:translate-none motion-reduce:transition-none md:gap-y-6 lg:grid-cols-2 lg:items-end">
                        <div class="min-w-0">
                            <h2 class="text-[11px] font-bold tracking-[.38em]">HOW IT WORKS</h2>
                            <h3 class="mt-4 font-(family-name:--standard-heading-fonts) text-4xl leading-tight font-medium tracking-[-.015em] text-(--standard-royal-purple) sm:text-5xl sm:leading-none lg:text-6xl"><x-two-tone text="Simple 4-Step Journey" /></h3>
                        </div>
                        <p class="min-w-0 leading-relaxed">We handle the complexity, you enjoy the results.</p>
                    </div>

                    <ol class="mt-8 grid grid-cols-1 gap-x-[clamp(16px,2.5vw,32px)] gap-y-8 sm:grid-cols-2 md:mt-10 lg:mt-12 lg:grid-cols-4">
                        <li data-reveal class="min-w-0 border-t border-black pt-6 translate-y-2.5 transition-transform duration-700 ease-[ease] data-revealed:translate-none motion-reduce:translate-none motion-reduce:transition-none">
                            <p class="font-(family-name:--standard-subheading-fonts) text-5xl text-(--standard-teal-blue)" aria-hidden="true">1</p>
                            <h3 class="mt-4 font-(family-name:--standard-subheading-fonts) text-2xl text-(--standard-royal-purple)">Consultation</h3>
                            <p class="mt-2 leading-relaxed">We discuss your needs and recommend the best solution.</p>
                        </li>
                        <li data-reveal class="min-w-0 border-t border-black pt-6 translate-y-2.5 transition-transform duration-700 ease-[ease] data-revealed:translate-none motion-reduce:translate-none motion-reduce:transition-none">
                            <p class="font-(family-name:--standard-subheading-fonts) text-5xl text-(--standard-teal-blue)" aria-hidden="true">2</p>
                            <h3 class="mt-4 font-(family-name:--standard-subheading-fonts) text-2xl text-(--standard-royal-purple)">Documentation</h3>
                            <p class="mt-2 leading-relaxed">Our experts prepare and verify all necessary documents.</p>
                        </li>
                        <li data-reveal class="min-w-0 border-t border-black pt-6 translate-y-2.5 transition-transform duration-700 ease-[ease] data-revealed:translate-none motion-reduce:translate-none motion-reduce:transition-none">
                            <p class="font-(family-name:--standard-subheading-fonts) text-5xl text-(--standard-teal-blue)" aria-hidden="true">3</p>
                            <h3 class="mt-4 font-(family-name:--standard-subheading-fonts) text-2xl text-(--standard-royal-purple)">Processing</h3>
                            <p class="mt-2 leading-relaxed">We submit applications to government authorities.</p>
                        </li>
                        <li data-reveal class="min-w-0 border-t border-black pt-6 translate-y-2.5 transition-transform duration-700 ease-[ease] data-revealed:translate-none motion-reduce:translate-none motion-reduce:transition-none">
                            <p class="font-(family-name:--standard-subheading-fonts) text-5xl text-(--standard-teal-blue)" aria-hidden="true">4</p>
                            <h3 class="mt-4 font-(family-name:--standard-subheading-fonts) text-2xl text-(--standard-royal-purple)">Completion</h3>
                            <p class="mt-2 leading-relaxed">Receive your licenses, visas, or approvals promptly.</p>
                        </li>
                    </ol>
                </div>
            </section>

            <!-- ============ FAQ ============ -->
            <section id="faqs" class="scroll-mt-21 border-t border-black/10 bg-(--standard-light-background) lg:scroll-mt-0">
                <div class="mx-auto w-full max-w-[1384px] px-[clamp(24px,5.5556vw,80px)] grid grid-cols-1 items-start justify-items-start gap-x-[clamp(24px,4.4444vw,64px)] gap-y-8 py-16 md:py-18 lg:py-24 text-left md:gap-y-10 lg:grid-cols-2 lg:gap-y-12">
                    <div data-reveal class="min-w-0 translate-y-2.5 transition-transform duration-700 ease-[ease] data-revealed:translate-none motion-reduce:translate-none motion-reduce:transition-none">
                        <h2 class="text-[11px] font-bold tracking-[.38em]">FAQs</h2>
                        <h3 class="mt-4 font-(family-name:--standard-heading-fonts) text-4xl leading-tight font-medium tracking-[-.015em] text-(--standard-royal-purple) sm:text-5xl sm:leading-none"><x-two-tone text="Questions, answered." /></h3>
                        <p class="mt-5 max-w-sm leading-relaxed">Do you have another question? Send us a message on WhatsApp for a quick response.</p>
                        <a href="{{ config('sitedetails.whatsapp_url') }}?text={{ rawurlencode('Hello, I have a question about your services') }}"
                           target="_blank" rel="noopener" class="mt-7 inline-flex items-center gap-2 rounded-full bg-(--standard-royal-purple) px-7 py-3.5 text-sm font-bold text-(--standard-light-text-color) transition hover:bg-(--standard-teal-blue) focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-(--standard-royal-purple)">Ask on WhatsApp</a>
                    </div>
                    <div data-reveal class="w-full min-w-0 border-t border-black translate-y-2.5 transition-transform duration-700 ease-[ease] data-revealed:translate-none motion-reduce:translate-none motion-reduce:transition-none" id="faqList">
                        <div class="border-b border-black/15">
                            <button type="button" class="peer group/faq flex w-full cursor-pointer items-center justify-between gap-4 py-4 text-left transition-colors duration-250 ease-[ease] hover:bg-(--standard-royal-purple) hover:text-(--standard-light-text-color) lg:py-6" aria-expanded="false">
                                <span class="font-(family-name:--standard-subheading-fonts) text-lg sm:text-xl">Which services do you offer?</span>
                                <span class="shrink-0 text-2xl leading-none font-light transition-transform duration-350 ease-[ease] group-aria-expanded/faq:rotate-45" aria-hidden="true">+</span>
                            </button>
                            <div class="grid grid-rows-[0fr] transition-[grid-template-rows,padding] duration-450 ease-[ease] peer-aria-expanded:grid-rows-[1fr] peer-aria-expanded:pb-6">
                                <p class="max-w-2xl overflow-hidden px-4 leading-relaxed">We offer 16 services under one roof, including business setup, PRO services, Golden Visa, family, domestic and visit visas, driving licenses, document attestation, legal translation, traffic services, insurance and police clearance certificates.</p>
                            </div>
                        </div>
                        <div class="border-b border-black/15">
                            <button type="button" class="peer group/faq flex w-full cursor-pointer items-center justify-between gap-4 py-4 text-left transition-colors duration-250 ease-[ease] hover:bg-(--standard-royal-purple) hover:text-(--standard-light-text-color) lg:py-6" aria-expanded="false">
                                <span class="font-(family-name:--standard-subheading-fonts) text-lg sm:text-xl">How does the process work?</span>
                                <span class="shrink-0 text-2xl leading-none font-light transition-transform duration-350 ease-[ease] group-aria-expanded/faq:rotate-45" aria-hidden="true">+</span>
                            </button>
                            <div class="grid grid-rows-[0fr] transition-[grid-template-rows,padding] duration-450 ease-[ease] peer-aria-expanded:grid-rows-[1fr] peer-aria-expanded:pb-6">
                                <p class="max-w-2xl overflow-hidden px-4 leading-relaxed">There are four steps. We discuss your needs, prepare and verify your documents, submit the applications to the government authorities, and then you receive your licenses, visas or approvals.</p>
                            </div>
                        </div>
                        <div class="border-b border-black/15">
                            <button type="button" class="peer group/faq flex w-full cursor-pointer items-center justify-between gap-4 py-4 text-left transition-colors duration-250 ease-[ease] hover:bg-(--standard-royal-purple) hover:text-(--standard-light-text-color) lg:py-6" aria-expanded="false">
                                <span class="font-(family-name:--standard-subheading-fonts) text-lg sm:text-xl">Can you help me sponsor my family?</span>
                                <span class="shrink-0 text-2xl leading-none font-light transition-transform duration-350 ease-[ease] group-aria-expanded/faq:rotate-45" aria-hidden="true">+</span>
                            </button>
                            <div class="grid grid-rows-[0fr] transition-[grid-template-rows,padding] duration-450 ease-[ease] peer-aria-expanded:grid-rows-[1fr] peer-aria-expanded:pb-6">
                                <p class="max-w-2xl overflow-hidden px-4 leading-relaxed">Yes. We give complete assistance with family visas for your spouse, children and parents, for all Emirates.</p>
                            </div>
                        </div>
                        <div class="border-b border-black/15">
                            <button type="button" class="peer group/faq flex w-full cursor-pointer items-center justify-between gap-4 py-4 text-left transition-colors duration-250 ease-[ease] hover:bg-(--standard-royal-purple) hover:text-(--standard-light-text-color) lg:py-6" aria-expanded="false">
                                <span class="font-(family-name:--standard-subheading-fonts) text-lg sm:text-xl">Are my documents kept private?</span>
                                <span class="shrink-0 text-2xl leading-none font-light transition-transform duration-350 ease-[ease] group-aria-expanded/faq:rotate-45" aria-hidden="true">+</span>
                            </button>
                            <div class="grid grid-rows-[0fr] transition-[grid-template-rows,padding] duration-450 ease-[ease] peer-aria-expanded:grid-rows-[1fr] peer-aria-expanded:pb-6">
                                <p class="max-w-2xl overflow-hidden px-4 leading-relaxed">Yes. We pride ourselves on accuracy, speed and 100% data privacy, so your documents stay confidential.</p>
                            </div>
                        </div>
                        <div class="border-b border-black/15">
                            <button type="button" class="peer group/faq flex w-full cursor-pointer items-center justify-between gap-4 py-4 text-left transition-colors duration-250 ease-[ease] hover:bg-(--standard-royal-purple) hover:text-(--standard-light-text-color) lg:py-6" aria-expanded="false">
                                <span class="font-(family-name:--standard-subheading-fonts) text-lg sm:text-xl">Where is your office?</span>
                                <span class="shrink-0 text-2xl leading-none font-light transition-transform duration-350 ease-[ease] group-aria-expanded/faq:rotate-45" aria-hidden="true">+</span>
                            </button>
                            <div class="grid grid-rows-[0fr] transition-[grid-template-rows,padding] duration-450 ease-[ease] peer-aria-expanded:grid-rows-[1fr] peer-aria-expanded:pb-6">
                                <p class="max-w-2xl overflow-hidden px-4 leading-relaxed">{{ config('sitedetails.address') }}.</p>
                            </div>
                        </div>
                        <div class="border-b border-black">
                            <button type="button" class="peer group/faq flex w-full cursor-pointer items-center justify-between gap-4 py-4 text-left transition-colors duration-250 ease-[ease] hover:bg-(--standard-royal-purple) hover:text-(--standard-light-text-color) lg:py-6" aria-expanded="false">
                                <span class="font-(family-name:--standard-subheading-fonts) text-lg sm:text-xl">What are your business hours?</span>
                                <span class="shrink-0 text-2xl leading-none font-light transition-transform duration-350 ease-[ease] group-aria-expanded/faq:rotate-45" aria-hidden="true">+</span>
                            </button>
                            <div class="grid grid-rows-[0fr] transition-[grid-template-rows,padding] duration-450 ease-[ease] peer-aria-expanded:grid-rows-[1fr] peer-aria-expanded:pb-6">
                                <p class="max-w-2xl overflow-hidden px-4 leading-relaxed">{{ config('sitedetails.working_days') }}. {{ config('sitedetails.closed_days') }}.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- ============ FINAL CTA ============ -->
            <section class="relative overflow-hidden border-t border-black/10 bg-white">
                <img src="{{ asset('images/meeting.webp') }}" alt="" aria-hidden="true" class="absolute inset-0 size-full object-cover" loading="lazy">
                <div class="absolute inset-0 bg-linear-to-r from-white via-white/90 to-white/60 lg:to-white/20" aria-hidden="true"></div>
                <div data-reveal class="relative mx-auto w-full max-w-[1384px] px-[clamp(24px,5.5556vw,80px)] py-16 md:py-18 lg:py-24 text-left translate-y-2.5 transition-transform duration-700 ease-[ease] data-revealed:translate-none motion-reduce:translate-none motion-reduce:transition-none">
                    <h2 class="max-w-2xl font-(family-name:--standard-heading-fonts) text-4xl leading-tight font-medium tracking-[-.015em] text-(--standard-royal-purple) sm:text-5xl sm:leading-none lg:text-6xl"><x-two-tone text="Ready to Start?" /></h2>
                    <p class="mt-5 max-w-lg leading-relaxed">Visit our office or send us a message. We are ready to assist you with all your business needs.</p>
                    <x-start-button href="{{ route('contact') }}" class="mt-6 lg:mt-8">Contact Us</x-start-button>
                </div>
            </section>
        </main>

    </div>

    <!-- ============ ABOUT PAGE ============ -->
    <main id="aboutPage" hidden>
        <section class="bg-white pt-28 pb-16 md:pt-32 md:pb-18 lg:pt-36 lg:pb-24">
            <div class="mx-auto w-full max-w-[1384px] px-[clamp(24px,5.5556vw,80px)]">
                <div class="grid grid-cols-1 items-start gap-8 md:gap-10 lg:grid-cols-2 lg:items-center lg:gap-x-[clamp(24px,4.4444vw,64px)] lg:gap-y-12">
                    <div data-reveal class="min-w-0 translate-y-2.5 transition-transform duration-700 ease-[ease] data-revealed:translate-none motion-reduce:translate-none motion-reduce:transition-none">
                        <p class="mb-4 text-[.75rem] font-extrabold tracking-[.12em] uppercase">Who We Are</p>
                        <h1 class="max-w-[24ch] font-(family-name:--standard-heading-fonts) text-[length:clamp(2rem,8.2vw,2.6rem)] leading-[1.12] font-medium tracking-[-.025em] text-(--standard-royal-purple) text-pretty md:text-[length:clamp(2.35rem,3.75vw,3.4rem)] lg:max-w-[21ch]"><x-two-tone text="Bridging the Gap Between Business & Government" /></h1>
                        <p class="mt-4 max-w-[49ch] text-base leading-[1.75] wrap-break-word md:mt-6">At {{ config('sitedetails.name') }}, we don&rsquo;t just process documents; we ensure your business foundation is solid.</p>
                        <a class="mt-6 inline-flex min-h-13 items-center justify-center rounded-full border border-black px-8 py-4 text-[.9rem] font-bold transition-colors duration-300 ease-[ease] hover:border-(--standard-royal-purple) hover:bg-(--standard-royal-purple) hover:text-(--standard-light-text-color) focus-visible:border-(--standard-royal-purple) focus-visible:bg-(--standard-royal-purple) focus-visible:text-(--standard-light-text-color)" href="{{ route('contact') }}">Get in Touch</a>
                    </div>
                    <div data-reveal class="isolate grid aspect-[1.15] max-w-[620px] min-w-0 grid-cols-12 grid-rows-12 translate-y-2.5 transition-transform duration-700 ease-[ease] data-revealed:translate-none motion-reduce:translate-none motion-reduce:transition-none">
                        <img class="size-full min-h-0 min-w-0 rounded-2xl object-cover [grid-area:1/1/13/9] md:rounded-[20px]" src="{{ asset('images/office.webp') }}" alt="Modern office interior">
                        <img class="z-1 size-full min-h-0 min-w-0 rounded-2xl border-[6px] border-white object-cover [grid-area:4/7/11/13] md:rounded-[20px]" src="{{ asset('images/documents.webp') }}" alt="Two people reviewing documents at a desk">
                    </div>
                </div>
            </div>
        </section>

        <section class="bg-(--standard-light-background) py-16 md:py-18 lg:py-24" aria-label="Our story">
            <div class="mx-auto w-full max-w-[1384px] px-[clamp(24px,5.5556vw,80px)] grid grid-cols-1 items-start gap-8 md:gap-10 lg:grid-cols-2 lg:gap-x-[clamp(24px,4.4444vw,64px)] lg:gap-y-12">
                <figure data-reveal class="w-full max-w-[320px] min-w-0 translate-y-2.5 transition-transform duration-700 ease-[ease] data-revealed:translate-none motion-reduce:translate-none motion-reduce:transition-none lg:max-w-[400px]">
                    <img class="aspect-4/5 w-full rounded-2xl object-cover object-[25%_center] md:rounded-[20px]" src="{{ asset('images/team.webp') }}" alt="Team planning work at a whiteboard" loading="lazy">
                    <figcaption class="mt-4">
                        <p class="font-(family-name:--standard-subheading-fonts) text-[1.3rem] leading-[1.35] text-(--standard-royal-purple)"><x-two-tone text="3+ Years of Excellence" /></p>
                        <p class="mt-2 text-[.76rem] leading-normal font-semibold">Trusted by 5000+ happy clients</p>
                    </figcaption>
                </figure>
                <div data-reveal class="min-w-0 translate-y-2.5 transition-transform duration-700 ease-[ease] data-revealed:translate-none motion-reduce:translate-none motion-reduce:transition-none">
                    <p class="mb-4 text-[.75rem] font-extrabold tracking-[.12em] uppercase">Our Story</p>
                    <h2 class="mb-4 font-(family-name:--standard-heading-fonts) text-[length:clamp(2.1rem,3.25vw,3rem)] leading-[1.12] font-medium tracking-[-.025em] text-(--standard-royal-purple) text-balance md:mb-6"><x-two-tone text="Your Trusted Partners in UAE" /></h2>
                    <p class="mb-6 font-(family-name:--standard-subheading-fonts) text-[length:clamp(1.25rem,1.8vw,1.55rem)] leading-normal">From setup to compliance, we ensure your business foundation is solid.</p>
                    <p class="max-w-[62ch] text-base leading-[1.75] wrap-break-word">Our team of experts navigates the complexities of government regulations so you can focus on what matters most: growing your business.</p>
                    <p class="mt-4 max-w-[62ch] text-base leading-[1.75] wrap-break-word">We pride ourselves on accuracy, speed, and 100% data privacy.</p>
                    <!-- Founders -->
                    <div class="mt-8 grid grid-cols-1 gap-6 sm:grid-cols-2">
                        <div>
                            <p class="font-(family-name:--standard-subheading-fonts) text-[1.3rem] leading-[1.35]">Muslih Khan</p>
                            <p class="mt-2 text-[.76rem] leading-normal font-semibold">Founder &amp; Chairman</p>
                        </div>
                        <div>
                            <p class="font-(family-name:--standard-subheading-fonts) text-[1.3rem] leading-[1.35]">Shafeeq Vellan</p>
                            <p class="mt-2 text-[.76rem] leading-normal font-semibold">Founder &amp; CEO</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="bg-white py-16 md:py-18 lg:py-24" aria-label="Vision and mission">
            <div class="mx-auto w-full max-w-[1384px] px-[clamp(24px,5.5556vw,80px)]">
                <div class="grid grid-cols-1 gap-8 md:gap-10 lg:gap-16">
                    <article data-reveal class="grid min-w-0 grid-cols-1 items-start gap-4 translate-y-2.5 transition-transform duration-700 ease-[ease] data-revealed:translate-none motion-reduce:translate-none motion-reduce:transition-none md:gap-6 lg:grid-cols-2 lg:gap-x-[clamp(24px,4.4444vw,64px)]">
                        <div class="min-w-0 lg:col-start-1 lg:row-start-1"><h2 class="font-(family-name:--standard-heading-fonts) text-[length:clamp(2.1rem,3.25vw,3rem)] leading-[1.12] font-medium tracking-[-.025em] text-(--standard-royal-purple)"><x-two-tone text="Our Vision" /></h2></div>
                        <p class="w-full min-w-0 max-w-[62ch] text-base leading-[1.75] wrap-break-word lg:col-start-2 lg:row-start-2">To become the most trusted and preferred typing service provider in UAE, recognized for excellence and innovation. We envision a future where businesses can focus on growth while we handle all their documentation and compliance needs seamlessly.</p>
                    </article>
                    <article data-reveal class="grid min-w-0 grid-cols-1 items-start gap-4 translate-y-2.5 transition-transform duration-700 ease-[ease] data-revealed:translate-none motion-reduce:translate-none motion-reduce:transition-none md:gap-6 lg:grid-cols-2 lg:gap-x-[clamp(24px,4.4444vw,64px)]">
                        <div class="min-w-0 lg:col-start-2 lg:row-start-1"><h2 class="font-(family-name:--standard-heading-fonts) text-[length:clamp(2.1rem,3.25vw,3rem)] leading-[1.12] font-medium tracking-[-.025em] text-(--standard-royal-purple)"><x-two-tone text="Our Mission" /></h2></div>
                        <p class="w-full min-w-0 max-w-[62ch] text-base leading-[1.75] wrap-break-word lg:col-start-1 lg:row-start-2">To simplify complex government processes and provide exceptional typing services that help businesses and individuals thrive in UAE. We are committed to delivering accurate, fast, and reliable solutions while maintaining the highest standards of data privacy and customer service.</p>
                    </article>
                </div>
            </div>
        </section>

        <section class="bg-(--standard-light-background) py-16 md:py-18 lg:py-24">
            <div data-reveal class="mx-auto w-full max-w-[1384px] px-[clamp(24px,5.5556vw,80px)] grid grid-cols-1 items-center gap-8 translate-y-2.5 transition-transform duration-700 ease-[ease] data-revealed:translate-none motion-reduce:translate-none motion-reduce:transition-none md:gap-10 lg:grid-cols-2 lg:gap-x-[clamp(24px,4.4444vw,64px)] lg:gap-y-12">
                <h2 class="font-(family-name:--standard-heading-fonts) text-[length:clamp(2.2rem,4.2vw,3.75rem)] leading-[1.12] font-medium tracking-[-.025em] text-(--standard-royal-purple)"><x-two-tone text="Ready to Work With Us?" /></h2>
                <div>
                    <p class="mb-6 max-w-[48ch] text-base leading-[1.75]">Let&rsquo;s discuss how we can help you with your business and documentation needs.</p>
                    <x-start-button href="{{ route('contact') }}">Contact Us Today</x-start-button>
                </div>
            </div>
        </section>
    </main>

    @push('scripts')
        <script>
            /* Animated stat counters */
            const animateCounter = (counter) => {
                const target = Number(counter.dataset.target);
                const duration = 1400;
                let startTime = null;

                const step = (time) => {
                    if (startTime === null) {
                        startTime = time;
                    }

                    const progress = Math.min((time - startTime) / duration, 1);
                    const easedProgress = 1 - Math.pow(1 - progress, 3);

                    counter.textContent = Math.round(target * easedProgress);

                    if (progress < 1) {
                        requestAnimationFrame(step);
                    }
                };

                requestAnimationFrame(step);
            };

            const counterObserver = new IntersectionObserver((entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        counterObserver.unobserve(entry.target);
                        animateCounter(entry.target);
                    }
                });
            }, { threshold: 0.5 });

            document.querySelectorAll('[data-target]').forEach((counter) => {
                counterObserver.observe(counter);
            });

            /* Project filter */
            const filterButtons = document.querySelectorAll('[data-filter]');
            const projectCards = document.querySelectorAll('#projectGrid [data-type]');
            const noProjects = document.getElementById('noProjects');

            const filterProjects = (filter) => {
                let visibleCount = 0;

                filterButtons.forEach((button) => {
                    button.toggleAttribute('data-active', button.dataset.filter === filter);
                });

                projectCards.forEach((card) => {
                    const isVisible = filter === 'all' || card.dataset.type === filter;

                    card.hidden = !isVisible;

                    if (isVisible) {
                        visibleCount++;
                    }
                });

                noProjects.classList.toggle('hidden', visibleCount > 0);
            };

            filterButtons.forEach((button) => {
                button.addEventListener('click', () => {
                    filterProjects(button.dataset.filter);
                });
            });

            /* FAQ accordion (one open at a time) */
            const faqButtons = document.querySelectorAll('#faqList button');

            const toggleFaq = (button) => {
                const wasOpen = button.getAttribute('aria-expanded') === 'true';

                faqButtons.forEach((faqButton) => {
                    faqButton.setAttribute('aria-expanded', 'false');
                });

                button.setAttribute('aria-expanded', String(!wasOpen));
            };

            faqButtons.forEach((button) => {
                button.addEventListener('click', () => {
                    toggleFaq(button);
                });
            });

            /*
            * About page view: the About menu item opens the separate About page
            * in place of the landing sections, keeping the same navigation.
            */
            const landingPage = document.getElementById('landingPage');
            const aboutPage = document.getElementById('aboutPage');
            const landingTitle = document.title;

            const showAboutPage = (isOpen) => {
                landingPage.hidden = isOpen;
                aboutPage.hidden = !isOpen;
                document.body.toggleAttribute('data-about-open', isOpen);

                if (isOpen) {
                    document.title = 'About Us - Docs&Biz | Typing Services in UAE, UAE';
                    setActiveNav('about');
                    window.scrollTo(0, 0);
                    requestAnimationFrame(resetNavIndicator);
                } else {
                    document.title = landingTitle;
                    onScroll();
                }
            };

            const syncAboutPage = () => {
                showAboutPage(window.location.hash === '#about');
            };

            navLinks.forEach((link) => {
                link.addEventListener('click', (event) => {
                    if (link.dataset.nav === 'about') {
                        event.preventDefault();
                        history.pushState(null, '', '#about');
                        showAboutPage(true);
                    } else if (document.body.hasAttribute('data-about-open')) {
                        showAboutPage(false);
                    }
                });
            });

            window.addEventListener('hashchange', syncAboutPage);

            syncAboutPage();
        </script>
    @endpush
</x-layout>
