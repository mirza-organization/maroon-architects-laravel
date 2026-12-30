@php
    /* The About page repeats some of these figures: update both together. */
    $stats = [
        ['value' => 7, 'suffix' => '', 'label' => 'YEARS IN PRACTICE'],
        ['value' => 100, 'suffix' => '+', 'label' => 'PROJECTS DELIVERED'],
        ['value' => 95, 'suffix' => '%', 'label' => 'REPEAT & REFERRAL CLIENTS'],
        ['value' => 6, 'suffix' => '', 'label' => 'CITIES'],
    ];

    /* 'display_height' balances the logos visually; 'width' and 'height' are the real image size. */
    $clientLogos = [
        [
            'name' => 'House of Chicken',
            'image' => 'images/clients/house-of-chicken.webp',
            'width' => 420,
            'height' => 192,
            'display_height' => '42px',
        ],
        [
            'name' => 'Rehaish',
            'image' => 'images/clients/rehaish.webp',
            'width' => 209,
            'height' => 200,
            'display_height' => '38px',
        ],
        [
            'name' => 'Power Planning and Monitoring Company (PPMC)',
            'image' => 'images/clients/ppmc.webp',
            'width' => 228,
            'height' => 200,
            'display_height' => '42px',
        ],
        [
            'name' => 'Black and gold client brand mark',
            'image' => 'images/clients/black-gold-brand-mark.webp',
            'width' => 218,
            'height' => 200,
            'display_height' => '38px',
        ],
    ];

    /* Filter value => button label. A project whose 'filter' is not listed here only shows under "All". */
    $projectFilters = [
        'all' => 'All',
        'Houses' => 'Houses',
        'Commercial' => 'Commercial',
        'InProgress' => 'InProgress',
        'Upcoming' => 'Upcoming',
    ];

    $projects = [
        [
            'name' => 'Folds',
            'year' => 2022,
            'filter' => 'Commercial',
            'type_of_work' => 'Commercial',
            'location' => 'DHA 2, Islamabad',
            'description' =>
                'A commercial building shaped by folded planes and deep shade, giving the street a bold, sculptural presence.',
            'image' => 'images/projects/folds.webp',
            'image_alt' => 'Folds — commercial building by Maroon Architects in DHA 2, Islamabad',
        ],
        [
            'name' => 'Yad 38',
            'year' => 2022,
            'filter' => 'Commercial',
            'type_of_work' => 'Commercial',
            'location' => 'Gulberg Greens, Islamabad',
            'description' =>
                'A contemporary commercial project planned around a clear frontage, flexible floors and everyday ease for visitors and tenants.',
            'image' => 'images/projects/yad-38.webp',
            'image_alt' => 'Yad 38 — commercial project by Maroon Architects in Gulberg Greens, Islamabad',
            'image_position' => '70% 20%',
            'image_scale' => 'scale-110',
        ],
        [
            'name' => 'Sanctuary',
            'year' => 2022,
            'filter' => 'Houses',
            'type_of_work' => 'Residential',
            'location' => 'Naval Farms, Islamabad',
            'description' =>
                'A calm family home designed as a private retreat, with generous light and a quiet connection to its landscape.',
            'image' => 'images/projects/sanctuary.webp',
            'image_alt' => 'Sanctuary — residential home by Maroon Architects in Naval Farms, Islamabad',
        ],
        [
            'name' => 'Curve',
            'year' => 2022,
            'filter' => 'Houses',
            'type_of_work' => 'Residential',
            'location' => 'Garden City, Islamabad',
            'description' =>
                'A residence softened by curved forms, balancing privacy, daylight and a gentle sense of movement.',
            'image' => 'images/projects/curve.webp',
            'image_alt' => 'Curve — residential home by Maroon Architects in Garden City, Islamabad',
            'image_position' => '30% 60%',
        ],
        [
            'name' => "Mahar's Manzil",
            'year' => 2022,
            'filter' => 'Houses',
            'type_of_work' => 'Residential',
            'location' => 'Garden City, Islamabad',
            'description' =>
                'A warm residential interior where crafted details and layered materials create a sense of occasion at home.',
            'image' => 'images/projects/mahars-manzil.webp',
            'image_alt' => "Mahar's Manzil — residential interior by Maroon Architects in Garden City, Islamabad",
        ],
        [
            'name' => 'Q&B Head Office',
            'year' => 2022,
            'filter' => 'Industrial',
            'type_of_work' => 'Industrial',
            'location' => 'Rashakai, KPK',
            'description' =>
                'A head office and industrial workplace planned for clarity, durability and efficient day-to-day operations.',
            'image' => 'images/projects/qb-head-office.webp',
            'image_alt' => 'Q and B Head Office — industrial project by Maroon Architects in Rashakai, KPK',
            'image_position' => '20% 80%',
            'image_scale' => 'scale-125',
        ],
    ];

    $services = [
        [
            'name' => 'Architecture',
            'description' =>
                'Houses and commercial buildings, shaped by their site, their light and the people who use them.',
            'image' => 'images/services/architecture.gif',
            'image_alt' => 'Architecture sketch animation',
        ],
        [
            'name' => 'Interiors',
            'description' =>
                'Homes, offices and restaurants, designed down to the light, the joinery and the last material.',
            'image' => 'images/services/interiors.gif',
            'image_alt' => 'Interiors sketch animation',
        ],
        [
            'name' => 'Construction',
            'description' => 'We build what we draw. One team takes the project from drawing board to handover.',
            'image' => 'images/services/construction.gif',
            'image_alt' => 'Construction timelapse sketch animation',
        ],
    ];

    $faqs = [
        [
            'question' => 'How much does it cost to hire Maroon Architects?',
            'answer' =>
                'Fees are priced per project, based on its area, scope and complexity — there is no single flat rate. After a short conversation about your plot, programme and budget, we give you a clear written fee proposal before any work begins, so there are no surprises later.',
        ],
        [
            'question' => 'How long does the design process take?',
            'answer' =>
                'It depends on the size and type of project. A home typically moves from first concept to construction drawings over a few months, including your review rounds at each stage. We agree a stage-by-stage timeline with you at the start and keep you updated as each drawing set is issued.',
        ],
        [
            'question' => 'Which cities do you work in?',
            'answer' =>
                'We are based in Islamabad and have delivered 100+ projects across 6 cities in 7 years in practice, including work in DHA, Gulberg Greens, Naval Farms and Garden City in Islamabad, and Rashakai in KPK. If your project is elsewhere, ask us — we regularly travel for the right commission.',
        ],
        [
            'question' => 'Can I hire you for interior design only?',
            'answer' =>
                'Yes. We take interior-only commissions for homes, offices, restaurants and hotels. Interiors are conceived as one continuous idea — materials, light and detailing — whether or not we designed the building itself.',
        ],
        [
            'question' => 'What information do you need to start my project?',
            'answer' =>
                'To begin we need your plot or property details (size and location), what you want to build or renovate, your approximate budget, and any references you love. Send these on WhatsApp and we will reply with next steps and a fee proposal.',
        ],
        [
            'question' => 'Do you help during construction?',
            'answer' =>
                'Yes. Our architecture service runs from feasibility through construction administration, so we stay involved while your project is built — answering site queries, reviewing work against the drawings, and protecting the design intent until handover.',
        ],
    ];
