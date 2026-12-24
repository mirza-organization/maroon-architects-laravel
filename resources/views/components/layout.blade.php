@props(['title', 'description'])

<!DOCTYPE html>
<html lang="en" class="scroll-smooth motion-reduce:scroll-auto">

<head>
    <title>{{ $title }}</title>

    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover" />
    <meta name="color-scheme" content="light" />
    <meta name="description" content="{{ $description }}" />
    <meta name="robots" content="index, follow" />
    <meta property="og:type" content="website" />
    <meta property="og:site_name" content="{{ config('sitedetails.name') }}" />
    <meta property="og:title" content="{{ $title }}" />
    <meta property="og:description" content="{{ $description }}" />
    <meta property="og:url" content="{{ url()->current() }}" />
    <meta property="og:image" content="{{ asset('images/hero.webp') }}" />
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:title" content="{{ $title }}" />
    <meta name="twitter:description" content="{{ $description }}" />

    <link rel="icon" href="data:," />
    <link rel="canonical" href="{{ url()->current() }}" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://api.fontshare.com">
    <link rel="preconnect" href="https://cdn.fontshare.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Libre+Caslon+Text:ital,wght@0,400;0,700;1,400&family=Manrope:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link href="https://api.fontshare.com/v2/css?f[]=cabinet-grotesk@400,500,700&amp;display=swap" rel="stylesheet">

    <!-- Website theme: colors and fonts from resources/css/app.css -->
    <style type="text/tailwindcss">
        {!! file_get_contents(resource_path('css/app.css')) !!}
    </style>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4.3.3"></script>
</head>

