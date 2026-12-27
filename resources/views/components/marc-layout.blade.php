@props(['title', 'description'])

<!doctype html>
<html lang="en" class="scroll-smooth overflow-x-clip overscroll-y-none motion-reduce:scroll-auto">

<head>
    <title>{{ $title }}</title>

    <meta name="description" content="{{ $description }}" />
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover" />
    <meta name="color-scheme" content="light" />
    <meta name="robots" content="index, follow" />
    <meta property="og:type" content="website" />
    <meta property="og:site_name" content="Maroon Architects" />
    <meta property="og:title" content="Maroon Architects - Every detail, as you dreamt it." />
    <meta property="og:description"
        content="Architecture & interiors, detailed for homeowners and the builders who bring them to life. 100+ projects delivered across 6 cities." />
    <meta property="og:url" content="{{ url()->current() }}" />
    <meta property="og:image" content="https://maroon-architects.com/assets/hero.jpg" />
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:title" content="Maroon Architects - Architecture & Interior Design, Islamabad" />
    <meta name="twitter:description"
        content="Architecture & interiors, detailed for homeowners and the builders who bring them to life." />

    <link rel="canonical" href="{{ url()->current() }}" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link rel="preconnect" href="https://api.fontshare.com" />
    <link rel="preconnect" href="https://cdn.fontshare.com" crossorigin />
    <link rel="icon" type="image/png" href="assets/logos/favicon.png" />
    <link href="https://api.fontshare.com/v2/css?f[]=cabinet-grotesk@400,500,700&display=swap" rel="stylesheet" />
    <link
        href="https://fonts.googleapis.com/css2?family=Libre+Caslon+Text:ital,wght@0,400;0,700;1,400&family=Manrope:wght@400;500;600;700;800&display=swap"
        rel="stylesheet" />
    <!-- Theme: all CSS variables used by this page -->
    <link rel="stylesheet" href="assets/css/app.css" />

    <script type="application/ld+json">
      {
        "@@context": "https://schema.org",
        "@type": "ProfessionalService",
        "name": "Maroon Architects",
        "url": "https://maroon-architects.com/",
        "description": "Architecture and interior design studio in Islamabad. Ground-up residential and commercial design, interiors, hospitality concepts, master planning, adaptive reuse and advisory.",
        "slogan": "Every detail, as you dreamt it.",
        "address": {
          "@type": "PostalAddress",
          "addressLocality": "Islamabad",
          "addressCountry": "PK"
        },
        "areaServed": "Pakistan",
        "knowsAbout": [
          "Architecture",
          "Interior Design",
          "Hospitality Concepts",
          "Master Planning",
          "Adaptive Reuse"
        ]
      }
    </script>

    <!-- Tailwind CSS v3.4.17 via the Play CDN: all styling is Tailwind utilities in the markup;
         the CSS variables they use live in assets/css/app.css -->
    <script src="https://cdn.tailwindcss.com/3.4.17"></script>

    <script>
        // Tailwind theme: site fonts, plus the menu and WhatsApp button animations.
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ["Manrope", "system-ui", "sans-serif"],
                        serif: ["Libre Caslon Text", "Georgia", "serif"],
                        display: [
                            '"Cabinet Grotesk"',
                            "Manrope",
                            "system-ui",
                            "sans-serif",
                        ],
                    },
                    keyframes: {
                        "menu-in": {
                            from: {
                                opacity: "0",
                                transform: "translateY(-8px)"
                            },
                            to: {
                                opacity: "1",
                                transform: "none"
                            },
                        },
                        "pulse-ring": {
                            "0%": {
                                boxShadow: "0 0 0 0 rgba(0, 0, 0, .28)"
                            },
                            "70%": {
                                boxShadow: "0 0 0 14px rgba(0, 0, 0, 0)"
                            },
                            "100%": {
                                boxShadow: "0 0 0 0 rgba(0, 0, 0, 0)"
                            },
                        },
                    },
                    animation: {
                        "menu-in": "menu-in .3s ease",
                        "pulse-ring": "pulse-ring 2.6s infinite",
                    },
                },
            },
        };
    </script>
    @stack('head')
</head>