@endphp

<x-marc-layout pageTitle="Architecture & Interior Design Studio in Islamabad"
    description="Maroon Architects is an architecture and interior design studio in Islamabad with 7+ years in practice. Homes, commercial buildings, hospitality and interiors — Every detail, as you dreamt it.">

    <main>
        <!-- ============ HERO ============ -->
        <section id="home"
            class="relative flex min-h-svh items-end overflow-hidden bg-black text-white max-md:scroll-mt-21 max-md:items-center">
            <img src="images/hero-modern-glass-building.webp"
                alt="Modern building with a sloping glass facade and white tiled, cantilevered volumes against a pale sky"
                class="absolute inset-0 size-full object-cover max-md:object-[center_56%]" fetchpriority="high" />
            <div class="absolute inset-0 bg-linear-to-t from-black/85 via-black/35 to-black/45" aria-hidden="true"></div>
            <div
                class="relative mx-auto w-full max-w-346 px-6 pb-[max(40px,calc(env(safe-area-inset-bottom,0px)+24px))] pt-[max(88px,calc(env(safe-area-inset-top,0px)+72px))] text-left max-md:[@media(max-height:440px)]:pb-7 max-md:[@media(max-height:440px)]:pt-20 md:px-16 md:pb-20 md:pt-36 xl:px-20">
                <p
                    class="mb-5 text-[11px] font-bold tracking-[0.38em] text-white/80 max-md:mb-4 max-md:max-w-[34ch] max-md:text-[12px] max-md:leading-[1.6] max-md:tracking-[.18em]">
                    ARCHITECTURE & INTERIOR DESIGN — ISLAMABAD
                </p>
                <h1
                    class="max-w-232 font-display text-[clamp(36px,11.2vw,52px)] font-medium leading-[1.1] tracking-tight md:text-[3.75rem] md:leading-[1.05] md:tracking-[-.02em] lg:text-[84px]">
                    Every space,<br />leaves a mark.
                </h1>
                <p class="mt-5 max-w-[34ch] text-[17px] leading-[1.55] text-white/85 md:mt-6 md:max-w-xl md:text-lg/7">
                    Architecture & interiors, detailed for homeowners and the builders
                    who bring them to life.
                </p>
                <div class="mt-8 flex flex-col items-start gap-4 md:mt-9 md:flex-row md:items-center">
                    <a href="{{ config('sitedetails.whatsapp_url') }}?text=Assalamualaikum%20Maroon%20Architects%2C%20I%27d%20like%20to%20start%20my%20project.%20Here%20are%20my%20details%3A"
                        target="_blank" rel="noopener"
                        class="group/start inline-flex min-h-9 items-center gap-3.5 whitespace-nowrap rounded-full border border-white bg-white py-1.75 pl-5 pr-1.75 text-[15px] font-medium leading-none tracking-[-.01em] text-black shadow-[0_8px_24px_rgba(0,0,0,.22)] [transition:background-color_.25s_ease,color_.25s_ease,border-color_.25s_ease,box-shadow_.3s_ease,translate_.3s_ease] hover:shadow-[0_14px_36px_rgba(0,0,0,.35)] focus-visible:outline-2 focus-visible:outline-offset-[3px] focus-visible:outline-white motion-reduce:transition-none max-md:min-h-14 max-md:max-w-full max-md:gap-4 max-md:py-2 max-md:pl-6 max-md:pr-2 max-md:text-[17px]">
                        <span>Start Your Project</span>
                        <span
                            class="grid size-8 shrink-0 place-items-center rounded-full bg-black max-md:size-10 text-white transition-colors duration-250 ease-[ease] group-hover/start:bg-[#4d0e12] group-focus-visible/start:bg-[#4d0e12]"
                            aria-hidden="true"><svg
                                class="size-3.75 max-md:size-4.5 transition-transform duration-300 ease-[ease] group-hover/start:translate-x-0.5 group-hover/start:-translate-y-0.5 motion-reduce:transition-none motion-reduce:group-hover/start:translate-none"
                                width="18" height="18" viewBox="0 0 24 24" fill="none">
                                <path d="M7 17L17 7M9 7h8v8" stroke="currentColor" stroke-width="2.2"
                                    stroke-linecap="round" stroke-linejoin="round" />
                            </svg></span>
                    </a>
                    <a href="#projects"
                        class="inline-block min-h-9 py-3 text-sm font-semibold text-white/90 underline decoration-white/40 underline-offset-8 hover:decoration-white">
                        See our projects
                    </a>
                </div>
            </div>
        </section>

        <!-- ============ STATS ============ -->
        <section aria-label="Maroon Architects in numbers" class="border-b border-black/15">
            <div class="mx-auto grid max-w-346 grid-cols-2 px-6 md:px-16 lg:grid-cols-4 xl:px-20">
                @foreach ($stats as $stat)
                    <div @class([
                        'reveal translate-y-2.5 transition-transform duration-700 ease-[ease] [&.in]:translate-none motion-reduce:translate-none motion-reduce:transition-none border-black/10 px-6 py-10 text-center sm:py-14',
                        'border-r' => $loop->odd,
                        'lg:border-r' => $loop->iteration === 2,
                        'border-t lg:border-t-0' => $loop->iteration > 2,
                    ])>
                        <p class="font-serif text-4xl">
                            <span class="counter" data-target="{{ $stat['value'] }}">{{ $stat['value'] }}</span>{{ $stat['suffix'] }}
                        </p>
                        <p class="mt-2 text-[11px] font-bold tracking-[0.22em] text-[#5c5c5c]">
                            {{ $stat['label'] }}
                        </p>
                    </div>
                @endforeach
            </div>
        </section>

        <!-- ============ CLIENT LOGOS ============ -->
        <section aria-label="Our leading clients" class="border-b border-black/15">
            <div class="mx-auto px-5 py-11 sm:px-8 lg:px-12">
                <h2
                    class="reveal translate-y-2.5 transition-transform duration-700 ease-[ease] [&.in]:translate-none motion-reduce:translate-none motion-reduce:transition-none text-center text-[11px] font-bold tracking-[0.38em] text-neutral-500">
                    OUR LEADING CLIENTS
                </h2>
                <div class="client-logo-grid reveal translate-y-2.5 transition-transform duration-700 ease-[ease] [&.in]:translate-none motion-reduce:translate-none motion-reduce:transition-none mx-auto grid max-w-306 grid-cols-4 items-center gap-x-3 gap-y-2 py-3 max-sm:[&>.logo-slot:last-child:nth-child(odd)]:col-[2/span_2] sm:max-w-155 sm:gap-x-4 sm:py-6 lg:max-w-270 lg:gap-x-3 lg:gap-y-0 lg:py-8"
                    style="margin-top: 1.5rem">
                    @foreach ($clientLogos as $clientLogo)
                        <div class="logo-slot relative col-span-2 h-17 min-w-0 overflow-hidden sm:h-21 lg:col-span-1">
                            <div
                                class="client-logo active group/logo pointer-events-none absolute inset-0 flex translate-y-2.5 items-center justify-center opacity-0 transition-[opacity,translate] duration-600 ease-[ease] motion-reduce:translate-none motion-reduce:transition-none [&.active]:pointer-events-auto [&.active]:translate-y-0 [&.active]:opacity-100 [&.leaving]:-translate-y-2.5 [&.leaving]:opacity-0 [&.resetting]:transition-none">
                                <span
                                    class="inline-flex w-full min-w-0 items-center justify-center px-2 opacity-[.72] grayscale transition-[filter,opacity] duration-200 ease-[ease-out] group-[.active:hover]/logo:opacity-100 group-[.active:hover]/logo:grayscale-0 motion-reduce:transition-none"
                                    style="--logo-height: {{ $clientLogo['display_height'] }}">
                                    <img class="h-[calc(var(--logo-height,36px)*var(--logo-scale))] max-h-full w-auto object-contain"
                                        src="{{ asset($clientLogo['image']) }}" alt="{{ $clientLogo['name'] }}"
                                        width="{{ $clientLogo['width'] }}" height="{{ $clientLogo['height'] }}" decoding="async" loading="lazy" />
                                </span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- ============ PROJECTS ============ -->
        <section id="projects"
            class="mx-auto max-w-346 scroll-mt-20 px-6 py-20 max-md:scroll-mt-21 sm:py-28 md:px-16 xl:px-20">
            <div
                class="reveal translate-y-2.5 transition-transform duration-700 ease-[ease] [&.in]:translate-none motion-reduce:translate-none motion-reduce:transition-none flex flex-wrap items-start justify-between gap-6">
                <div>
                    <h2 class="text-[11px] font-bold tracking-[0.38em] text-neutral-500">
                        PROJECTS
                    </h2>
                    <h3
                        class="mt-4 text-4xl/tight sm:text-5xl lg:text-6xl font-display font-medium tracking-[-.015em] [&_b]:font-bold [&_em]:not-italic [&_em]:font-medium">
                        <b>Selected works,</b><br class="hidden sm:block" />
                        <i>drawn to detail.</i>
                    </h3>
                </div>
                <div class="max-w-md md:pt-[2.55rem]">
                    <p class="leading-relaxed text-neutral-600">
                        We don't hand you a house. We hand you the life you
                        pictured — drawn down to the last detail, and built to outlast
                        the dream.
                    </p>
                </div>
            </div>

            <div class="reveal translate-y-2.5 transition-transform duration-700 ease-[ease] [&.in]:translate-none motion-reduce:translate-none motion-reduce:transition-none mt-10 flex flex-wrap gap-2"
                role="group" aria-label="Filter projects">
                @foreach ($projectFilters as $filter => $label)
                    <button
                        class="filter-btn cursor-pointer min-h-9 rounded-full border border-black/25 px-5 py-2.5 text-sm font-semibold transition-colors duration-250 ease-[ease] hover:border-[#4d0e12] hover:bg-[#4d0e12] hover:text-white [&.active]:border-[#4d0e12] [&.active]:bg-[#4d0e12] [&.active]:text-white {{ $loop->first ? 'active' : '' }}"
                        data-filter="{{ $filter }}">
                        {{ $label }}
                    </button>
                @endforeach
            </div>

            <!-- Project images are placeholders — replace with real project photography. -->
            <div id="projectGrid" class="mt-10 grid gap-x-8 gap-y-16 sm:grid-cols-2 lg:gap-x-12">
                @foreach ($projects as $project)
                    <article
                        class="project-card reveal translate-y-2.5 transition-transform duration-700 ease-[ease] [&.in]:translate-none motion-reduce:translate-none motion-reduce:transition-none group {{ $loop->even ? 'sm:mt-16' : '' }}"
                        data-type="{{ $project['filter'] }}">
                        <div class="mb-4 flex items-baseline justify-between gap-6">
                            <h3 class="font-serif text-2xl/snug">{{ $project['name'] }}</h3>
                            <p class="shrink-0 text-sm text-neutral-500">{{ $project['year'] }}</p>
                        </div>
                        <div class="overflow-hidden rounded-2xl bg-neutral-100">
                            <img src="{{ asset($project['image']) }}" alt="{{ $project['image_alt'] }}"
                                @isset($project['image_position']) style="object-position: {{ $project['image_position'] }}" @endisset
                                class="aspect-square w-full {{ $project['image_scale'] ?? '' }} object-cover transition-transform duration-800 ease-[cubic-bezier(.2,.6,.2,1)] group-hover:scale-105"
                                loading="lazy" />
                        </div>
                        <p class="mt-6 max-w-xl leading-relaxed text-neutral-600">
                            {{ $project['description'] }}
                        </p>
                        <dl class="mt-8 grid gap-y-7">
                            @foreach (['Location' => $project['location'], 'Type of work' => $project['type_of_work']] as $term => $detail)
                                <div class="flex items-baseline justify-between gap-x-4">
                                    <dt class="text-sm text-neutral-500">{{ $term }}:</dt>
                                    <dd class="text-right text-sm sm:text-base">{{ $detail }}</dd>
                                </div>
                            @endforeach
                        </dl>
                    </article>
                @endforeach
            </div>
            <p id="noProjects" class="hidden py-10 text-center text-neutral-500">
                No projects in this category yet.
            </p>
        </section>

        <!-- ============ SERVICES ============ -->
        <section id="services" class="scroll-mt-20 bg-(--standard-light-background) max-md:scroll-mt-21">
            <div class="mx-auto max-w-346 px-6 py-20 sm:py-28 md:px-16 xl:px-20">
                <div
                    class="reveal translate-y-2.5 transition-transform duration-700 ease-[ease] [&.in]:translate-none motion-reduce:translate-none motion-reduce:transition-none grid gap-8 lg:grid-cols-2 lg:items-end">
                    <div>
                        <h2 class="text-[11px] font-bold tracking-[0.38em] text-[#5c5c5c]">
                            SERVICES
                        </h2>
                        <h3
                            class="mt-4 text-4xl/tight sm:text-5xl lg:text-6xl font-display font-medium tracking-[-.015em] [&_b]:font-bold [&_em]:not-italic [&_em]:font-medium">
                            <b>One studio,</b><br /><i>from first sketch to finished building.</i>
                        </h3>
                    </div>
                    <p class="max-w-lg leading-relaxed text-neutral-600 lg:justify-self-end">
                        Maroon Architects is a studio of architects and designers who
                        treat every commission as a promise. We listen longer, draw
                        sharper — from the first sketch to the last detail on site.
                    </p>
                </div>

                <div
                    class="reveal translate-y-2.5 transition-transform duration-700 ease-[ease] [&.in]:translate-none motion-reduce:translate-none motion-reduce:transition-none mt-14 border-t border-black/15">
                    @foreach ($services as $service)
                        <div
                            class="group/svc grid gap-4 border-b border-black/15 px-6 py-7 transition-colors duration-300 ease-[ease] hover:bg-[#4d0e12] hover:text-white active:bg-[#4d0e12] active:text-white sm:grid-cols-[70px_1fr_320px] sm:items-center sm:gap-8 sm:px-8">
                            <span
                                class="text-sm font-bold text-[#6b6b6b] group-hover/svc:text-white/45 group-active/svc:text-white/45">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                            <div>
                                <h3 class="font-serif text-2xl sm:text-3xl">{{ $service['name'] }}</h3>
                                <p
                                    class="mt-3 max-w-md leading-relaxed text-neutral-600 group-hover/svc:text-white/72 group-active/svc:text-white/72">
                                    {{ $service['description'] }}
                                </p>
                            </div>
                            <img src="{{ asset($service['image']) }}" alt="{{ $service['image_alt'] }}" width="800"
                                height="800" loading="lazy" decoding="async"
                                class="aspect-square w-full max-w-80 justify-self-start object-contain transition duration-300 group-hover/svc:brightness-0 group-hover/svc:invert group-active/svc:brightness-0 group-active/svc:invert sm:justify-self-end" />
                        </div>
                    @endforeach
                </div>

                <div
                    class="reveal translate-y-2.5 transition-transform duration-700 ease-[ease] [&.in]:translate-none motion-reduce:translate-none motion-reduce:transition-none mt-12 flex flex-col items-start justify-between gap-5 rounded-2xl bg-(--standard-black) p-8 text-white sm:flex-row sm:items-center sm:p-10">
                    <div>
                        <h3 class="font-serif text-2xl sm:text-3xl">
                            Already have a contractor?
                        </h3>
                        <p class="mt-2 text-white/70">
                            We design, draw and supervise while they build.
                        </p>
                    </div>
                    <a href="{{ config('sitedetails.whatsapp_url') }}?text=Assalamualaikum%20Maroon%20Architects%2C%20I%27m%20interested%20in%20your%20architecture%20%2F%20interior%20design%20services."
                        target="_blank" rel="noopener"
                        class="min-h-9 shrink-0 rounded-full border border-white bg-black px-7 py-3.5 text-sm font-bold text-white transition hover:border-[#4d0e12] hover:bg-[#4d0e12]">Chat
                        on WhatsApp</a>
                </div>
            </div>
        </section>

        <!-- ============ FAQ ============ -->
        <section id="faqs" class="border-t border-black/10 max-md:scroll-mt-21">
            <div
                class="mx-auto grid max-w-346 gap-10 px-6 py-20 sm:py-28 md:px-16 lg:grid-cols-[1fr_1.6fr] lg:gap-20 xl:px-20">
                <div
                    class="reveal translate-y-2.5 transition-transform duration-700 ease-[ease] [&.in]:translate-none motion-reduce:translate-none motion-reduce:transition-none">
                    <h2 class="text-[11px] font-bold tracking-[0.38em] text-[#5c5c5c]">
                        FAQs
                    </h2>
                    <h3
                        class="mt-4 text-4xl/tight sm:text-5xl font-display font-medium tracking-[-.015em] [&_b]:font-bold [&_em]:not-italic [&_em]:font-medium">
                        <b>Questions,</b><br /><i>answered straight.</i>
                    </h3>
                    <p class="mt-5 max-w-sm leading-relaxed text-neutral-600">
                        Anything else on your mind? Ask us directly — no obligation, no
                        sales script.
                    </p>
                    <a href="{{ config('sitedetails.whatsapp_url') }}?text=Assalamualaikum%20Maroon%20Architects%2C%20I%20have%20a%20question%20about%20my%20project."
                        target="_blank" rel="noopener"
                        class="mt-7 inline-flex min-h-9 items-center gap-2 rounded-full bg-black px-7 py-3.5 text-sm font-bold text-white transition hover:bg-[#4d0e12]">Ask
                        on WhatsApp</a>
                </div>
                <div class="reveal translate-y-2.5 transition-transform duration-700 ease-[ease] [&.in]:translate-none motion-reduce:translate-none motion-reduce:transition-none"
                    id="faqList">
                    @foreach ($faqs as $faq)
                        <div class="faq-item group/faq {{ $loop->last ? '' : 'border-b border-black/15' }}">
                            <button
                                class="faq-btn cursor-pointer flex min-h-9 w-full items-center justify-between gap-6 px-4 py-6 text-left transition-colors duration-250 ease-[ease] hover:bg-[#4d0e12] hover:text-white"
                                aria-expanded="false">
                                <span class="font-serif text-lg sm:text-xl">{{ $faq['question'] }}</span>
                                <span
                                    class="shrink-0 text-2xl font-light leading-none transition-transform duration-350 ease-[ease] group-[.open]/faq:rotate-45"
                                    aria-hidden="true">+</span>
                            </button>
                            <div class="faq-body max-h-0 overflow-hidden transition-[max-height] duration-450 ease-[ease]">
                                <p class="max-w-2xl px-4 pb-7 leading-relaxed text-neutral-600">
                                    {{ $faq['answer'] }}
                                </p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- ============ FINAL CTA ============ -->
        <x-ready-to-start-section />
    </main>

    @push('scripts')
        <script>
            /* Animated stat counters */
            const counterDuration = 1400;

            const animateCounter = (counter) => {
                const target = Number(counter.dataset.target);
                let startTime = null;

                const updateCounter = (currentTime) => {
                    if (startTime === null) {
                        startTime = currentTime;
                    }

                    const progress = Math.min((currentTime - startTime) / counterDuration, 1);
                    const easedProgress = 1 - Math.pow(1 - progress, 3);
                    counter.textContent = Math.round(target * easedProgress);

                    if (progress < 1) {
                        requestAnimationFrame(updateCounter);
                    }
                };

                requestAnimationFrame(updateCounter);
            };

            const startVisibleCounters = (entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        counterObserver.unobserve(entry.target);
                        animateCounter(entry.target);
                    }
                });
            };

            const counterObserver = new IntersectionObserver(startVisibleCounters, {
                threshold: 0.5
            });

            document.querySelectorAll(".counter").forEach((counter) => {
                counterObserver.observe(counter);
            });

            /* Project filter */
            const filterButtons = document.querySelectorAll(".filter-btn");
            const projectCards = document.querySelectorAll(".project-card");
            const noProjectsMessage = document.getElementById("noProjects");

            const filterProjects = (selectedButton) => {
                const selectedType = selectedButton.dataset.filter;
                let visibleCount = 0;

                filterButtons.forEach((button) => {
                    button.classList.toggle("active", button === selectedButton);
                });

                projectCards.forEach((card) => {
                    const isVisible = selectedType === "all" || card.dataset.type === selectedType;
                    card.style.display = isVisible ? "" : "none";

                    if (isVisible) {
                        visibleCount++;
                    }
                });

                noProjectsMessage.classList.toggle("hidden", visibleCount > 0);
            };

            filterButtons.forEach((button) => {
                button.addEventListener("click", () => filterProjects(button));
            });

            /* FAQ accordion (one open at a time) */
            const faqItems = document.querySelectorAll(".faq-item");

            const closeFaq = (item) => {
                item.classList.remove("open");
                item.querySelector(".faq-body").style.maxHeight = "0px";
                item.querySelector(".faq-btn").setAttribute("aria-expanded", "false");
            };

            const openFaq = (item) => {
                const body = item.querySelector(".faq-body");
                item.classList.add("open");
                body.style.maxHeight = `${body.scrollHeight}px`;
                item.querySelector(".faq-btn").setAttribute("aria-expanded", "true");
            };

            const toggleFaq = (item) => {
                const wasOpen = item.classList.contains("open");
                document.querySelectorAll(".faq-item.open").forEach(closeFaq);

                if (!wasOpen) {
                    openFaq(item);
                }
            };

            faqItems.forEach((item) => {
                item.querySelector(".faq-btn").addEventListener("click", () => toggleFaq(item));
            });

            /* Rotate additional client logos if supplied; otherwise retain the visible unique logos. */
            const motionPreference = window.matchMedia("(prefers-reduced-motion: reduce)");
            const logoSlots = document.querySelectorAll(".client-logo-grid .logo-slot");
            const logoTimers = new Set();

            const scheduleLogoChange = (callback, delay) => {
                const timer = setTimeout(() => {
                    logoTimers.delete(timer);
                    callback();
                }, delay);

                logoTimers.add(timer);
            };

            const stopLogoRotation = () => {
                logoTimers.forEach((timer) => clearTimeout(timer));
                logoTimers.clear();
            };

            const showFirstLogo = (logos) => {
                logos.forEach((logo, logoIndex) => {
                    logo.classList.remove("leaving", "resetting");
                    logo.classList.toggle("active", logoIndex === 0);
                    logo.setAttribute("aria-hidden", String(logoIndex !== 0));
                });
            };

            const rotateSlotLogos = (logos, slotIndex) => {
                let currentIndex = 0;

                const showNextLogo = () => {
                    const outgoingLogo = logos[currentIndex];
                    currentIndex = (currentIndex + 1) % logos.length;
                    const incomingLogo = logos[currentIndex];

                    outgoingLogo.classList.remove("active");
                    outgoingLogo.classList.add("leaving");
                    outgoingLogo.setAttribute("aria-hidden", "true");

                    incomingLogo.classList.remove("leaving", "resetting");
                    incomingLogo.classList.add("active");
                    incomingLogo.setAttribute("aria-hidden", "false");

                    scheduleLogoChange(() => {
                        outgoingLogo.classList.add("resetting");
                        outgoingLogo.classList.remove("leaving");
                    }, 600);

                    scheduleLogoChange(showNextLogo, 4000);
                };

                scheduleLogoChange(showNextLogo, 4000 + slotIndex * 350);
            };

            const startLogoRotation = () => {
                stopLogoRotation();

                logoSlots.forEach((slot, slotIndex) => {
                    const logos = slot.querySelectorAll(".client-logo");
                    showFirstLogo(logos);

                    if (!motionPreference.matches && logos.length > 1) {
                        rotateSlotLogos(logos, slotIndex);
                    }
                });
            };

            startLogoRotation();
            motionPreference.addEventListener("change", startLogoRotation);
        </script>
    @endpush
</x-marc-layout>