<body
    class="bg-white font-(family-name:--standard-para-fonts) text-(--standard-text-color) antialiased selection:bg-(--standard-royal-purple) selection:text-(--standard-light-text-color)">

    <!-- ============ NAV ============ -->
    <header id="nav"
        class="group/nav pointer-events-none fixed inset-x-0 top-0 z-50 pb-3 text-(--standard-text-color) transition-[background-color] duration-300 ease-[ease] max-lg:data-scrolled:pointer-events-auto max-lg:data-scrolled:bg-white">
        <div
            class="relative mx-auto flex max-w-[1384px] flex-wrap items-center justify-between px-[clamp(24px,5.5556vw,80px)] pt-3 lg:grid lg:grid-cols-[minmax(0,1fr)_auto_minmax(0,1fr)] lg:gap-3 lg:pt-4.5">
            <a href="{{ route('home') }}#home"
                class="pointer-events-auto flex min-h-9 items-center gap-[9px] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-current lg:gap-2.5 lg:justify-self-start"
                aria-label="{{ config('sitedetails.name') }} home">
                <span
                    class="grid size-[34px] shrink-0 place-items-center rounded-[9px] bg-linear-to-br from-(--standard-teal-blue) to-(--standard-royal-purple) font-(family-name:--standard-subheading-fonts) text-[15px] leading-none font-bold text-(--standard-light-text-color) lg:size-9 lg:rounded-[10px] lg:text-[16px]">
                    D
                </span>
                <span>
                    <span
                        class="block text-[13px] leading-tight font-extrabold tracking-[.18em] text-(--standard-royal-purple) lg:text-[14px]">
                        <span class="text-(--standard-teal-blue)">DOCS</span>&amp;BIZ
                    </span>
                    <span class="block text-[9px] leading-tight font-semibold tracking-[.2em]">TYPING SERVICES</span>
                </span>
            </a>
            <!-- Burger icon: mobile only, three horizontal bars. -->
            <button id="menuToggle"
                class="pointer-events-auto flex size-12 shrink-0 cursor-pointer flex-col items-center justify-center gap-[5px] rounded-full bg-white/72 backdrop-blur-[20px] backdrop-saturate-170 transition-[background-color,border-color,color] duration-350 ease-[ease] hover:border-(--standard-royal-purple) hover:bg-(--standard-royal-purple) hover:text-(--standard-light-text-color) focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-current motion-reduce:transition-none lg:hidden"
                type="button" aria-label="Open menu" aria-expanded="false" aria-controls="primary-menu">
                <span
                    class="block h-0.5 w-[22px] rounded-xs bg-current transition-transform duration-300 ease-[ease] group-data-menu-open/nav:translate-y-[7px] group-data-menu-open/nav:rotate-45 motion-reduce:transition-none"
                    aria-hidden="true"></span>
                <span
                    class="block h-0.5 w-[22px] rounded-xs bg-current transition-opacity duration-250 ease-[ease] group-data-menu-open/nav:opacity-0 motion-reduce:transition-none"
                    aria-hidden="true"></span>
                <span
                    class="block h-0.5 w-[22px] rounded-xs bg-current transition-transform duration-300 ease-[ease] group-data-menu-open/nav:-translate-y-[7px] group-data-menu-open/nav:-rotate-45 motion-reduce:transition-none"
                    aria-hidden="true"></span>
            </button>
            <nav id="primary-menu"
                class="group/pill pointer-events-none invisible absolute inset-x-[clamp(24px,5.5556vw,80px)] top-[calc(100%_+_10px)] isolate flex max-h-[calc(100dvh_-_92px)] origin-top -translate-y-2 scale-98 flex-col items-stretch gap-1 overflow-auto rounded-3xl border border-black/9 bg-white/88 p-2 text-base leading-[1.2] font-medium whitespace-nowrap opacity-0 shadow-[0_14px_40px_rgba(0,0,0,.14),inset_0_1px_0_rgba(255,255,255,.3)] backdrop-blur-[24px] backdrop-saturate-170 [transition:opacity_.2s_ease,translate_.28s_cubic-bezier(.22,1,.36,1),scale_.28s_cubic-bezier(.22,1,.36,1),visibility_0s_linear_.28s] group-data-menu-open/nav:pointer-events-auto group-data-menu-open/nav:visible group-data-menu-open/nav:translate-none group-data-menu-open/nav:scale-none group-data-menu-open/nav:opacity-100 group-data-menu-open/nav:delay-0 motion-reduce:transition-none lg:pointer-events-auto lg:visible lg:relative lg:inset-auto lg:max-h-none lg:w-max lg:translate-none lg:scale-none lg:flex-row lg:items-center lg:gap-0.5 lg:overflow-visible lg:rounded-full lg:bg-white/60 lg:p-1.5 lg:text-[14px] lg:opacity-100 lg:[transition:background-color_.3s_ease] lg:group-data-scrolled/nav:bg-white/80 min-[75rem]:text-[15px]"
                aria-label="Primary">
                <span id="navIndicator"
                    class="pointer-events-none absolute top-0 left-0 z-0 hidden size-0 rounded-full bg-(--standard-royal-purple) opacity-0 [transition:transform_.32s_cubic-bezier(.25,.8,.25,1),width_.32s_cubic-bezier(.25,.8,.25,1),height_.22s_ease,opacity_.18s_ease] motion-reduce:transition-none lg:block"
                    aria-hidden="true"></span>
                @foreach (['home' => 'Home', 'about' => 'About', 'services' => 'Services', 'process' => 'Process'] as $section => $label)
                    <a class="group/link relative z-1 inline-flex min-h-12 w-full items-center justify-start rounded-2xl border border-transparent px-4 py-3 [transition:background-color_.22s_ease,border-color_.22s_ease,color_.18s_ease,opacity_.2s_ease] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-current motion-reduce:transition-none max-lg:focus-visible:bg-(--standard-royal-purple) max-lg:focus-visible:text-(--standard-light-text-color) max-lg:aria-[current=true]:border-(--standard-royal-purple) max-lg:aria-[current=true]:bg-(--standard-royal-purple) max-lg:aria-[current=true]:text-(--standard-light-text-color) lg:min-h-[42px] lg:w-auto lg:justify-center lg:rounded-full lg:px-[15px] lg:py-2.5 lg:data-is-target:text-(--standard-light-text-color) lg:pointer-fine:not-data-is-target:group-hover/pill:opacity-80 min-[75rem]:px-5"
                        data-nav="{{ $section }}" @if ($section === 'home' && request()->routeIs('home')) aria-current="true" @endif
                        href="{{ route('home') }}#{{ $section }}">
                        <span class="block h-[1.3em] overflow-hidden">
                            <span
                                class="flex flex-col transition-transform duration-280 ease-[cubic-bezier(.22,1,.36,1)] *:h-[1.3em] *:shrink-0 *:leading-[1.3] motion-reduce:transition-none lg:pointer-fine:motion-safe:group-hover/link:-translate-y-[1.3em] lg:pointer-fine:motion-safe:group-focus-visible/link:-translate-y-[1.3em]">
                                <span>{{ $label }}</span>
                                <span aria-hidden="true">{{ $label }}</span>
                            </span>
                        </span>
                    </a>
                @endforeach
                <!-- Contact Now inside the dropdown: mobile only. -->
                <a class="relative z-1 inline-flex min-h-12 w-full items-center justify-start rounded-2xl px-4 py-3 [transition:background-color_.22s_ease,color_.18s_ease,opacity_.2s_ease] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-current motion-reduce:transition-none max-lg:focus-visible:bg-(--standard-royal-purple) max-lg:focus-visible:text-(--standard-light-text-color) max-lg:aria-current:bg-(--standard-royal-purple) max-lg:aria-current:text-(--standard-light-text-color) lg:hidden"
                    @if (request()->routeIs('contact')) aria-current="true" @endif href="{{ route('contact') }}">
                    Contact Now
                </a>
            </nav>
            <!-- Contact Now: top-right, outside the nav-pill, desktop only. -->
            <a class="group/contact pointer-events-auto relative isolate hidden h-11 items-center gap-1.5 overflow-hidden rounded-full bg-(--standard-royal-purple) px-5 text-sm leading-none font-semibold whitespace-nowrap text-(--standard-light-text-color) shadow-[0_4px_16px_rgba(0,0,0,.1)] [transition:background-color_.25s_ease_.2s,translate_.25s_ease] before:absolute before:inset-0 before:-z-1 before:translate-y-[102%] before:rounded-[inherit] before:bg-(--standard-teal-blue) before:transition-transform before:duration-450 before:ease-[cubic-bezier(.22,1,.36,1)] hover:-translate-y-px hover:bg-(--standard-teal-blue) hover:before:translate-y-0 focus-visible:-translate-y-px focus-visible:bg-(--standard-teal-blue) focus-visible:before:translate-y-0 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-(--standard-royal-purple) motion-reduce:transition-none motion-reduce:before:transition-none motion-reduce:hover:translate-none lg:inline-flex lg:justify-self-end"
                href="{{ route('contact') }}">
                Contact Now
                <svg class="transition-transform duration-350 ease-[cubic-bezier(.22,1,.36,1)] group-hover/contact:translate-x-0.5 group-hover/contact:-translate-y-0.5 group-focus-visible/contact:translate-x-0.5 group-focus-visible/contact:-translate-y-0.5 motion-reduce:transition-none"
                    width="14" height="14" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M7 17L17 7M9 7h8v8" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"
                        stroke-linejoin="round" />
                </svg>
            </a>
        </div>
    </header>

    <?php echo $slot; ?>

    <!-- ============ FOOTER ============ -->
    <footer class="border-t border-black/10 bg-white">
        <div
            class="mx-auto w-full max-w-[1384px] px-[clamp(24px,5.5556vw,80px)] flex flex-wrap items-center justify-between gap-4 pt-6 pb-[max(1.25rem,env(safe-area-inset-bottom,0px),var(--bottom-padding,0px))] max-sm:items-start">
            <p class="text-sm font-semibold">&copy; {{ now()->year }} {{ config('sitedetails.name') }}. All rights
                reserved.</p>
            <nav class="flex items-center gap-1" aria-label="Social media">
                <a href="{{ config('sitedetails.social.facebook') }}" target="_blank" rel="noopener"
                    aria-label="{{ config('sitedetails.name') }} on Facebook"
                    class="grid size-10 place-items-center rounded-full text-(--standard-royal-purple) transition hover:bg-(--standard-royal-purple) hover:text-(--standard-light-text-color)">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                        <path
                            d="M24 12.07C24 5.4 18.63 0 12 0S0 5.4 0 12.07C0 18.1 4.39 23.09 10.13 24v-8.44H7.08v-3.49h3.04V9.41c0-3.02 1.8-4.7 4.54-4.7 1.31 0 2.68.24 2.68.24v2.97h-1.51c-1.49 0-1.96.93-1.96 1.89v2.26h3.33l-.53 3.49h-2.8V24C19.61 23.09 24 18.1 24 12.07z" />
                    </svg>
                </a>
                <a href="{{ config('sitedetails.social.instagram') }}" target="_blank" rel="noopener"
                    aria-label="{{ config('sitedetails.name') }} on Instagram"
                    class="grid size-10 place-items-center rounded-full text-(--standard-royal-purple) transition hover:bg-(--standard-royal-purple) hover:text-(--standard-light-text-color)">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" aria-hidden="true">
                        <rect x="2.5" y="2.5" width="19" height="19" rx="5.5" />
                        <circle cx="12" cy="12" r="4.2" />
                        <circle cx="17.6" cy="6.4" r="1.15" fill="currentColor" stroke="none" />
                    </svg>
                </a>
                <a href="{{ config('sitedetails.social.tiktok') }}" target="_blank" rel="noopener"
                    aria-label="{{ config('sitedetails.name') }} on TikTok"
                    class="grid size-10 place-items-center rounded-full text-(--standard-royal-purple) transition hover:bg-(--standard-royal-purple) hover:text-(--standard-light-text-color)">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                        <path
                            d="M12.53.02C13.84 0 15.14.01 16.44 0c.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.93-.01 2.92.01 5.84-.02 8.75-.08 1.4-.54 2.79-1.35 3.94-1.31 1.92-3.58 3.17-5.91 3.21-1.43.08-2.86-.31-4.08-1.03-2.02-1.19-3.44-3.37-3.65-5.71-.02-.5-.03-1-.01-1.49.18-1.9 1.12-3.72 2.58-4.96 1.66-1.44 3.98-2.13 6.15-1.72.02 1.48-.04 2.96-.04 4.44-.99-.32-2.15-.23-3.02.37-.63.41-1.11 1.04-1.36 1.75-.21.51-.15 1.07-.14 1.61.24 1.64 1.82 3.02 3.5 2.87 1.12-.01 2.19-.66 2.77-1.61.19-.33.4-.67.41-1.06.1-1.79.06-3.57.07-5.36.01-4.03-.01-8.05.02-12.07z" />
                    </svg>
                </a>
            </nav>
        </div>
    </footer>

    <!-- Floating WhatsApp: hidden over the hero, shown after it (data-show). -->
    <a id="waFloat"
        href="{{ config('sitedetails.whatsapp_url') }}?text={{ rawurlencode("Hello, I'm interested in your services") }}"
        target="_blank" rel="noopener" aria-label="Chat with {{ config('sitedetails.name') }} on WhatsApp"
        class="fixed right-5 bottom-[max(1.25rem,calc(env(safe-area-inset-bottom,0px)_+_1rem),calc(var(--bottom-padding,0px)_+_1rem))] z-50 hidden size-14 place-items-center rounded-full bg-(--standard-royal-purple) text-(--standard-light-text-color) transition before:absolute before:inset-[7px] before:-z-1 before:animate-ping before:rounded-full before:bg-inherit before:opacity-28 before:[animation-duration:2.6s]! hover:bg-(--standard-teal-blue) data-show:grid motion-reduce:shadow-xl motion-reduce:before:animate-none">
        <svg width="26" height="26" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
            <path
                d="M17.47 14.38c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.65.07-.3-.15-1.25-.46-2.39-1.47-.88-.79-1.47-1.76-1.65-2.06-.17-.3-.02-.46.13-.61.14-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.03-.52-.07-.15-.67-1.62-.92-2.22-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.8.37-.27.3-1.04 1.02-1.04 2.5 0 1.47 1.07 2.89 1.22 3.09.15.2 2.11 3.22 5.1 4.51.71.31 1.27.49 1.7.63.72.23 1.37.2 1.88.12.58-.09 1.76-.72 2.01-1.41.25-.7.25-1.29.17-1.41-.07-.13-.27-.2-.57-.35zM12.05 21.79h-.01a9.87 9.87 0 0 1-5.03-1.38l-.36-.21-3.74.98 1-3.65-.24-.37a9.86 9.86 0 0 1-1.51-5.26c0-5.45 4.44-9.88 9.9-9.88a9.82 9.82 0 0 1 6.99 2.9 9.82 9.82 0 0 1 2.9 7c0 5.45-4.44 9.87-9.9 9.87zm8.42-18.3A11.82 11.82 0 0 0 12.05 0C5.5 0 .16 5.34.16 11.9c0 2.1.55 4.14 1.59 5.95L.06 24l6.3-1.65a11.9 11.9 0 0 0 5.68 1.45h.01c6.55 0 11.89-5.34 11.89-11.9 0-3.18-1.24-6.16-3.47-8.41z" />
        </svg>
    </a>

    <script>
        /* 
         * Floating glass nav: the glass gets more solid after the hero section. The
         * floating WhatsApp button also appears only after the hero section. 
         */
        const nav = document.getElementById('nav');
        const waFloat = document.getElementById('waFloat');
        const homeHero = document.getElementById('home');
        const navLinks = document.querySelectorAll('[data-nav]');
        const navSections = document.querySelectorAll('#home, #services, #process');
        const navMenu = document.getElementById('primary-menu');
        const navIndicator = document.getElementById('navIndicator');
        const burger = document.getElementById('menuToggle');
        const desktopNav = window.matchMedia('(min-width: 1024px)');

        let activeNavId = 'home';
        let navHoverLink = null;
        let navFocusLink = null;
        let indicatorReady = false;

        const getActiveLink = () => {
            return nav.querySelector('[data-nav][aria-current]');
        };

        const moveNavIndicator = (link) => {
            navLinks.forEach((item) => {
                item.toggleAttribute('data-is-target', item === link);
            });

            /* Pages outside the menu, such as Contact, have no active link. */
            if (!link) {
                navIndicator.style.opacity = '0';
                return;
            }

            if (!desktopNav.matches || !link.offsetWidth || !link.offsetHeight) {
                return;
            }

            /* Place the pill without animation the first time. */
            if (!indicatorReady) {
                navIndicator.style.transition = 'none';
            }

            navIndicator.style.width = link.offsetWidth + 'px';
            navIndicator.style.height = link.offsetHeight + 'px';
            navIndicator.style.transform = 'translate3d(' + link.offsetLeft + 'px, ' + link.offsetTop + 'px, 0)';
            navIndicator.style.opacity = '1';

            if (!indicatorReady) {
                navIndicator.getBoundingClientRect();
                navIndicator.style.transition = '';
                indicatorReady = true;
            }
        };

        const currentNavTarget = () => {
            return navHoverLink || navFocusLink || getActiveLink();
        };

        const resetNavIndicator = () => {
            navHoverLink = null;
            navFocusLink = null;
            moveNavIndicator(getActiveLink());
        };

        const setActiveNav = (id) => {
            if (id === activeNavId && getActiveLink()) {
                return;
            }

            activeNavId = id;

            navLinks.forEach((link) => {
                if (link.dataset.nav === id) {
                    link.setAttribute('aria-current', 'true');
                } else {
                    link.removeAttribute('aria-current');
                }
            });

            moveNavIndicator(currentNavTarget());
        };

        const setMenuOpen = (isOpen) => {
            nav.toggleAttribute('data-menu-open', isOpen);
            burger.setAttribute('aria-expanded', String(isOpen));
            burger.setAttribute('aria-label', isOpen ? 'Close menu' : 'Open menu');
        };

        const isMenuOpen = () => {
            return nav.hasAttribute('data-menu-open');
        };

        const onScroll = () => {
            /* The About view and the Contact page have no hero section. */
            if (!homeHero || document.body.hasAttribute('data-about-open')) {
                nav.setAttribute('data-scrolled', '');
                waFloat.toggleAttribute('data-show', window.scrollY > 240);
                return;
            }

            const heroBottom = homeHero.getBoundingClientRect().bottom;
            let currentId = 'home';

            /* The navbar changes as soon as the page is scrolled a little. */
            nav.toggleAttribute('data-scrolled', window.scrollY > 10);
            waFloat.toggleAttribute('data-show', heroBottom < window.innerHeight * 0.28);

            navSections.forEach((section) => {
                if (section.getBoundingClientRect().top <= window.innerHeight * 0.4) {
                    currentId = section.id;
                }
            });

            setActiveNav(currentId);
        };

        navLinks.forEach((link) => {
            link.addEventListener('pointerenter', (event) => {
                if (desktopNav.matches && event.pointerType !== 'touch') {
                    navHoverLink = link;
                    moveNavIndicator(link);
                }
            });

            link.addEventListener('focus', () => {
                if (desktopNav.matches && link.matches(':focus-visible')) {
                    navFocusLink = link;
                    moveNavIndicator(currentNavTarget());
                }
            });

            link.addEventListener('click', () => {
                setActiveNav(link.dataset.nav);
                setMenuOpen(false);
            });
        });

        navMenu.addEventListener('pointerleave', () => {
            navHoverLink = null;
            moveNavIndicator(currentNavTarget());
        });

        navMenu.addEventListener('focusout', (event) => {
            if (!navMenu.contains(event.relatedTarget)) {
                navFocusLink = null;
                moveNavIndicator(currentNavTarget());
            }
        });

        /*
         * Mobile menu: tap the burger to open or close it. A tap on a link,
         * a tap outside or the Escape key also closes it.
         */
        burger.addEventListener('click', () => {
            setMenuOpen(!isMenuOpen());
        });

        document.addEventListener('click', (event) => {
            if (isMenuOpen() && !nav.contains(event.target)) {
                setMenuOpen(false);
            }
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && isMenuOpen()) {
                setMenuOpen(false);
                burger.focus();
            }
        });

        window.addEventListener('resize', () => {
            if (desktopNav.matches) {
                setMenuOpen(false);
            }

            requestAnimationFrame(() => {
                moveNavIndicator(currentNavTarget());
            });
        });

        desktopNav.addEventListener('change', () => {
            indicatorReady = false;
            requestAnimationFrame(resetNavIndicator);
        });

        /* Measure the pill again once the fonts and images have loaded. */
        const refreshNavIndicator = () => {
            if (!navHoverLink) {
                resetNavIndicator();
            }
        };

        document.fonts.ready.then(refreshNavIndicator);
        window.addEventListener('load', refreshNavIndicator);
        window.addEventListener('scroll', onScroll, {
            passive: true
        });

        onScroll();
        resetNavIndicator();

        /* Scroll reveal */
        const revealObserver = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.setAttribute('data-revealed', '');
                    revealObserver.unobserve(entry.target);
                }
            });
        }, {
            threshold: 0.12
        });

        document.querySelectorAll('[data-reveal]').forEach((element) => {
            revealObserver.observe(element);
        });
    </script>
    @stack('scripts')
</body>

</html>
