<x-marc-layout title="Maroon Architects - Architecture & Interior Design Studio in Islamabad"
    description="Maroon Architects is an architecture and interior design studio in Islamabad with 7 years in practice and 100+ projects delivered across 6 cities. Homes, commercial buildings, hospitality and interiors — every detail, as you dreamt it.">
<!--
  MAROON ARCHITECTS — WEBSITE REDESIGN (HTML + Tailwind, single file)
  ===================================================================
  BEFORE GOING LIVE, REPLACE:
  1. Dummy WhatsApp number 923000000000 (search & replace) with the real number.
  2. Client logos in "Our Leading Clients" supplied by the website owner —
     gray by default, original colour on hover.
  3. Project images (assets/*.jpg are placeholders) with real project photography.
  4. Social media href="#" links in the footer with real LinkedIn / YouTube /
     Instagram / Facebook URLs.

  CLIENT UPDATE (22 Dec 2026):
  - Navigation: Home / Projects / Services / About / Blogs. "Team" was
    replaced by "Blogs" in the navigation, and the Team section was
    removed from the page as well.
  - About (after Services) and Blogs are in the menu bar only for now;
    there are no About/Blogs sections on the page yet.
  - Main headings (hero, Selected works, What we do, Questions and the
    final CTA) use Cabinet Grotesk in normal sentence case, not full
    capitals; the first line is bold and the second line is italic.
  - Practice duration updated from 10 to 7 years everywhere.
  - All buttons hover maroon (#4d0e12), including Contact Now in the nav.
    Exception: Start Your Project stays white on hover; only its arrow
    circle turns maroon.
  - Navigation hover is animated: one maroon pill glides between menu
    items with a spring ease and returns to the active item, labels roll
    upward, other items dim slightly, and Contact Now fills upward.
  - Projects grid follows the reference mockup: building name above the
    picture, larger square picture container, short description, then
    Location / Type of work rows with no borders. The staggered
    one-up-one-down grid alignment is unchanged. Project descriptions
    are drafted from each project's name, type and location and should
    be replaced with the client's exact wording when available. The
    year beside each name (no dot before it) is a dummy 2022 on every project until the
    client supplies the real years. Project names use the old serif
    font (Libre Caslon Text).
-->

    <div id="landingPage" class="[&[hidden]]:!hidden">
        <main>
            <!-- ============ HERO ============ -->
            <section id="home"
                class="relative flex min-h-[100svh] items-end overflow-hidden bg-black text-white max-md:scroll-mt-[84px] max-md:items-center">
                <!-- Hero image: stock photo used as a placeholder (not a Maroon
             Architects project). Replace with real project photography. -->
                <img src="assets/images/hero-modern-glass-building.webp"
                    alt="Modern building with a sloping glass facade and white tiled, cantilevered volumes against a pale sky"
                    class="absolute inset-0 h-full w-full object-cover max-md:object-[center_56%]"
                    fetchpriority="high" />
                <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/35 to-black/45"
                    aria-hidden="true"></div>
                <div
                    class="relative mx-auto w-full max-w-[1384px] px-6 pb-[max(40px,calc(env(safe-area-inset-bottom,0px)+24px))] pt-[max(88px,calc(env(safe-area-inset-top,0px)+72px))] text-left max-md:[@media(max-height:440px)]:pb-7 max-md:[@media(max-height:440px)]:pt-20 md:px-16 md:pb-20 md:pt-36 xl:px-20">
                    <p
                        class="mb-5 text-[11px] font-bold tracking-[0.38em] text-white/80 max-md:mb-4 max-md:max-w-[34ch] max-md:text-[12px] max-md:leading-[1.6] max-md:tracking-[.18em]">
                        ARCHITECTURE & INTERIOR DESIGN — ISLAMABAD
                    </p>
                    <h1
                        class="max-w-[58rem] font-display text-[length:clamp(36px,11.2vw,52px)] font-medium leading-[1.1] tracking-[-.025em] md:text-[3.75rem] md:leading-[1.05] md:tracking-[-.02em] lg:text-[84px]">
                        Every detail,<br />as you dreamt it.
                    </h1>
                    <p
                        class="mt-5 max-w-[34ch] text-[17px] leading-[1.55] text-white/85 md:mt-6 md:max-w-xl md:text-lg">
                        Architecture & interiors, detailed for homeowners and the builders
                        who bring them to life.
                    </p>
                    <div class="mt-8 flex flex-col items-start gap-4 md:mt-9 md:flex-row md:items-center">
                        <a href="https://wa.me/923000000000?text=Assalamualaikum%20Maroon%20Architects%2C%20I%27d%20like%20to%20start%20my%20project.%20Here%20are%20my%20details%3A"
                            target="_blank" rel="noopener"
                            class="group/start inline-flex min-h-9 items-center gap-3.5 whitespace-nowrap rounded-full border border-white bg-white py-[7px] pl-5 pr-[7px] text-[15px] font-medium leading-none tracking-[-.01em] text-black [box-shadow:0_8px_24px_rgba(0,0,0,.22)] [transition:background-color_.25s_ease,color_.25s_ease,border-color_.25s_ease,box-shadow_.3s_ease,transform_.3s_ease] hover:[box-shadow:0_14px_36px_rgba(0,0,0,.35)] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-[3px] focus-visible:outline-white motion-reduce:[transition:none] max-md:min-h-14 max-md:max-w-full max-md:gap-4 max-md:py-2 max-md:pl-6 max-md:pr-2 max-md:text-[17px]">
                            <span>Start Your Project</span>
                            <span
                                class="grid h-8 w-8 shrink-0 place-items-center rounded-full bg-black max-md:h-10 max-md:w-10 text-white [transition:background-color_.25s_ease,color_.25s_ease] group-hover/start:bg-[#4d0e12] group-focus-visible/start:bg-[#4d0e12]"
                                aria-hidden="true"><svg
                                    class="h-[15px] w-[15px] max-md:h-[18px] max-md:w-[18px] [transition:transform_.3s_ease] group-hover/start:translate-x-0.5 group-hover/start:-translate-y-0.5 motion-reduce:[transition:none] motion-reduce:group-hover/start:transform-none"
                                    width="18" height="18" viewBox="0 0 24 24" fill="none">
                                    <path d="M7 17L17 7M9 7h8v8" stroke="currentColor" stroke-width="2.2"
                                        stroke-linecap="round" stroke-linejoin="round" />
                                </svg></span>
                        </a>
                        <a href="#projects"
                            class="hidden min-h-9 py-3 text-sm font-semibold text-white/90 underline decoration-white/40 underline-offset-8 hover:decoration-white md:inline-block">See
                            selected works</a>
                    </div>
                </div>
            </section>

            <!-- ============ STATS ============ -->
            <section aria-label="Maroon Architects in numbers" class="border-b border-black/15">
                <div class="mx-auto grid max-w-[1384px] grid-cols-2 px-6 md:px-16 lg:grid-cols-4 xl:px-20">
                    <div
                        class="reveal translate-y-[10px] [transition:transform_.7s_ease] [&.in]:transform-none motion-reduce:transform-none motion-reduce:[transition:none] border-r border-black/10 px-6 py-10 text-center sm:py-14">
                        <p class="font-serif text-4xl">
                            <span class="counter" data-target="7">7</span>
                        </p>
                        <p class="mt-2 text-[11px] font-bold tracking-[0.22em] text-[#5c5c5c]">
                            YEARS IN PRACTICE
                        </p>
                    </div>
                    <div
                        class="reveal translate-y-[10px] [transition:transform_.7s_ease] [&.in]:transform-none motion-reduce:transform-none motion-reduce:[transition:none] px-6 py-10 text-center sm:py-14 lg:border-r lg:border-black/10">
                        <p class="font-serif text-4xl">
                            <span class="counter" data-target="100">100</span>+
                        </p>
                        <p class="mt-2 text-[11px] font-bold tracking-[0.22em] text-[#5c5c5c]">
                            PROJECTS DELIVERED
                        </p>
                    </div>
                    <div
                        class="reveal translate-y-[10px] [transition:transform_.7s_ease] [&.in]:transform-none motion-reduce:transform-none motion-reduce:[transition:none] border-r border-t border-black/10 px-6 py-10 text-center sm:py-14 lg:border-t-0">
                        <p class="font-serif text-4xl">
                            <span class="counter" data-target="95">95</span>%
                        </p>
                        <p class="mt-2 text-[11px] font-bold tracking-[0.22em] text-[#5c5c5c]">
                            REPEAT & REFERRAL CLIENTS
                        </p>
                    </div>
                    <div
                        class="reveal translate-y-[10px] [transition:transform_.7s_ease] [&.in]:transform-none motion-reduce:transform-none motion-reduce:[transition:none] border-t border-black/10 px-6 py-10 text-center sm:py-14 lg:border-t-0">
                        <p class="font-serif text-4xl">
                            <span class="counter" data-target="6">6</span>
                        </p>
                        <p class="mt-2 text-[11px] font-bold tracking-[0.22em] text-[#5c5c5c]">
                            CITIES
                        </p>
                    </div>
                </div>
            </section>

            <!-- ============ CLIENT LOGOS ============ -->
            <section aria-label="Our leading clients" class="border-b border-black/15">
                <div class="mx-auto px-5 py-11 sm:px-8 lg:px-12">
                    <h2
                        class="reveal translate-y-[10px] [transition:transform_.7s_ease] [&.in]:transform-none motion-reduce:transform-none motion-reduce:[transition:none] text-center text-[11px] font-bold tracking-[0.38em] text-neutral-500">
                        OUR LEADING CLIENTS
                    </h2>
                    <!-- Owner-supplied client logos. Add a second unique logo per slot
         only when more verified assets are available for rotation. -->
                    <div class="client-logo-grid reveal translate-y-[10px] [transition:transform_.7s_ease] [&.in]:transform-none motion-reduce:transform-none motion-reduce:[transition:none] mx-auto grid max-w-[1224px] grid-cols-4 items-center gap-x-3 gap-y-2 py-3 max-sm:[&>.logo-slot:last-child:nth-child(odd)]:col-[2/span_2] sm:max-w-[620px] sm:grid-cols-6 sm:gap-x-4 sm:py-6 sm:max-lg:[&>.logo-slot:nth-child(4):nth-last-child(2)]:col-[2/span_2] lg:max-w-[1080px] lg:grid-cols-5 lg:gap-x-3 lg:gap-y-0 lg:py-8"
                        style="margin-top: 1.5rem">
                        <div
                            class="logo-slot relative col-span-2 h-[68px] min-w-0 overflow-hidden sm:h-[84px] lg:col-span-1">
                            <div
                                class="client-logo active group/logo pointer-events-none absolute inset-0 flex translate-y-[10px] items-center justify-center opacity-0 [transition:opacity_600ms_ease,transform_600ms_ease] motion-reduce:transform-none motion-reduce:[transition:none] [&.active]:pointer-events-auto [&.active]:translate-y-0 [&.active]:opacity-100 [&.leaving]:-translate-y-[10px] [&.leaving]:opacity-0 [&.resetting]:[transition:none]">
                                <span
                                    class="inline-flex w-full min-w-0 items-center justify-center px-2 opacity-[.72] [filter:grayscale(1)] [transition:filter_200ms_ease-out,opacity_200ms_ease-out] group-[.active:hover]/logo:opacity-100 group-[.active:hover]/logo:[filter:grayscale(0)] motion-reduce:[transition:none]"
                                    style="--logo-height: 42px">
                                    <img class="h-[calc(var(--logo-height,36px)*var(--logo-scale))] max-h-full w-auto object-contain"
                                        src="assets/images/clients/house-of-chicken.webp" alt="House of Chicken"
                                        width="420" height="192" decoding="async" loading="lazy" />
                                </span>
                            </div>
                        </div>
                        <div
                            class="logo-slot relative col-span-2 h-[68px] min-w-0 overflow-hidden sm:h-[84px] lg:col-span-1">
                            <div
                                class="client-logo active group/logo pointer-events-none absolute inset-0 flex translate-y-[10px] items-center justify-center opacity-0 [transition:opacity_600ms_ease,transform_600ms_ease] motion-reduce:transform-none motion-reduce:[transition:none] [&.active]:pointer-events-auto [&.active]:translate-y-0 [&.active]:opacity-100 [&.leaving]:-translate-y-[10px] [&.leaving]:opacity-0 [&.resetting]:[transition:none]">
                                <span
                                    class="inline-flex w-full min-w-0 items-center justify-center px-2 opacity-[.72] [filter:grayscale(1)] [transition:filter_200ms_ease-out,opacity_200ms_ease-out] group-[.active:hover]/logo:opacity-100 group-[.active:hover]/logo:[filter:grayscale(0)] motion-reduce:[transition:none]"
                                    style="--logo-height: 38px">
                                    <img class="h-[calc(var(--logo-height,36px)*var(--logo-scale))] max-h-full w-auto object-contain"
                                        src="assets/images/clients/rehaish.webp" alt="Rehaish" width="209"
                                        height="200" decoding="async" loading="lazy" />
                                </span>
                            </div>
                        </div>
                        <div
                            class="logo-slot relative col-span-2 h-[68px] min-w-0 overflow-hidden sm:h-[84px] lg:col-span-1">
                            <div
                                class="client-logo active group/logo pointer-events-none absolute inset-0 flex translate-y-[10px] items-center justify-center opacity-0 [transition:opacity_600ms_ease,transform_600ms_ease] motion-reduce:transform-none motion-reduce:[transition:none] [&.active]:pointer-events-auto [&.active]:translate-y-0 [&.active]:opacity-100 [&.leaving]:-translate-y-[10px] [&.leaving]:opacity-0 [&.resetting]:[transition:none]">
                                <span
                                    class="inline-flex w-full min-w-0 items-center justify-center px-2 opacity-[.72] [filter:grayscale(1)] [transition:filter_200ms_ease-out,opacity_200ms_ease-out] group-[.active:hover]/logo:opacity-100 group-[.active:hover]/logo:[filter:grayscale(0)] motion-reduce:[transition:none]"
                                    style="--logo-height: 42px">
                                    <img class="h-[calc(var(--logo-height,36px)*var(--logo-scale))] max-h-full w-auto object-contain"
                                        src="assets/images/clients/ppmc.webp"
                                        alt="Power Planning and Monitoring Company (PPMC)" width="228"
                                        height="200" decoding="async" loading="lazy" />
                                </span>
                            </div>
                        </div>
                        <div
                            class="logo-slot relative col-span-2 h-[68px] min-w-0 overflow-hidden sm:h-[84px] lg:col-span-1">
                            <div
                                class="client-logo active group/logo pointer-events-none absolute inset-0 flex translate-y-[10px] items-center justify-center opacity-0 [transition:opacity_600ms_ease,transform_600ms_ease] motion-reduce:transform-none motion-reduce:[transition:none] [&.active]:pointer-events-auto [&.active]:translate-y-0 [&.active]:opacity-100 [&.leaving]:-translate-y-[10px] [&.leaving]:opacity-0 [&.resetting]:[transition:none]">
                                <span
                                    class="inline-flex w-full min-w-0 items-center justify-center px-2 opacity-[.72] [filter:grayscale(1)] [transition:filter_200ms_ease-out,opacity_200ms_ease-out] group-[.active:hover]/logo:opacity-100 group-[.active:hover]/logo:[filter:grayscale(0)] motion-reduce:[transition:none]"
                                    style="--logo-height: 25px">
                                    <img class="h-[calc(var(--logo-height,36px)*var(--logo-scale))] max-h-full w-auto object-contain"
                                        src="assets/images/clients/nucleus.webp"
                                        alt="Nucleus — Real Estate Consultancy & Investment" width="420"
                                        height="84" decoding="async" loading="lazy" />
                                </span>
                            </div>
                        </div>
                        <div
                            class="logo-slot relative col-span-2 h-[68px] min-w-0 overflow-hidden sm:h-[84px] lg:col-span-1">
                            <div
                                class="client-logo active group/logo pointer-events-none absolute inset-0 flex translate-y-[10px] items-center justify-center opacity-0 [transition:opacity_600ms_ease,transform_600ms_ease] motion-reduce:transform-none motion-reduce:[transition:none] [&.active]:pointer-events-auto [&.active]:translate-y-0 [&.active]:opacity-100 [&.leaving]:-translate-y-[10px] [&.leaving]:opacity-0 [&.resetting]:[transition:none]">
                                <span
                                    class="inline-flex w-full min-w-0 items-center justify-center px-2 opacity-[.72] [filter:grayscale(1)] [transition:filter_200ms_ease-out,opacity_200ms_ease-out] group-[.active:hover]/logo:opacity-100 group-[.active:hover]/logo:[filter:grayscale(0)] motion-reduce:[transition:none]"
                                    style="--logo-height: 38px">
                                    <img class="h-[calc(var(--logo-height,36px)*var(--logo-scale))] max-h-full w-auto object-contain"
                                        src="assets/images/clients/black-gold-brand-mark.webp"
                                        alt="Black and gold client brand mark" width="218" height="200"
                                        decoding="async" loading="lazy" />
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- ============ PROJECTS ============ -->
            <section id="projects"
                class="mx-auto max-w-[1384px] scroll-mt-20 px-6 py-20 max-md:scroll-mt-[84px] sm:py-28 md:px-16 xl:px-20">
                <div
                    class="reveal translate-y-[10px] [transition:transform_.7s_ease] [&.in]:transform-none motion-reduce:transform-none motion-reduce:[transition:none] flex flex-wrap items-start justify-between gap-6">
                    <div>
                        <h2 class="text-[11px] font-bold tracking-[0.38em] text-neutral-500">
                            PROJECTS
                        </h2>
                        <h3
                            class="mt-4 text-4xl leading-tight sm:text-5xl lg:text-6xl font-display font-medium tracking-[-.015em] [&_b]:font-bold [&_em]:not-italic [&_em]:font-medium">
                            <b>Selected works,</b><br class="hidden sm:block" />
                            <i>drawn to detail.</i>
                        </h3>
                    </div>
                    <div class="max-w-md md:pt-[2.55rem]">
                        <p class="leading-relaxed text-neutral-600">
                            We don&rsquo;t hand you a house. We hand you the life you
                            pictured — drawn down to the last detail, and built to outlast
                            the dream.
                        </p>
                    </div>
                </div>

                <div class="reveal translate-y-[10px] [transition:transform_.7s_ease] [&.in]:transform-none motion-reduce:transform-none motion-reduce:[transition:none] mt-10 flex flex-wrap gap-2"
                    role="group" aria-label="Filter projects by type">
                    <button
                        class="filter-btn active min-h-9 rounded-full border border-black/25 px-5 py-2.5 text-sm font-semibold [transition:background-color_.25s_ease,color_.25s_ease,border-color_.25s_ease] hover:border-[#4d0e12] hover:bg-[#4d0e12] hover:text-white [&.active]:border-[#4d0e12] [&.active]:bg-[#4d0e12] [&.active]:text-white"
                        data-filter="all">
                        All
                    </button>
                    <button
                        class="filter-btn min-h-9 rounded-full border border-black/25 px-5 py-2.5 text-sm font-semibold [transition:background-color_.25s_ease,color_.25s_ease,border-color_.25s_ease] hover:border-[#4d0e12] hover:bg-[#4d0e12] hover:text-white [&.active]:border-[#4d0e12] [&.active]:bg-[#4d0e12] [&.active]:text-white"
                        data-filter="Commercial">
                        Commercial
                    </button>
                    <button
                        class="filter-btn min-h-9 rounded-full border border-black/25 px-5 py-2.5 text-sm font-semibold [transition:background-color_.25s_ease,color_.25s_ease,border-color_.25s_ease] hover:border-[#4d0e12] hover:bg-[#4d0e12] hover:text-white [&.active]:border-[#4d0e12] [&.active]:bg-[#4d0e12] [&.active]:text-white"
                        data-filter="Residential">
                        Residential
                    </button>
                    <button
                        class="filter-btn min-h-9 rounded-full border border-black/25 px-5 py-2.5 text-sm font-semibold [transition:background-color_.25s_ease,color_.25s_ease,border-color_.25s_ease] hover:border-[#4d0e12] hover:bg-[#4d0e12] hover:text-white [&.active]:border-[#4d0e12] [&.active]:bg-[#4d0e12] [&.active]:text-white"
                        data-filter="Industrial">
                        Industrial
                    </button>
                </div>

                <!-- Project images are placeholders — replace with real project photography. -->
                <div id="projectGrid" class="mt-10 grid gap-x-8 gap-y-16 sm:grid-cols-2 lg:gap-x-12">
                    <article
                        class="project-card reveal translate-y-[10px] [transition:transform_.7s_ease] [&.in]:transform-none motion-reduce:transform-none motion-reduce:[transition:none] group"
                        data-type="Commercial">
                        <div class="mb-4 flex items-baseline justify-between gap-6">
                            <h3 class="font-serif text-2xl leading-snug">Folds</h3>
                            <p class="shrink-0 text-sm text-neutral-500">2022</p>
                        </div>
                        <div class="overflow-hidden rounded-2xl bg-neutral-100">
                            <img src="assets/images/projects/folds.webp"
                                alt="Folds — commercial building by Maroon Architects in DHA 2, Islamabad"
                                class="aspect-[1/1] w-full object-cover [transition:transform_.8s_cubic-bezier(.2,.6,.2,1)] group-hover:scale-105"
                                loading="lazy" />
                        </div>
                        <p class="mt-6 max-w-xl leading-relaxed text-neutral-600">
                            A commercial building shaped by folded planes and deep shade,
                            giving the street a bold, sculptural presence.
                        </p>
                        <dl class="mt-8 grid gap-y-7">
                            <div class="flex items-baseline justify-between gap-x-4">
                                <dt class="text-sm text-neutral-500">Location:</dt>
                                <dd class="text-right text-sm sm:text-base">
                                    DHA 2, Islamabad
                                </dd>
                            </div>
                            <div class="flex items-baseline justify-between gap-x-4">
                                <dt class="text-sm text-neutral-500">Type of work:</dt>
                                <dd class="text-right text-sm sm:text-base">Commercial</dd>
                            </div>
                        </dl>
                    </article>
                    <article
                        class="project-card reveal translate-y-[10px] [transition:transform_.7s_ease] [&.in]:transform-none motion-reduce:transform-none motion-reduce:[transition:none] group sm:mt-16"
                        data-type="Commercial">
                        <div class="mb-4 flex items-baseline justify-between gap-6">
                            <h3 class="font-serif text-2xl leading-snug">Yad 38</h3>
                            <p class="shrink-0 text-sm text-neutral-500">2022</p>
                        </div>
                        <div class="overflow-hidden rounded-2xl bg-neutral-100">
                            <img src="assets/images/projects/yad-38.webp" style="object-position: 70% 20%"
                                alt="Yad 38 — commercial project by Maroon Architects in Gulberg Greens, Islamabad"
                                class="aspect-[1/1] w-full scale-110 object-cover [transition:transform_.8s_cubic-bezier(.2,.6,.2,1)] group-hover:scale-105"
                                loading="lazy" />
                        </div>
                        <p class="mt-6 max-w-xl leading-relaxed text-neutral-600">
                            A contemporary commercial project planned around a clear
                            frontage, flexible floors and everyday ease for visitors and
                            tenants.
                        </p>
                        <dl class="mt-8 grid gap-y-7">
                            <div class="flex items-baseline justify-between gap-x-4">
                                <dt class="text-sm text-neutral-500">Location:</dt>
                                <dd class="text-right text-sm sm:text-base">
                                    Gulberg Greens, Islamabad
                                </dd>
                            </div>
                            <div class="flex items-baseline justify-between gap-x-4">
                                <dt class="text-sm text-neutral-500">Type of work:</dt>
                                <dd class="text-right text-sm sm:text-base">Commercial</dd>
                            </div>
                        </dl>
                    </article>
                    <article
                        class="project-card reveal translate-y-[10px] [transition:transform_.7s_ease] [&.in]:transform-none motion-reduce:transform-none motion-reduce:[transition:none] group"
                        data-type="Residential">
                        <div class="mb-4 flex items-baseline justify-between gap-6">
                            <h3 class="font-serif text-2xl leading-snug">Sanctuary</h3>
                            <p class="shrink-0 text-sm text-neutral-500">2022</p>
                        </div>
                        <div class="overflow-hidden rounded-2xl bg-neutral-100">
                            <img src="assets/images/projects/sanctuary.webp"
                                alt="Sanctuary — residential home by Maroon Architects in Naval Farms, Islamabad"
                                class="aspect-[1/1] w-full object-cover [transition:transform_.8s_cubic-bezier(.2,.6,.2,1)] group-hover:scale-105"
                                loading="lazy" />
                        </div>
                        <p class="mt-6 max-w-xl leading-relaxed text-neutral-600">
                            A calm family home designed as a private retreat, with generous
                            light and a quiet connection to its landscape.
                        </p>
                        <dl class="mt-8 grid gap-y-7">
                            <div class="flex items-baseline justify-between gap-x-4">
                                <dt class="text-sm text-neutral-500">Location:</dt>
                                <dd class="text-right text-sm sm:text-base">
                                    Naval Farms, Islamabad
                                </dd>
                            </div>
                            <div class="flex items-baseline justify-between gap-x-4">
                                <dt class="text-sm text-neutral-500">Type of work:</dt>
                                <dd class="text-right text-sm sm:text-base">Residential</dd>
                            </div>
                        </dl>
                    </article>
                    <article
                        class="project-card reveal translate-y-[10px] [transition:transform_.7s_ease] [&.in]:transform-none motion-reduce:transform-none motion-reduce:[transition:none] group sm:mt-16"
                        data-type="Residential">
                        <div class="mb-4 flex items-baseline justify-between gap-6">
                            <h3 class="font-serif text-2xl leading-snug">Curve</h3>
                            <p class="shrink-0 text-sm text-neutral-500">2022</p>
                        </div>
                        <div class="overflow-hidden rounded-2xl bg-neutral-100">
                            <img src="assets/images/projects/curve.webp" style="object-position: 30% 60%"
                                alt="Curve — residential home by Maroon Architects in Garden City, Islamabad"
                                class="aspect-[1/1] w-full object-cover [transition:transform_.8s_cubic-bezier(.2,.6,.2,1)] group-hover:scale-105"
                                loading="lazy" />
                        </div>
                        <p class="mt-6 max-w-xl leading-relaxed text-neutral-600">
                            A residence softened by curved forms, balancing privacy,
                            daylight and a gentle sense of movement.
                        </p>
                        <dl class="mt-8 grid gap-y-7">
                            <div class="flex items-baseline justify-between gap-x-4">
                                <dt class="text-sm text-neutral-500">Location:</dt>
                                <dd class="text-right text-sm sm:text-base">
                                    Garden City, Islamabad
                                </dd>
                            </div>
                            <div class="flex items-baseline justify-between gap-x-4">
                                <dt class="text-sm text-neutral-500">Type of work:</dt>
                                <dd class="text-right text-sm sm:text-base">Residential</dd>
                            </div>
                        </dl>
                    </article>
                    <article
                        class="project-card reveal translate-y-[10px] [transition:transform_.7s_ease] [&.in]:transform-none motion-reduce:transform-none motion-reduce:[transition:none] group"
                        data-type="Residential">
                        <div class="mb-4 flex items-baseline justify-between gap-6">
                            <h3 class="font-serif text-2xl leading-snug">
                                Mahar&rsquo;s Manzil
                            </h3>
                            <p class="shrink-0 text-sm text-neutral-500">2022</p>
                        </div>
                        <div class="overflow-hidden rounded-2xl bg-neutral-100">
                            <img src="assets/images/projects/mahars-manzil.webp"
                                alt="Mahar's Manzil — residential interior by Maroon Architects in Garden City, Islamabad"
                                class="aspect-[1/1] w-full object-cover [transition:transform_.8s_cubic-bezier(.2,.6,.2,1)] group-hover:scale-105"
                                loading="lazy" />
                        </div>
                        <p class="mt-6 max-w-xl leading-relaxed text-neutral-600">
                            A warm residential interior where crafted details and layered
                            materials create a sense of occasion at home.
                        </p>
                        <dl class="mt-8 grid gap-y-7">
                            <div class="flex items-baseline justify-between gap-x-4">
                                <dt class="text-sm text-neutral-500">Location:</dt>
                                <dd class="text-right text-sm sm:text-base">
                                    Garden City, Islamabad
                                </dd>
                            </div>
                            <div class="flex items-baseline justify-between gap-x-4">
                                <dt class="text-sm text-neutral-500">Type of work:</dt>
                                <dd class="text-right text-sm sm:text-base">Residential</dd>
                            </div>
                        </dl>
                    </article>
                    <article
                        class="project-card reveal translate-y-[10px] [transition:transform_.7s_ease] [&.in]:transform-none motion-reduce:transform-none motion-reduce:[transition:none] group sm:mt-16"
                        data-type="Industrial">
                        <div class="mb-4 flex items-baseline justify-between gap-6">
                            <h3 class="font-serif text-2xl leading-snug">
                                Q&B Head Office
                            </h3>
                            <p class="shrink-0 text-sm text-neutral-500">2022</p>
                        </div>
                        <div class="overflow-hidden rounded-2xl bg-neutral-100">
                            <img src="assets/images/projects/qb-head-office.webp" style="object-position: 20% 80%"
                                alt="Q and B Head Office — industrial project by Maroon Architects in Rashakai, KPK"
                                class="aspect-[1/1] w-full scale-125 object-cover [transition:transform_.8s_cubic-bezier(.2,.6,.2,1)] group-hover:scale-105"
                                loading="lazy" />
                        </div>
                        <p class="mt-6 max-w-xl leading-relaxed text-neutral-600">
                            A head office and industrial workplace planned for clarity,
                            durability and efficient day-to-day operations.
                        </p>
                        <dl class="mt-8 grid gap-y-7">
                            <div class="flex items-baseline justify-between gap-x-4">
                                <dt class="text-sm text-neutral-500">Location:</dt>
                                <dd class="text-right text-sm sm:text-base">Rashakai, KPK</dd>
                            </div>
                            <div class="flex items-baseline justify-between gap-x-4">
                                <dt class="text-sm text-neutral-500">Type of work:</dt>
                                <dd class="text-right text-sm sm:text-base">Industrial</dd>
                            </div>
                        </dl>
                    </article>
                </div>
                <p id="noProjects" class="hidden py-10 text-center text-neutral-500">
                    No projects in this category yet.
                </p>
            </section>

            <!-- ============ SERVICES ============ -->
            <section id="services" class="scroll-mt-20 bg-[#F0EFEB] max-md:scroll-mt-[84px]">
                <div class="mx-auto max-w-[1384px] px-6 py-20 sm:py-28 md:px-16 xl:px-20">
                    <div
                        class="reveal translate-y-[10px] [transition:transform_.7s_ease] [&.in]:transform-none motion-reduce:transform-none motion-reduce:[transition:none] grid gap-8 lg:grid-cols-2 lg:items-end">
                        <div>
                            <h2 class="text-[11px] font-bold tracking-[0.38em] text-[#5c5c5c]">
                                SERVICES
                            </h2>
                            <h3
                                class="mt-4 text-4xl leading-tight sm:text-5xl lg:text-6xl font-display font-medium tracking-[-.015em] [&_b]:font-bold [&_em]:not-italic [&_em]:font-medium">
                                <b>What we do,</b><br /><i>end to end.</i>
                            </h3>
                        </div>
                        <p class="max-w-lg leading-relaxed text-neutral-600 lg:justify-self-end">
                            Maroon Architects is a studio of architects and designers who
                            treat every commission as a promise. We listen longer, draw
                            sharper — from the first sketch to the last detail on site.
                        </p>
                    </div>

                    <div
                        class="reveal translate-y-[10px] [transition:transform_.7s_ease] [&.in]:transform-none motion-reduce:transform-none motion-reduce:[transition:none] mt-14 border-t border-black/15">
                        <div
                            class="group/svc grid gap-2 border-b border-black/15 px-6 py-7 [transition:background_.3s_ease,color_.3s_ease] hover:bg-[#4d0e12] hover:text-white active:bg-[#4d0e12] active:text-white sm:grid-cols-[70px_1fr_1.2fr] sm:items-baseline sm:gap-6 sm:px-8">
                            <span
                                class="text-sm font-bold text-[#6b6b6b] group-hover/svc:text-white/45 group-active/svc:text-white/45">01</span>
                            <h3 class="font-serif text-2xl sm:text-3xl">Architecture</h3>
                            <p
                                class="leading-relaxed text-neutral-600 group-hover/svc:text-white/[.72] group-active/svc:text-white/[.72]">
                                Ground-up commercial and residential design, from feasibility
                                through construction administration.
                            </p>
                        </div>
                        <div
                            class="group/svc grid gap-2 border-b border-black/15 px-6 py-7 [transition:background_.3s_ease,color_.3s_ease] hover:bg-[#4d0e12] hover:text-white active:bg-[#4d0e12] active:text-white sm:grid-cols-[70px_1fr_1.2fr] sm:items-baseline sm:gap-6 sm:px-8">
                            <span
                                class="text-sm font-bold text-[#6b6b6b] group-hover/svc:text-white/45 group-active/svc:text-white/45">02</span>
                            <h3 class="font-serif text-2xl sm:text-3xl">Interior Design</h3>
                            <p
                                class="leading-relaxed text-neutral-600 group-hover/svc:text-white/[.72] group-active/svc:text-white/[.72]">
                                Interiors conceived alongside the architecture — materials,
                                light, and detailing as one continuous idea.
                            </p>
                        </div>
                        <div
                            class="group/svc grid gap-2 border-b border-black/15 px-6 py-7 [transition:background_.3s_ease,color_.3s_ease] hover:bg-[#4d0e12] hover:text-white active:bg-[#4d0e12] active:text-white sm:grid-cols-[70px_1fr_1.2fr] sm:items-baseline sm:gap-6 sm:px-8">
                            <span
                                class="text-sm font-bold text-[#6b6b6b] group-hover/svc:text-white/45 group-active/svc:text-white/45">03</span>
                            <h3 class="font-serif text-2xl sm:text-3xl">
                                Hospitality Concepts
                            </h3>
                            <p
                                class="leading-relaxed text-neutral-600 group-hover/svc:text-white/[.72] group-active/svc:text-white/[.72]">
                                Hotels, restaurants and bars designed as complete guest
                                experiences, brand to banquette.
                            </p>
                        </div>
                        <div
                            class="group/svc grid gap-2 border-b border-black/15 px-6 py-7 [transition:background_.3s_ease,color_.3s_ease] hover:bg-[#4d0e12] hover:text-white active:bg-[#4d0e12] active:text-white sm:grid-cols-[70px_1fr_1.2fr] sm:items-baseline sm:gap-6 sm:px-8">
                            <span
                                class="text-sm font-bold text-[#6b6b6b] group-hover/svc:text-white/45 group-active/svc:text-white/45">04</span>
                            <h3 class="font-serif text-2xl sm:text-3xl">Master Planning</h3>
                            <p
                                class="leading-relaxed text-neutral-600 group-hover/svc:text-white/[.72] group-active/svc:text-white/[.72]">
                                Phased frameworks for campuses and mixed-use sites that stay
                                coherent as they grow.
                            </p>
                        </div>
                        <div
                            class="group/svc grid gap-2 border-b border-black/15 px-6 py-7 [transition:background_.3s_ease,color_.3s_ease] hover:bg-[#4d0e12] hover:text-white active:bg-[#4d0e12] active:text-white sm:grid-cols-[70px_1fr_1.2fr] sm:items-baseline sm:gap-6 sm:px-8">
                            <span
                                class="text-sm font-bold text-[#6b6b6b] group-hover/svc:text-white/45 group-active/svc:text-white/45">05</span>
                            <h3 class="font-serif text-2xl sm:text-3xl">Adaptive Reuse</h3>
                            <p
                                class="leading-relaxed text-neutral-600 group-hover/svc:text-white/[.72] group-active/svc:text-white/[.72]">
                                Giving strong existing structures a second, more useful life
                                with a light, precise hand.
                            </p>
                        </div>
                        <div
                            class="group/svc grid gap-2 border-b border-black/15 px-6 py-7 [transition:background_.3s_ease,color_.3s_ease] hover:bg-[#4d0e12] hover:text-white active:bg-[#4d0e12] active:text-white sm:grid-cols-[70px_1fr_1.2fr] sm:items-baseline sm:gap-6 sm:px-8">
                            <span
                                class="text-sm font-bold text-[#6b6b6b] group-hover/svc:text-white/45 group-active/svc:text-white/45">06</span>
                            <h3 class="font-serif text-2xl sm:text-3xl">Advisory</h3>
                            <p
                                class="leading-relaxed text-neutral-600 group-hover/svc:text-white/[.72] group-active/svc:text-white/[.72]">
                                Early-stage consulting on program, site and budget before a
                                single line is drawn.
                            </p>
                        </div>
                    </div>

                    <div
                        class="reveal translate-y-[10px] [transition:transform_.7s_ease] [&.in]:transform-none motion-reduce:transform-none motion-reduce:[transition:none] mt-12 flex flex-col items-start justify-between gap-5 rounded-2xl bg-black p-8 text-white sm:flex-row sm:items-center sm:p-10">
                        <div>
                            <h3 class="font-serif text-2xl sm:text-3xl">
                                Have a plot, a home, or a business to build?
                            </h3>
                            <p class="mt-2 text-white/70">
                                Tell us about it on WhatsApp — we reply with honest next
                                steps.
                            </p>
                        </div>
                        <a href="https://wa.me/923000000000?text=Assalamualaikum%20Maroon%20Architects%2C%20I%27m%20interested%20in%20your%20architecture%20%2F%20interior%20design%20services."
                            target="_blank" rel="noopener"
                            class="min-h-9 shrink-0 rounded-full border border-white bg-black px-7 py-3.5 text-sm font-bold text-white transition hover:border-[#4d0e12] hover:bg-[#4d0e12]">Chat
                            on WhatsApp</a>
                    </div>
                </div>
            </section>

            <!-- ============ FAQ ============ -->
            <section id="faqs" class="border-t border-black/10 bg-[#F0EFEB] max-md:scroll-mt-[84px]">
                <div
                    class="mx-auto grid max-w-[1384px] gap-10 px-6 py-20 sm:py-28 md:px-16 lg:grid-cols-[1fr_1.6fr] lg:gap-20 xl:px-20">
                    <div
                        class="reveal translate-y-[10px] [transition:transform_.7s_ease] [&.in]:transform-none motion-reduce:transform-none motion-reduce:[transition:none]">
                        <h2 class="text-[11px] font-bold tracking-[0.38em] text-[#5c5c5c]">
                            FAQs
                        </h2>
                        <h3
                            class="mt-4 text-4xl leading-tight sm:text-5xl font-display font-medium tracking-[-.015em] [&_b]:font-bold [&_em]:not-italic [&_em]:font-medium">
                            <b>Questions,</b><br /><i>answered straight.</i>
                        </h3>
                        <p class="mt-5 max-w-sm leading-relaxed text-neutral-600">
                            Anything else on your mind? Ask us directly — no obligation, no
                            sales script.
                        </p>
                        <a href="https://wa.me/923000000000?text=Assalamualaikum%20Maroon%20Architects%2C%20I%20have%20a%20question%20about%20my%20project."
                            target="_blank" rel="noopener"
                            class="mt-7 inline-flex min-h-9 items-center gap-2 rounded-full bg-black px-7 py-3.5 text-sm font-bold text-white transition hover:bg-[#4d0e12]">Ask
                            on WhatsApp</a>
                    </div>
                    <div class="reveal translate-y-[10px] [transition:transform_.7s_ease] [&.in]:transform-none motion-reduce:transform-none motion-reduce:[transition:none]"
                        id="faqList">
                        <div class="faq-item group/faq border-b border-black/15">
                            <button
                                class="faq-btn flex min-h-9 w-full items-center justify-between gap-6 px-4 py-6 text-left [transition:background-color_.25s_ease,color_.25s_ease] hover:bg-[#4d0e12] hover:text-white"
                                aria-expanded="false">
                                <span class="font-serif text-lg sm:text-xl">How much does it cost to hire Maroon
                                    Architects?</span>
                                <span
                                    class="shrink-0 text-2xl font-light leading-none [transition:transform_.35s_ease] group-[.open]/faq:rotate-45"
                                    aria-hidden="true">+</span>
                            </button>
                            <div class="faq-body max-h-0 overflow-hidden [transition:max-height_.45s_ease]">
                                <p class="max-w-2xl px-4 pb-7 leading-relaxed text-neutral-600">
                                    Fees are priced per project, based on its area, scope and
                                    complexity — there is no single flat rate. After a short
                                    conversation about your plot, programme and budget, we give
                                    you a clear written fee proposal before any work begins, so
                                    there are no surprises later.
                                </p>
                            </div>
                        </div>
                        <div class="faq-item group/faq border-b border-black/15">
                            <button
                                class="faq-btn flex min-h-9 w-full items-center justify-between gap-6 px-4 py-6 text-left [transition:background-color_.25s_ease,color_.25s_ease] hover:bg-[#4d0e12] hover:text-white"
                                aria-expanded="false">
                                <span class="font-serif text-lg sm:text-xl">How long does the design process
                                    take?</span>
                                <span
                                    class="shrink-0 text-2xl font-light leading-none [transition:transform_.35s_ease] group-[.open]/faq:rotate-45"
                                    aria-hidden="true">+</span>
                            </button>
                            <div class="faq-body max-h-0 overflow-hidden [transition:max-height_.45s_ease]">
                                <p class="max-w-2xl px-4 pb-7 leading-relaxed text-neutral-600">
                                    It depends on the size and type of project. A home typically
                                    moves from first concept to construction drawings over a few
                                    months, including your review rounds at each stage. We agree
                                    a stage-by-stage timeline with you at the start and keep you
                                    updated as each drawing set is issued.
                                </p>
                            </div>
                        </div>
                        <div class="faq-item group/faq border-b border-black/15">
                            <button
                                class="faq-btn flex min-h-9 w-full items-center justify-between gap-6 px-4 py-6 text-left [transition:background-color_.25s_ease,color_.25s_ease] hover:bg-[#4d0e12] hover:text-white"
                                aria-expanded="false">
                                <span class="font-serif text-lg sm:text-xl">Which cities do you work in?</span>
                                <span
                                    class="shrink-0 text-2xl font-light leading-none [transition:transform_.35s_ease] group-[.open]/faq:rotate-45"
                                    aria-hidden="true">+</span>
                            </button>
                            <div class="faq-body max-h-0 overflow-hidden [transition:max-height_.45s_ease]">
                                <p class="max-w-2xl px-4 pb-7 leading-relaxed text-neutral-600">
                                    We are based in Islamabad and have delivered 100+ projects
                                    across 6 cities in 7 years in practice, including work in
                                    DHA, Gulberg Greens, Naval Farms and Garden City in
                                    Islamabad, and Rashakai in KPK. If your project is
                                    elsewhere, ask us — we regularly travel for the right
                                    commission.
                                </p>
                            </div>
                        </div>
                        <div class="faq-item group/faq border-b border-black/15">
                            <button
                                class="faq-btn flex min-h-9 w-full items-center justify-between gap-6 px-4 py-6 text-left [transition:background-color_.25s_ease,color_.25s_ease] hover:bg-[#4d0e12] hover:text-white"
                                aria-expanded="false">
                                <span class="font-serif text-lg sm:text-xl">Can I hire you for interior design
                                    only?</span>
                                <span
                                    class="shrink-0 text-2xl font-light leading-none [transition:transform_.35s_ease] group-[.open]/faq:rotate-45"
                                    aria-hidden="true">+</span>
                            </button>
                            <div class="faq-body max-h-0 overflow-hidden [transition:max-height_.45s_ease]">
                                <p class="max-w-2xl px-4 pb-7 leading-relaxed text-neutral-600">
                                    Yes. We take interior-only commissions for homes, offices,
                                    restaurants and hotels. Interiors are conceived as one
                                    continuous idea — materials, light and detailing — whether
                                    or not we designed the building itself.
                                </p>
                            </div>
                        </div>
                        <div class="faq-item group/faq border-b border-black/15">
                            <button
                                class="faq-btn flex min-h-9 w-full items-center justify-between gap-6 px-4 py-6 text-left [transition:background-color_.25s_ease,color_.25s_ease] hover:bg-[#4d0e12] hover:text-white"
                                aria-expanded="false">
                                <span class="font-serif text-lg sm:text-xl">What information do you need to start my
                                    project?</span>
                                <span
                                    class="shrink-0 text-2xl font-light leading-none [transition:transform_.35s_ease] group-[.open]/faq:rotate-45"
                                    aria-hidden="true">+</span>
                            </button>
                            <div class="faq-body max-h-0 overflow-hidden [transition:max-height_.45s_ease]">
                                <p class="max-w-2xl px-4 pb-7 leading-relaxed text-neutral-600">
                                    To begin we need your plot or property details (size and
                                    location), what you want to build or renovate, your
                                    approximate budget, and any references you love. Send these
                                    on WhatsApp and we will reply with next steps and a fee
                                    proposal.
                                </p>
                            </div>
                        </div>
                        <div class="faq-item group/faq">
                            <button
                                class="faq-btn flex min-h-9 w-full items-center justify-between gap-6 px-4 py-6 text-left [transition:background-color_.25s_ease,color_.25s_ease] hover:bg-[#4d0e12] hover:text-white"
                                aria-expanded="false">
                                <span class="font-serif text-lg sm:text-xl">Do you help during construction?</span>
                                <span
                                    class="shrink-0 text-2xl font-light leading-none [transition:transform_.35s_ease] group-[.open]/faq:rotate-45"
                                    aria-hidden="true">+</span>
                            </button>
                            <div class="faq-body max-h-0 overflow-hidden [transition:max-height_.45s_ease]">
                                <p class="max-w-2xl px-4 pb-7 leading-relaxed text-neutral-600">
                                    Yes. Our architecture service runs from feasibility through
                                    construction administration, so we stay involved while your
                                    project is built — answering site queries, reviewing work
                                    against the drawings, and protecting the design intent until
                                    handover.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- ============ FINAL CTA ============ -->
            <section class="relative overflow-hidden bg-black text-white">
                <img src="assets/images/cta-background.webp" alt="" aria-hidden="true"
                    class="absolute inset-0 h-full w-full object-cover opacity-35" loading="lazy" />
                <div class="absolute inset-0 bg-gradient-to-r from-black/80 to-black/30" aria-hidden="true"></div>
                <div
                    class="reveal translate-y-[10px] [transition:transform_.7s_ease] [&.in]:transform-none motion-reduce:transform-none motion-reduce:[transition:none] relative mx-auto max-w-[1384px] px-6 py-24 text-center sm:py-32 md:px-16 md:text-left xl:px-20">
                    <h2
                        class="mx-auto max-w-2xl text-4xl leading-tight sm:text-5xl lg:text-6xl md:mx-0 font-display font-medium tracking-[-.015em] [&_b]:font-bold [&_em]:not-italic [&_em]:font-medium">
                        <b>Let&rsquo;s begin</b><br /><i>the experience.</i>
                    </h2>
                    <p class="mx-auto mt-5 max-w-lg leading-relaxed text-white/80 md:mx-0">
                        One message is all it takes. Tell us what you&rsquo;re dreaming
                        of, and we&rsquo;ll draw it down to the last detail.
                    </p>
                    <a href="https://wa.me/923000000000?text=Assalamualaikum%20Maroon%20Architects%2C%20I%27d%20like%20to%20start%20my%20project."
                        target="_blank" rel="noopener"
                        class="group/start inline-flex min-h-9 items-center gap-3.5 whitespace-nowrap rounded-full border border-white bg-white py-[7px] pl-5 pr-[7px] text-[15px] font-medium leading-none tracking-[-.01em] text-black [box-shadow:0_8px_24px_rgba(0,0,0,.22)] [transition:background-color_.25s_ease,color_.25s_ease,border-color_.25s_ease,box-shadow_.3s_ease,transform_.3s_ease] hover:[box-shadow:0_14px_36px_rgba(0,0,0,.35)] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-[3px] focus-visible:outline-white motion-reduce:[transition:none] mt-9">
                        <span>Start Your Project</span>
                        <span
                            class="grid h-8 w-8 shrink-0 place-items-center rounded-full bg-black text-white [transition:background-color_.25s_ease,color_.25s_ease] group-hover/start:bg-[#4d0e12] group-focus-visible/start:bg-[#4d0e12]"
                            aria-hidden="true"><svg
                                class="h-[15px] w-[15px] [transition:transform_.3s_ease] group-hover/start:translate-x-0.5 group-hover/start:-translate-y-0.5 motion-reduce:[transition:none] motion-reduce:group-hover/start:transform-none"
                                width="18" height="18" viewBox="0 0 24 24" fill="none">
                                <path d="M7 17L17 7M9 7h8v8" stroke="currentColor" stroke-width="2.2"
                                    stroke-linecap="round" stroke-linejoin="round" />
                            </svg></span>
                    </a>
                </div>
            </section>
        </main>
    </div>

    <!-- ============ ABOUT PAGE ============ -->
    <main id="aboutPage" class="overflow-clip [&[hidden]]:!hidden" hidden>
        <section class="pb-28 pt-40 max-md:pb-16 max-md:pt-32">
            <div class="mx-auto w-[calc(100%-48px)] max-w-[1224px] md:w-[calc(100%-128px)] xl:w-[calc(100%-160px)]">
                <div class="grid items-center gap-10 max-md:gap-12 lg:grid-cols-[.9fr_1.1fr] lg:gap-28">
                    <div class="reveal [transition:transform_.7s_ease] motion-reduce:[transition:none]">
                        <p class="hidden text-[11px] font-extrabold uppercase tracking-[.38em] text-[#737373]">
                            About Maroon Architects
                        </p>
                        <h1
                            class="font-display text-[length:clamp(2rem,3.4vw,3rem)] font-bold leading-[1.15] tracking-[-.015em]">
                            MARC, Maroon Architects,<br />shapes spaces with clarity,
                            craft<br />and a quiet confidence.
                        </h1>
                        <p
                            class="reveal [transition:transform_.7s_ease] motion-reduce:[transition:none] mt-8 max-w-[26rem] text-[.95rem] leading-[1.6] text-[#525252]">
                            Since 2019, MARC, Maroon Architects has shaped houses, offices
                            and commercial buildings in Islamabad.
                        </p>
                        <a class="mt-8 inline-flex min-h-9 min-w-[11.5rem] items-center justify-center rounded-[999px] border border-[#111] px-8 py-[.95rem] text-[.9rem] font-bold text-[#111] [transition:background_.3s,color_.3s,border-color_.3s] hover:border-[#4d0e12] hover:bg-[#4d0e12] hover:text-white focus-visible:border-[#4d0e12] focus-visible:bg-[#4d0e12] focus-visible:text-white"
                            href="https://wa.me/923000000000?text=Assalamualaikum%20Maroon%20Architects%2C%20I%27d%20like%20to%20start%20my%20project."
                            target="_blank" rel="noopener">Get Started</a>
                    </div>
                    <figure
                        class="reveal [transition:transform_.7s_ease] motion-reduce:[transition:none] relative aspect-[4/3] overflow-hidden rounded-[20px] bg-[#F0EFEB] after:absolute after:inset-0 after:bg-[linear-gradient(to_top,rgba(0,0,0,.55),transparent_55%)]">
                        <!-- One founder photo only: replace this placeholder with Haroon Sultan Khan's real photograph. -->
                        <div class="absolute inset-0 grid place-content-center justify-items-center gap-4 bg-[linear-gradient(160deg,#F0EFEB,#e3ddd2)] text-[#4d0e12]"
                            role="img" aria-label="Founder photo of Haroon Sultan Khan to be added">
                            <svg width="92" height="92" viewBox="0 0 24 24" fill="none"
                                aria-hidden="true">
                                <circle cx="12" cy="8" r="4" stroke="currentColor"
                                    stroke-width="1.4" />
                                <path d="M4.5 20c1.4-3.6 4.1-5.4 7.5-5.4s6.1 1.8 7.5 5.4" stroke="currentColor"
                                    stroke-width="1.4" stroke-linecap="round" />
                            </svg>
                            <p class="text-[.78rem] font-extrabold uppercase tracking-[.28em]">
                                CEO photo
                            </p>
                        </div>
                        <figcaption class="absolute inset-x-6 bottom-6 z-[2] text-white">
                            <p class="font-serif text-[1.7rem]">Haroon Sultan Khan</p>
                            <p class="mt-[.35rem] text-[.78rem] font-bold uppercase tracking-[.22em] text-white/[.82]">
                                Principal Architect & CEO
                            </p>
                        </figcaption>
                    </figure>
                </div>
            </div>
        </section>

        <section class="py-28 max-md:py-16" aria-label="Message from the founder">
            <div
                class="mx-auto w-[calc(100%-48px)] max-w-[1224px] md:w-[calc(100%-128px)] xl:w-[calc(100%-160px)] grid items-center gap-12 lg:grid-cols-[1.08fr_.92fr] lg:items-start lg:gap-28">
                <div class="reveal [transition:transform_.7s_ease] motion-reduce:[transition:none] relative pb-20"
                    aria-hidden="true">
                    <img class="block aspect-[3/4] w-[68%] rounded-[1.25rem] object-cover"
                        src="assets/images/about/founder-message-large.webp" alt="" />
                    <img class="absolute bottom-0 left-[calc(68%-56px)] block aspect-[4/3] w-[48%] rounded-[1.25rem] border-8 border-white object-cover"
                        src="assets/images/about/founder-message-small.webp" alt="" />
                </div>
                <div
                    class="reveal [transition:transform_.7s_ease] motion-reduce:[transition:none] max-w-[46rem] lg:pt-16">
                    <h2
                        class="mb-8 font-display text-[length:clamp(2.2rem,4vw,3.2rem)] font-medium leading-[1.15] tracking-[-.015em]">
                        A message from our founder
                    </h2>
                    <p
                        class="max-w-[44rem] font-serif text-[length:clamp(1.35rem,2.4vw,1.8rem)] leading-[1.45] text-[#4d0e12]">
                        &ldquo;At the end, two things matter: that the building is well
                        made, and that its owner feels it belongs to them.&rdquo;
                    </p>
                    <p class="mt-[1.4rem] max-w-[42rem] leading-[1.85] text-[#525252]">
                        The studio was founded and is led by Haroon Sultan Khan, and works
                        from Islamabad on houses, offices and commercial buildings.
                        Architects, draftsmen, a visualizer and a site supervisor work as
                        one team.
                    </p>
                    <p class="mt-[1.4rem] max-w-[42rem] leading-[1.85] text-[#525252]">
                        We study building traditions from many places and take from them
                        what suits the project in hand. Every decision is tested against
                        the brief, the site, the by-laws and the way the building will
                        actually be built.
                    </p>
                    <p class="mt-[1.4rem] max-w-[42rem] leading-[1.85] text-[#525252]">
                        From the first sketch to handover, our aim stays the same: clarity
                        in design, craft in execution, and a quiet confidence in the
                        finished space.
                    </p>
                    <div class="mt-[2.2rem]">
                        <p class="font-serif text-[1.45rem]">Haroon Sultan Khan</p>
                        <p class="mt-[.3rem] text-[.75rem] font-bold uppercase tracking-[.22em] text-[#737373]">
                            Principal Architect & CEO, Maroon Architects
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <section class="bg-white py-28 max-md:py-16" aria-label="Vision and mission">
            <div
                class="mx-auto w-[calc(100%-48px)] max-w-[1224px] md:w-[calc(100%-128px)] xl:w-[calc(100%-160px)] grid gap-16 lg:grid-cols-[1fr_1fr] lg:gap-x-8">
                <h2
                    class="reveal [transition:transform_.7s_ease] motion-reduce:[transition:none] text-center font-display text-[length:clamp(2.2rem,4vw,3.2rem)] font-medium leading-[1.15] tracking-[-.015em] lg:col-[1/-1]">
                    Our vision and mission
                </h2>
                <div
                    class="reveal [transition:transform_.7s_ease] motion-reduce:[transition:none] mt-[2.2rem] rounded-[1.25rem] bg-[#F0EFEB] p-8 text-center first-of-type:mt-0">
                    <div class="mb-[1.6rem] flex items-baseline justify-center gap-4">
                        <h3 class="font-['Cabinet_Grotesk',sans-serif] text-[1.35rem] font-bold text-[#4d0e12]">
                            Our Vision
                        </h3>
                    </div>
                    <p class="mx-auto mt-[.9rem] max-w-[46rem] text-[1rem] leading-[1.7]">
                        To shape spaces with clarity, craft and a quiet confidence —
                        buildings that are well made, and that their owners feel truly
                        belong to them.
                    </p>
                </div>
                <div
                    class="reveal [transition:transform_.7s_ease] motion-reduce:[transition:none] mt-[2.2rem] rounded-[1.25rem] bg-[#F0EFEB] p-8 text-center first-of-type:mt-0">
                    <div class="mb-[1.6rem] flex items-baseline justify-center gap-4">
                        <h3 class="font-['Cabinet_Grotesk',sans-serif] text-[1.35rem] font-bold text-[#4d0e12]">
                            Our Mission
                        </h3>
                    </div>
                    <p class="mx-auto mt-[.9rem] max-w-[46rem] text-[1rem] leading-[1.7]">
                        To work as one team — architects, draftsmen, a visualizer and a
                        site supervisor — on houses, offices and commercial buildings from
                        Islamabad, studying building traditions from many places and
                        taking from them what suits the project in hand.
                    </p>
                </div>
            </div>
        </section>

        <section class="bg-[#0a0a0a] py-28 text-center text-white max-md:py-16">
            <div
                class="mx-auto w-[calc(100%-48px)] max-w-[1224px] md:w-[calc(100%-128px)] xl:w-[calc(100%-160px)] reveal [transition:transform_.7s_ease] motion-reduce:[transition:none]">
                <h2
                    class="font-display text-[length:clamp(2.3rem,5vw,4.2rem)] font-medium tracking-[-.015em] [&_b]:font-bold">
                    <b>Let&rsquo;s begin</b><br />the experience.
                </h2>
                <p class="mx-auto mb-[2.4rem] mt-[1.4rem] max-w-[34rem] leading-[1.75] text-white/[.72]">
                    Tell us about your plot, your home, or your business — we reply with
                    honest next steps.
                </p>
                <a class="group/start inline-flex min-h-9 items-center gap-3.5 whitespace-nowrap rounded-full border border-white bg-white py-[7px] pl-5 pr-[7px] text-[15px] font-medium leading-none tracking-[-.01em] text-black [box-shadow:0_8px_24px_rgba(0,0,0,.22)] [transition:background-color_.25s_ease,color_.25s_ease,border-color_.25s_ease,box-shadow_.3s_ease,transform_.3s_ease] hover:[box-shadow:0_14px_36px_rgba(0,0,0,.35)] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-[3px] focus-visible:outline-white motion-reduce:[transition:none]"
                    href="https://wa.me/923000000000?text=Assalamualaikum%20Maroon%20Architects%2C%20I%27d%20like%20to%20start%20my%20project."
                    target="_blank" rel="noopener">
                    <span>Start Your Project</span>
                    <span
                        class="grid h-8 w-8 shrink-0 place-items-center rounded-full bg-black text-white [transition:background-color_.25s_ease,color_.25s_ease] group-hover/start:bg-[#4d0e12] group-focus-visible/start:bg-[#4d0e12]"
                        aria-hidden="true"><svg
                            class="h-[15px] w-[15px] [transition:transform_.3s_ease] group-hover/start:translate-x-0.5 group-hover/start:-translate-y-0.5 motion-reduce:[transition:none] motion-reduce:group-hover/start:transform-none"
                            width="18" height="18" viewBox="0 0 24 24" fill="none">
                            <path d="M7 17L17 7M9 7h8v8" stroke="currentColor" stroke-width="2.2"
                                stroke-linecap="round" stroke-linejoin="round" />
                        </svg></span>
                </a>
            </div>
        </section>
    </main>

    @push('scripts')
    <script>
        // Scroll reveal
        var io = new IntersectionObserver(
            function(entries) {
                entries.forEach(function(e) {
                    if (e.isIntersecting) {
                        e.target.classList.add("in");
                        io.unobserve(e.target);
                    }
                });
            }, {
                threshold: 0.12
            },
        );
        document.querySelectorAll(".reveal").forEach(function(el) {
            io.observe(el);
        });

        // Animated stat counters
        var cio = new IntersectionObserver(
            function(entries) {
                entries.forEach(function(e) {
                    if (!e.isIntersecting) return;
                    cio.unobserve(e.target);
                    var target = +e.target.dataset.target,
                        start = null;

                    function step(ts) {
                        if (!start) start = ts;
                        var p = Math.min((ts - start) / 1400, 1);
                        e.target.textContent = Math.round(
                            target * (1 - Math.pow(1 - p, 3)),
                        );
                        if (p < 1) requestAnimationFrame(step);
                    }
                    requestAnimationFrame(step);
                });
            }, {
                threshold: 0.5
            },
        );
        document.querySelectorAll(".counter").forEach(function(el) {
            cio.observe(el);
        });

        // Project filter
        var filterBtns = document.querySelectorAll(".filter-btn");
        var cards = document.querySelectorAll(".project-card");
        filterBtns.forEach(function(btn) {
            btn.addEventListener("click", function() {
                filterBtns.forEach(function(b) {
                    b.classList.remove("active");
                });
                btn.classList.add("active");
                var f = btn.dataset.filter,
                    visible = 0;
                cards.forEach(function(card) {
                    var show = f === "all" || card.dataset.type === f;
                    card.style.display = show ? "" : "none";
                    if (show) visible++;
                });
                document
                    .getElementById("noProjects")
                    .classList.toggle("hidden", visible > 0);
            });
        });

        // FAQ accordion (one open at a time)
        document.querySelectorAll(".faq-item").forEach(function(item) {
            var btn = item.querySelector(".faq-btn"),
                body = item.querySelector(".faq-body");
            btn.addEventListener("click", function() {
                var wasOpen = item.classList.contains("open");
                document.querySelectorAll(".faq-item.open").forEach(function(o) {
                    o.classList.remove("open");
                    o.querySelector(".faq-body").style.maxHeight = "0px";
                    o.querySelector(".faq-btn").setAttribute("aria-expanded", "false");
                });
                if (!wasOpen) {
                    item.classList.add("open");
                    body.style.maxHeight = body.scrollHeight + "px";
                    btn.setAttribute("aria-expanded", "true");
                }
            });
        });
    </script>

    <script>
        // About page view: the About menu item opens the separate About page
        // (founder picture, his message, vision & mission) in place of the
        // landing sections, keeping the same navigation, colours and fonts.
        (function() {
            var landing = document.getElementById("landingPage");
            var about = document.getElementById("aboutPage");

            function syncView(force) {
                var open =
                    typeof force === "boolean" ?
                    force :
                    window.location.hash === "#about";
                landing.hidden = open;
                about.hidden = !open;
                document.body.classList.toggle("about-open", open);
                document.title = open ?
                    "About - Maroon Architects" :
                    "Maroon Architects - Architecture & Interior Design Studio in Islamabad";
                if (open) {
                    setActiveNav("about");
                    window.scrollTo(0, 0);
                    requestAnimationFrame(resetNavIndicator);
                } else {
                    onScroll();
                }
            }
            window.addEventListener("hashchange", function() {
                syncView();
            });
            document.querySelectorAll("[data-nav]").forEach(function(link) {
                link.addEventListener("click", function(e) {
                    if (link.dataset.nav === "about") {
                        e.preventDefault();
                        try {
                            history.pushState(null, "", "#about");
                        } catch (err) {}
                        syncView(true);
                    } else if (document.body.classList.contains("about-open")) {
                        syncView(false);
                    }
                });
            });
            syncView();
        })();
    </script>

    <script>
        // Rotate additional client logos if supplied; otherwise retain the visible unique logos.
        (() => {
            const motionPreference = window.matchMedia(
                "(prefers-reduced-motion: reduce)",
            );
            const slots = document.querySelectorAll(".client-logo-grid .logo-slot");
            const timers = new Set();
            const schedule = (callback, delay) => {
                const timer = setTimeout(() => {
                    timers.delete(timer);
                    callback();
                }, delay);
                timers.add(timer);
            };
            const stopRotation = () => {
                timers.forEach((timer) => clearTimeout(timer));
                timers.clear();
            };
            const startRotation = () => {
                stopRotation();
                slots.forEach((slot, slotIndex) => {
                    const logos = Array.from(slot.querySelectorAll(".client-logo"));
                    if (!logos.length) return;
                    let currentIndex = 0;
                    logos.forEach((logo, logoIndex) => {
                        logo.classList.remove("active", "leaving", "resetting");
                        logo.classList.toggle("active", logoIndex === 0);
                        logo.setAttribute("aria-hidden", String(logoIndex !== 0));
                    });
                    if (motionPreference.matches || logos.length < 2) return;
                    const advanceLogo = () => {
                        const outgoing = logos[currentIndex];
                        currentIndex = (currentIndex + 1) % logos.length;
                        const incoming = logos[currentIndex];
                        outgoing.classList.remove("active");
                        outgoing.classList.add("leaving");
                        outgoing.setAttribute("aria-hidden", "true");
                        incoming.classList.remove("leaving", "resetting");
                        incoming.classList.add("active");
                        incoming.setAttribute("aria-hidden", "false");
                        schedule(() => {
                            outgoing.classList.add("resetting");
                            outgoing.classList.remove("leaving");
                        }, 600);
                        schedule(advanceLogo, 4000);
                    };
                    schedule(advanceLogo, 4000 + slotIndex * 350);
                });
            };
            startRotation();
            motionPreference.addEventListener("change", startRotation);
        })();
    </script>
    @endpush
</x-marc-layout>