<body class="overflow-x-clip overscroll-y-none bg-white text-black antialiased selection:bg-black selection:text-white">
    <!-- ============ NAV ============ -->
    <header id="nav"
        class="group/nav pointer-events-none fixed inset-x-0 top-0 z-50 text-[color:var(--nav-text)] max-md:[transition:background-color_.35s_ease,box-shadow_.35s_ease] max-md:[&.scrolled]:pointer-events-auto max-md:[&.scrolled]:bg-white max-md:[&.scrolled]:[box-shadow:0_1px_0_rgba(0,0,0,.08)] max-md:[.about-open_&]:pointer-events-auto max-md:[.about-open_&]:bg-white max-md:[.about-open_&]:[box-shadow:0_1px_0_rgba(0,0,0,.08)] max-md:motion-reduce:[transition:none]">
        <div
            class="relative mx-auto flex max-w-[1400px] flex-wrap items-center justify-between px-4 pt-3 max-md:pb-3 md:block md:px-8 md:pt-[18px] lg:px-12">
            <a href="#home"
                class="pointer-events-auto relative isolate flex min-h-[44px] w-[172px] max-w-[calc(100%-72px)] shrink-0 items-center before:pointer-events-none before:absolute before:left-[calc(20.6%-24px)] before:right-[calc(20.6%-24px)] before:top-1/2 before:z-[-1] before:hidden before:h-12 before:-translate-y-1/2 before:rounded-full before:bg-white before:opacity-0 before:[transition:opacity_200ms_ease-out] group-[.scrolled]/nav:before:opacity-100 motion-reduce:before:[transition:none] md:before:block [.about-open_&]:before:opacity-100 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-current motion-reduce:transition-none md:absolute md:left-8 md:top-[23px] md:w-[150px] lg:left-12 lg:w-[190px]"
                aria-label="Maroon Architects - home">
                <span class="relative block aspect-[760/136] w-full" aria-hidden="true">
                    <img class="absolute inset-0 block h-full w-full object-contain max-md:object-left [transition:opacity_200ms_ease-out] group-[.scrolled]/nav:opacity-0 motion-reduce:[transition:none] [.about-open_&]:opacity-0"
                        src="assets/logos/marc-mark-only-white.webp" alt="Maroon Architects logo" width="760"
                        height="136" />
                    <img class="absolute inset-0 block h-full w-full object-contain max-md:object-left opacity-0 [transition:opacity_200ms_ease-out] group-[.scrolled]/nav:opacity-100 motion-reduce:[transition:none] [.about-open_&]:opacity-100"
                        src="assets/logos/marc-mark-only-maroon.webp" alt="Maroon Architects logo" width="760"
                        height="136" />
                </span>
            </a>
            <!-- Hamburger icon: mobile only, three horizontal bars. -->
            <button id="menuToggle"
                class="pointer-events-auto flex h-12 min-h-9 w-12 shrink-0 flex-col items-center justify-center gap-[5px] rounded-full bg-[color:var(--nav-bg)] border border-[color:var(--nav-border)] [box-shadow:inset_0_1px_0_rgba(255,255,255,.30)] [backdrop-filter:blur(20px)_saturate(170%)] [transition:background-color_.35s_ease,border-color_.35s_ease,box-shadow_.35s_ease] hover:border-[#4d0e12] hover:bg-[#4d0e12] hover:text-white focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-current motion-reduce:[transition:none] md:hidden"
                type="button" aria-label="Open menu" aria-expanded="false" aria-controls="primary-menu">
                <span
                    class="block h-0.5 w-[22px] rounded-[2px] bg-current [transition:transform_.3s_ease,opacity_.25s_ease] motion-reduce:[transition:none] group-[.menu-open]/nav:translate-y-[7px] group-[.menu-open]/nav:rotate-45"
                    aria-hidden="true"></span>
                <span
                    class="block h-0.5 w-[22px] rounded-[2px] bg-current [transition:transform_.3s_ease,opacity_.25s_ease] motion-reduce:[transition:none] group-[.menu-open]/nav:opacity-0"
                    aria-hidden="true"></span>
                <span
                    class="block h-0.5 w-[22px] rounded-[2px] bg-current [transition:transform_.3s_ease,opacity_.25s_ease] motion-reduce:[transition:none] group-[.menu-open]/nav:-translate-y-[7px] group-[.menu-open]/nav:-rotate-45"
                    aria-hidden="true"></span>
            </button>
            <nav id="primary-menu"
                class="group/pill relative isolate order-3 mt-2.5 hidden flex-[0_0_100%] flex-col items-stretch gap-0.5 rounded-3xl bg-[color:var(--nav-panel)] p-2 border border-[color:var(--nav-border)] [box-shadow:var(--nav-shadow),inset_0_1px_0_rgba(255,255,255,.30)] [backdrop-filter:blur(24px)_saturate(170%)] [transition:background-color_.35s_ease,border-color_.35s_ease,box-shadow_.35s_ease,color_.35s_ease] group-[.menu-open]/nav:flex group-[.menu-open]/nav:animate-menu-in motion-reduce:animate-none motion-reduce:[transition:none] md:mx-auto md:mt-0 md:flex md:w-fit md:animate-none md:flex-row md:items-center md:rounded-full md:bg-[color:var(--nav-bg)] md:p-1.5"
                aria-label="Primary">
                <span
                    class="nav-indicator pointer-events-none absolute left-0 top-0 z-0 h-0 w-0 rounded-2xl border border-[color:var(--nav-pill-border)] bg-[color:var(--nav-pill)] opacity-0 [transition:transform_.5s_cubic-bezier(.22,1.25,.36,1),width_.5s_cubic-bezier(.22,1.25,.36,1),height_.35s_ease,opacity_.25s_ease,background-color_.25s_ease,border-color_.25s_ease] group-has-[.nav-link:hover]/pill:border-[#4d0e12] group-has-[.nav-link:hover]/pill:bg-[#4d0e12] group-has-[.nav-link:focus-visible]/pill:border-[#4d0e12] group-has-[.nav-link:focus-visible]/pill:bg-[#4d0e12] motion-reduce:[transition:none] md:rounded-full"
                    aria-hidden="true"></span>
                <a class="nav-link group/link pointer-events-auto relative z-[1] inline-flex min-h-[52px] w-full items-center justify-start whitespace-nowrap rounded-2xl border border-transparent px-[18px] py-3.5 text-[16px] font-medium leading-none opacity-[.92] [transition:background-color_.25s_ease,border-color_.25s_ease,color_.2s_ease,opacity_.3s_ease] hover:border-[#4d0e12] hover:bg-[#4d0e12] hover:text-white hover:opacity-100 hover:[transition-delay:0s,0s,.08s,0s] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-current focus-visible:[transition-delay:0s,0s,.08s,0s] [&.active]:border-[color:var(--nav-pill-border)] [&.active]:bg-[color:var(--nav-pill)] [&.active]:font-semibold [&.active]:opacity-100 group-[.nav-enhanced]/nav:hover:border-transparent group-[.nav-enhanced]/nav:hover:bg-transparent group-[.nav-enhanced]/nav:hover:text-white group-[.nav-enhanced]/nav:[&.active]:border-transparent group-[.nav-enhanced]/nav:[&.active]:bg-transparent group-[.nav-enhanced]/nav:focus-visible:text-white [@media(hover:hover)_and_(min-width:768px)]:group-hover/pill:[&:not(:hover)]:opacity-50 [@media(hover:hover)_and_(min-width:768px)]:group-focus-within/pill:[&:not(:focus-visible)]:opacity-50 motion-reduce:[transition:none] md:min-h-[44px] md:w-auto md:justify-center md:rounded-full md:px-3.5 md:py-3 md:text-[14px] lg:px-5 lg:text-[15px] min-[1200px]:px-6 active"
                    data-nav="home" aria-current="true" href="#home"><span
                        class="block h-[1.3em] overflow-hidden"><span
                            class="flex flex-col [transition:transform_.38s_cubic-bezier(.22,1,.36,1)] group-hover/link:-translate-y-[1.3em] group-focus-visible/link:-translate-y-[1.3em] motion-reduce:[transition:none] motion-reduce:group-hover/link:transform-none motion-reduce:group-focus-visible/link:transform-none [&>span]:block [&>span]:h-[1.3em] [&>span]:leading-[1.3]"><span>Home</span><span
                                aria-hidden="true">Home</span></span></span></a>
                <a class="nav-link group/link pointer-events-auto relative z-[1] inline-flex min-h-[52px] w-full items-center justify-start whitespace-nowrap rounded-2xl border border-transparent px-[18px] py-3.5 text-[16px] font-medium leading-none opacity-[.92] [transition:background-color_.25s_ease,border-color_.25s_ease,color_.2s_ease,opacity_.3s_ease] hover:border-[#4d0e12] hover:bg-[#4d0e12] hover:text-white hover:opacity-100 hover:[transition-delay:0s,0s,.08s,0s] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-current focus-visible:[transition-delay:0s,0s,.08s,0s] [&.active]:border-[color:var(--nav-pill-border)] [&.active]:bg-[color:var(--nav-pill)] [&.active]:font-semibold [&.active]:opacity-100 group-[.nav-enhanced]/nav:hover:border-transparent group-[.nav-enhanced]/nav:hover:bg-transparent group-[.nav-enhanced]/nav:hover:text-white group-[.nav-enhanced]/nav:[&.active]:border-transparent group-[.nav-enhanced]/nav:[&.active]:bg-transparent group-[.nav-enhanced]/nav:focus-visible:text-white [@media(hover:hover)_and_(min-width:768px)]:group-hover/pill:[&:not(:hover)]:opacity-50 [@media(hover:hover)_and_(min-width:768px)]:group-focus-within/pill:[&:not(:focus-visible)]:opacity-50 motion-reduce:[transition:none] md:min-h-[44px] md:w-auto md:justify-center md:rounded-full md:px-3.5 md:py-3 md:text-[14px] lg:px-5 lg:text-[15px] min-[1200px]:px-6"
                    data-nav="projects" href="#projects"><span class="block h-[1.3em] overflow-hidden"><span
                            class="flex flex-col [transition:transform_.38s_cubic-bezier(.22,1,.36,1)] group-hover/link:-translate-y-[1.3em] group-focus-visible/link:-translate-y-[1.3em] motion-reduce:[transition:none] motion-reduce:group-hover/link:transform-none motion-reduce:group-focus-visible/link:transform-none [&>span]:block [&>span]:h-[1.3em] [&>span]:leading-[1.3]"><span>Projects</span><span
                                aria-hidden="true">Projects</span></span></span></a>
                <a class="nav-link group/link pointer-events-auto relative z-[1] inline-flex min-h-[52px] w-full items-center justify-start whitespace-nowrap rounded-2xl border border-transparent px-[18px] py-3.5 text-[16px] font-medium leading-none opacity-[.92] [transition:background-color_.25s_ease,border-color_.25s_ease,color_.2s_ease,opacity_.3s_ease] hover:border-[#4d0e12] hover:bg-[#4d0e12] hover:text-white hover:opacity-100 hover:[transition-delay:0s,0s,.08s,0s] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-current focus-visible:[transition-delay:0s,0s,.08s,0s] [&.active]:border-[color:var(--nav-pill-border)] [&.active]:bg-[color:var(--nav-pill)] [&.active]:font-semibold [&.active]:opacity-100 group-[.nav-enhanced]/nav:hover:border-transparent group-[.nav-enhanced]/nav:hover:bg-transparent group-[.nav-enhanced]/nav:hover:text-white group-[.nav-enhanced]/nav:[&.active]:border-transparent group-[.nav-enhanced]/nav:[&.active]:bg-transparent group-[.nav-enhanced]/nav:focus-visible:text-white [@media(hover:hover)_and_(min-width:768px)]:group-hover/pill:[&:not(:hover)]:opacity-50 [@media(hover:hover)_and_(min-width:768px)]:group-focus-within/pill:[&:not(:focus-visible)]:opacity-50 motion-reduce:[transition:none] md:min-h-[44px] md:w-auto md:justify-center md:rounded-full md:px-3.5 md:py-3 md:text-[14px] lg:px-5 lg:text-[15px] min-[1200px]:px-6"
                    data-nav="services" href="#services"><span class="block h-[1.3em] overflow-hidden"><span
                            class="flex flex-col [transition:transform_.38s_cubic-bezier(.22,1,.36,1)] group-hover/link:-translate-y-[1.3em] group-focus-visible/link:-translate-y-[1.3em] motion-reduce:[transition:none] motion-reduce:group-hover/link:transform-none motion-reduce:group-focus-visible/link:transform-none [&>span]:block [&>span]:h-[1.3em] [&>span]:leading-[1.3]"><span>Services</span><span
                                aria-hidden="true">Services</span></span></span></a>
                <a class="nav-link group/link pointer-events-auto relative z-[1] inline-flex min-h-[52px] w-full items-center justify-start whitespace-nowrap rounded-2xl border border-transparent px-[18px] py-3.5 text-[16px] font-medium leading-none opacity-[.92] [transition:background-color_.25s_ease,border-color_.25s_ease,color_.2s_ease,opacity_.3s_ease] hover:border-[#4d0e12] hover:bg-[#4d0e12] hover:text-white hover:opacity-100 hover:[transition-delay:0s,0s,.08s,0s] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-current focus-visible:[transition-delay:0s,0s,.08s,0s] [&.active]:border-[color:var(--nav-pill-border)] [&.active]:bg-[color:var(--nav-pill)] [&.active]:font-semibold [&.active]:opacity-100 group-[.nav-enhanced]/nav:hover:border-transparent group-[.nav-enhanced]/nav:hover:bg-transparent group-[.nav-enhanced]/nav:hover:text-white group-[.nav-enhanced]/nav:[&.active]:border-transparent group-[.nav-enhanced]/nav:[&.active]:bg-transparent group-[.nav-enhanced]/nav:focus-visible:text-white [@media(hover:hover)_and_(min-width:768px)]:group-hover/pill:[&:not(:hover)]:opacity-50 [@media(hover:hover)_and_(min-width:768px)]:group-focus-within/pill:[&:not(:focus-visible)]:opacity-50 motion-reduce:[transition:none] md:min-h-[44px] md:w-auto md:justify-center md:rounded-full md:px-3.5 md:py-3 md:text-[14px] lg:px-5 lg:text-[15px] min-[1200px]:px-6"
                    data-nav="about" href="#about"><span class="block h-[1.3em] overflow-hidden"><span
                            class="flex flex-col [transition:transform_.38s_cubic-bezier(.22,1,.36,1)] group-hover/link:-translate-y-[1.3em] group-focus-visible/link:-translate-y-[1.3em] motion-reduce:[transition:none] motion-reduce:group-hover/link:transform-none motion-reduce:group-focus-visible/link:transform-none [&>span]:block [&>span]:h-[1.3em] [&>span]:leading-[1.3]"><span>About</span><span
                                aria-hidden="true">About</span></span></span></a>
                <a class="nav-link group/link pointer-events-auto relative z-[1] inline-flex min-h-[52px] w-full items-center justify-start whitespace-nowrap rounded-2xl border border-transparent px-[18px] py-3.5 text-[16px] font-medium leading-none opacity-[.92] [transition:background-color_.25s_ease,border-color_.25s_ease,color_.2s_ease,opacity_.3s_ease] hover:border-[#4d0e12] hover:bg-[#4d0e12] hover:text-white hover:opacity-100 hover:[transition-delay:0s,0s,.08s,0s] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-current focus-visible:[transition-delay:0s,0s,.08s,0s] [&.active]:border-[color:var(--nav-pill-border)] [&.active]:bg-[color:var(--nav-pill)] [&.active]:font-semibold [&.active]:opacity-100 group-[.nav-enhanced]/nav:hover:border-transparent group-[.nav-enhanced]/nav:hover:bg-transparent group-[.nav-enhanced]/nav:hover:text-white group-[.nav-enhanced]/nav:[&.active]:border-transparent group-[.nav-enhanced]/nav:[&.active]:bg-transparent group-[.nav-enhanced]/nav:focus-visible:text-white [@media(hover:hover)_and_(min-width:768px)]:group-hover/pill:[&:not(:hover)]:opacity-50 [@media(hover:hover)_and_(min-width:768px)]:group-focus-within/pill:[&:not(:focus-visible)]:opacity-50 motion-reduce:[transition:none] md:min-h-[44px] md:w-auto md:justify-center md:rounded-full md:px-3.5 md:py-3 md:text-[14px] lg:px-5 lg:text-[15px] min-[1200px]:px-6"
                    data-nav="blogs" href="#blogs"><span class="block h-[1.3em] overflow-hidden"><span
                            class="flex flex-col [transition:transform_.38s_cubic-bezier(.22,1,.36,1)] group-hover/link:-translate-y-[1.3em] group-focus-visible/link:-translate-y-[1.3em] motion-reduce:[transition:none] motion-reduce:group-hover/link:transform-none motion-reduce:group-focus-visible/link:transform-none [&>span]:block [&>span]:h-[1.3em] [&>span]:leading-[1.3]"><span>Blogs</span><span
                                aria-hidden="true">Blogs</span></span></span></a>
            </nav>
            <!-- Contact Now: top-right, outside the pill, desktop only, white bg /
         black text, opens WhatsApp (dummy number). Hidden on mobile.
         On hover the maroon fill slides up, then the button's own bg turns
         maroon too, so no white edge shows (same as Chat on WhatsApp). -->
            <a class="group/contact pointer-events-auto relative isolate hidden h-11 min-h-9 items-center gap-1.5 overflow-hidden whitespace-nowrap rounded-full border border-white bg-white px-5 text-[14px] font-semibold leading-none text-black [box-shadow:0_8px_24px_rgba(0,0,0,.20)] [transition:color_.25s_ease_.1s,border-color_.35s_ease,box-shadow_.35s_ease,transform_.25s_ease] before:absolute before:inset-0 before:z-[-1] before:translate-y-[102%] before:rounded-[inherit] before:bg-[#4d0e12] before:[transition:transform_.45s_cubic-bezier(.22,1,.36,1)] hover:-translate-y-px hover:border-[#4d0e12] hover:bg-[#4d0e12] hover:[transition:color_.25s_ease_.1s,border-color_.35s_ease,box-shadow_.35s_ease,transform_.25s_ease,background-color_0s_linear_.45s] hover:text-white hover:before:translate-y-0 focus-visible:-translate-y-px focus-visible:border-[#4d0e12] focus-visible:bg-[#4d0e12] focus-visible:[transition:color_.25s_ease_.1s,border-color_.35s_ease,box-shadow_.35s_ease,transform_.25s_ease,background-color_0s_linear_.45s] focus-visible:text-white focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-current focus-visible:before:translate-y-0 group-[.scrolled]/nav:border-black/[.12] group-[.scrolled]/nav:hover:border-[#4d0e12] group-[.scrolled]/nav:focus-visible:border-[#4d0e12] group-[.scrolled]/nav:[box-shadow:0_4px_16px_rgba(0,0,0,.10)] motion-reduce:[transition:none] motion-reduce:before:[transition:none] motion-reduce:hover:transform-none motion-reduce:hover:[transition:none] motion-reduce:focus-visible:[transition:none] md:absolute md:right-8 md:top-[25px] md:inline-flex lg:right-12"
                href="https://wa.me/923000000000?text=Assalamualaikum%20Maroon%20Architects%2C%20I%27d%20like%20to%20discuss%20a%20project."
                target="_blank" rel="noopener">Contact Now
                <svg class="[transition:transform_.35s_cubic-bezier(.22,1,.36,1)] group-hover/contact:translate-x-0.5 group-hover/contact:-translate-y-0.5 group-focus-visible/contact:translate-x-0.5 group-focus-visible/contact:-translate-y-0.5 motion-reduce:[transition:none]"
                    width="14" height="14" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M7 17L17 7M9 7h8v8" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"
                        stroke-linejoin="round" />
                </svg>
            </a>
        </div>
    </header>

    {{ $slot }}

    <!-- ============ FOOTER ============ -->
    <footer class="bg-white">
        <div class="mx-auto flex max-w-[1384px] flex-wrap items-center justify-between gap-3 px-6 py-5 md:px-16 xl:px-20"
            style="padding-top: 1rem; padding-bottom: 1rem">
            <div class="inline-flex flex-wrap items-center gap-2.5">
                <img class="w-16 shrink-0" src="assets/logos/marc-mark-only-maroon.webp" alt=""
                    width="2824" height="860" decoding="async" />
                <p class="text-sm font-semibold">Maroon Architects @ 2026</p>
            </div>
            <!-- Replace href="#" with real social profile URLs before going live. -->
            <nav class="flex items-center gap-1" aria-label="Social media">
                <a href="#" aria-label="Maroon Architects on LinkedIn"
                    class="grid h-10 min-h-9 w-10 place-items-center rounded-full text-black transition hover:bg-[#4d0e12] hover:text-white">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="currentColor"
                        aria-hidden="true">
                        <path
                            d="M4.98 3.5C4.98 4.88 3.87 6 2.5 6S0 4.88 0 3.5 1.12 1 2.5 1s2.48 1.12 2.48 2.5zM.22 8.09h4.56V23H.22V8.09zM8.34 8.09h4.37v2.04h.06c.61-1.15 2.1-2.37 4.32-2.37 4.62 0 5.47 3.04 5.47 7v8.24h-4.55v-7.3c0-1.74-.03-3.99-2.43-3.99-2.44 0-2.81 1.9-2.81 3.86V23H8.34V8.09z" />
                    </svg>
                </a>
                <a href="#" aria-label="Maroon Architects on YouTube"
                    class="grid h-10 min-h-9 w-10 place-items-center rounded-full text-black transition hover:bg-[#4d0e12] hover:text-white">
                    <svg width="19" height="19" viewBox="0 0 24 24" fill="currentColor"
                        aria-hidden="true">
                        <path
                            d="M23.5 6.19a3.02 3.02 0 0 0-2.12-2.14C19.5 3.55 12 3.55 12 3.55s-7.5 0-9.38.5A3.02 3.02 0 0 0 .5 6.19C0 8.07 0 12 0 12s0 3.93.5 5.81a3.02 3.02 0 0 0 2.12 2.14c1.88.5 9.38.5 9.38.5s7.5 0 9.38-.5a3.02 3.02 0 0 0 2.12-2.14C24 15.93 24 12 24 12s0-3.93-.5-5.81zM9.55 15.57V8.43L15.82 12l-6.27 3.57z" />
                    </svg>
                </a>
                <a href="#" aria-label="Maroon Architects on Instagram"
                    class="grid h-10 min-h-9 w-10 place-items-center rounded-full text-black transition hover:bg-[#4d0e12] hover:text-white">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" aria-hidden="true">
                        <rect x="2.5" y="2.5" width="19" height="19" rx="5.5" />
                        <circle cx="12" cy="12" r="4.2" />
                        <circle cx="17.6" cy="6.4" r="1.15" fill="currentColor" stroke="none" />
                    </svg>
                </a>
                <a href="#" aria-label="Maroon Architects on Facebook"
                    class="grid h-10 min-h-9 w-10 place-items-center rounded-full text-black transition hover:bg-[#4d0e12] hover:text-white">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="currentColor"
                        aria-hidden="true">
                        <path
                            d="M24 12.07C24 5.4 18.63 0 12 0S0 5.4 0 12.07C0 18.1 4.39 23.09 10.13 24v-8.44H7.08v-3.49h3.04V9.41c0-3.02 1.8-4.7 4.54-4.7 1.31 0 2.68.24 2.68.24v2.97h-1.51c-1.49 0-1.96.93-1.96 1.89v2.26h3.33l-.53 3.49h-2.8V24C19.61 23.09 24 18.1 24 12.07z" />
                    </svg>
                </a>
            </nav>
        </div>
    </footer>

    <!-- Floating WhatsApp -->
    <a href="https://wa.me/923000000000?text=Assalamualaikum%20Maroon%20Architects%2C%20I%27d%20like%20to%20discuss%20a%20project."
        target="_blank" rel="noopener" aria-label="Chat with Maroon Architects on WhatsApp"
        class="wa-float fixed right-5 z-50 hidden h-14 min-h-9 w-14 animate-pulse-ring place-items-center rounded-full bg-black text-white shadow-xl transition hover:bg-[#4d0e12] motion-reduce:animate-none [&.show]:grid"
        style="
        bottom: max(
          1.25rem,
          calc(env(safe-area-inset-bottom, 0px) + 1rem),
          calc(var(--bottom-padding, 0px) + 1rem)
        );
      ">
        <svg width="26" height="26" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
            <path
                d="M17.47 14.38c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.65.07-.3-.15-1.25-.46-2.39-1.47-.88-.79-1.47-1.76-1.65-2.06-.17-.3-.02-.46.13-.61.14-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.03-.52-.07-.15-.67-1.62-.92-2.22-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.8.37-.27.3-1.04 1.02-1.04 2.5 0 1.47 1.07 2.89 1.22 3.09.15.2 2.11 3.22 5.1 4.51.71.31 1.27.49 1.7.63.72.23 1.37.2 1.88.12.58-.09 1.76-.72 2.01-1.41.25-.7.25-1.29.17-1.41-.07-.13-.27-.2-.57-.35zM12.05 21.79h-.01a9.87 9.87 0 0 1-5.03-1.38l-.36-.21-3.74.98 1-3.65-.24-.37a9.86 9.86 0 0 1-1.51-5.26c0-5.45 4.44-9.88 9.9-9.88a9.82 9.82 0 0 1 6.99 2.9 9.82 9.82 0 0 1 2.9 7c0 5.45-4.44 9.87-9.9 9.87zm8.42-18.3A11.82 11.82 0 0 0 12.05 0C5.5 0 .16 5.34.16 11.9c0 2.1.55 4.14 1.59 5.95L.06 24l6.3-1.65a11.9 11.9 0 0 0 5.68 1.45h.01c6.55 0 11.89-5.34 11.89-11.9 0-3.18-1.24-6.16-3.47-8.41z" />
        </svg>
    </a>

    <script>
        // Floating glass nav: frosted over the hero, light glass after scrolling
        // past it (dark text for readability). Floating WhatsApp likewise appears
        // only after the hero, never over it. The active menu pill follows scroll.
        var nav = document.getElementById("nav");
        var waFloat = document.querySelector(".wa-float");
        var navLinks = document.querySelectorAll("[data-nav]");
        var navSections = ["home", "projects", "services"].map(function(id) {
            return {
                id: id,
                el: document.getElementById(id)
            };
        });
        var activeNavId = "home";
        var navMenu = document.getElementById("primary-menu");
        var navIndicator = navMenu.querySelector(".nav-indicator");
        var navHoverLink = null;

        function moveNavIndicator(link) {
            if (!link || !navIndicator) return;
            navIndicator.style.width = link.offsetWidth + "px";
            navIndicator.style.height = link.offsetHeight + "px";
            navIndicator.style.transform =
                "translate(" + link.offsetLeft + "px," + link.offsetTop + "px)";
            navIndicator.style.opacity = link.offsetWidth ? "1" : "0";
        }

        function resetNavIndicator() {
            navHoverLink = null;
            moveNavIndicator(nav.querySelector("[data-nav].active"));
        }
        nav.classList.add("nav-enhanced");

        function setActiveNav(id) {
            if (id === activeNavId && nav.querySelector("[data-nav].active"))
                return;
            activeNavId = id;
            navLinks.forEach(function(link) {
                var isActive = link.dataset.nav === id;
                link.classList.toggle("active", isActive);
                if (isActive) link.setAttribute("aria-current", "true");
                else link.removeAttribute("aria-current");
            });
            if (!navHoverLink) resetNavIndicator();
        }
        navLinks.forEach(function(link) {
            link.addEventListener("mouseenter", function() {
                navHoverLink = link;
                moveNavIndicator(link);
            });
            link.addEventListener("focus", function() {
                navHoverLink = link;
                moveNavIndicator(link);
            });
        });
        navMenu.addEventListener("mouseover", function(e) {
            if (!e.target.closest(".nav-link")) resetNavIndicator();
        });
        navMenu.addEventListener("mouseleave", resetNavIndicator);
        navMenu.addEventListener("focusout", function(e) {
            if (!navMenu.contains(e.relatedTarget)) resetNavIndicator();
        });
        // Mobile hamburger menu: tap the three-bar icon to open the glass dropdown
        // (bars morph into an X), tap again / tap a link / tap outside / Escape
        // to close it. Desktop never shows the hamburger, so this is inert there.
        var hamburger = document.getElementById("menuToggle");

        function closeMenu() {
            if (!nav.classList.contains("menu-open")) return;
            nav.classList.remove("menu-open");
            hamburger.setAttribute("aria-expanded", "false");
            hamburger.setAttribute("aria-label", "Open menu");
        }
        hamburger.addEventListener("click", function() {
            var open = nav.classList.toggle("menu-open");
            hamburger.setAttribute("aria-expanded", open ? "true" : "false");
            hamburger.setAttribute("aria-label", open ? "Close menu" : "Open menu");
            if (open) requestAnimationFrame(resetNavIndicator);
        });
        document.addEventListener("click", function(e) {
            if (nav.classList.contains("menu-open") && !nav.contains(e.target))
                closeMenu();
        });
        document.addEventListener("keydown", function(e) {
            if (e.key === "Escape" && nav.classList.contains("menu-open")) {
                closeMenu();
                hamburger.focus();
            }
        });
        window.addEventListener("resize", function() {
            if (window.innerWidth >= 768) closeMenu();
            onScroll();
            requestAnimationFrame(function() {
                moveNavIndicator(
                    navHoverLink || nav.querySelector("[data-nav].active"),
                );
            });
        });
        if (document.fonts && document.fonts.ready)
            document.fonts.ready.then(function() {
                if (!navHoverLink) resetNavIndicator();
            });
        window.addEventListener("load", function() {
            if (!navHoverLink) resetNavIndicator();
        });
        navLinks.forEach(function(link) {
            link.addEventListener("click", function() {
                setActiveNav(link.dataset.nav);
                closeMenu();
            });
        });

        function onScroll() {
            if (document.body.classList.contains("about-open")) {
                nav.classList.add("scrolled");
                if (waFloat) waFloat.classList.toggle("show", window.scrollY > 240);
                return;
            }
            var pastHero = window.scrollY > window.innerHeight * 0.72;
            // On mobile the nav turns white as soon as the page scrolls a little.
            var isMobile = window.matchMedia("(max-width: 767px)").matches;
            nav.classList.toggle("scrolled", isMobile ? window.scrollY > 16 : pastHero);
            if (waFloat) waFloat.classList.toggle("show", pastHero);
            var current = "home";
            navSections.forEach(function(section) {
                if (
                    section.el &&
                    section.el.getBoundingClientRect().top <= window.innerHeight * 0.4
                )
                    current = section.id;
            });
            setActiveNav(current);
        }
        window.addEventListener("scroll", onScroll, {
            passive: true
        });
        onScroll();
        resetNavIndicator();
    </script>
    @stack('scripts')
</body>

</html>
