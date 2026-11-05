<!DOCTYPE html>
<html lang="en" class="scroll-smooth bg-[#05060b] motion-reduce:scroll-auto">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="color-scheme" content="dark">
  <title>Abbas Apps Hub — Build Mobile Apps For Play Store</title>
  <meta name="description"
    content="Abbas Apps Hub is a software company delivering top-notch, cutting-edge mobile applications for Google Play Store.">
  <meta name="theme-color" content="#05060b">
  <link rel="canonical" href="https://abbasappshub.com/">
  <meta property="og:type" content="website">
  <meta property="og:site_name" content="Abbas Apps Hub">
  <meta property="og:title" content="Abbas Apps Hub">
  <meta property="og:description"
    content="A company delivering top-notch, cutting-edge mobile applications for Google Play Store.">
  <meta property="og:url" content="https://abbasappshub.com/">
  <meta name="twitter:card" content="summary">
  <link rel="icon" type="image/png" href="/logo.png">
  <link rel="apple-touch-icon" href="/logo.png">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link
    href="https://fonts.googleapis.com/css2?family=Geist:wght@400;500;600;700&family=Geist+Mono:wght@500&family=Playfair+Display:ital,wght@0,700;1,400&display=swap"
    rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4.3.3"></script>
</head>

<body
  class="group overflow-x-clip bg-[#05060b] font-['Geist',ui-sans-serif,system-ui,sans-serif] text-[#f3f4fa] antialiased selection:bg-[#9b7bff]/35">
  <div id="app" hidden>

    <!-- Background -->
    <div aria-hidden="true" class="pointer-events-none fixed inset-0 overflow-hidden">
      <div
        class="absolute -top-[22vmax] -right-[16vmax] size-[62vmax] animate-pulse rounded-full bg-[radial-gradient(closest-side,rgba(91,124,255,.32),transparent)] [animation-duration:9s]! motion-reduce:animate-none">
      </div>
      <div
        class="absolute -right-[12vmax] -bottom-[26vmax] size-[50vmax] rounded-full bg-[radial-gradient(closest-side,rgba(61,220,132,.15),transparent)]">
      </div>
      <div
        class="absolute -bottom-[30vmax] -left-[26vmax] size-[56vmax] animate-pulse rounded-full bg-[radial-gradient(closest-side,rgba(155,123,255,.18),transparent)] [animation-duration:13s]! motion-reduce:animate-none">
      </div>
      <div
        class="absolute inset-0 bg-[linear-gradient(rgba(255,255,255,.08)_1px,transparent_1px),linear-gradient(90deg,rgba(255,255,255,.08)_1px,transparent_1px)] bg-size-[72px_72px] bg-center opacity-55 mask-radial-[70%_65%] mask-radial-from-0% mask-radial-to-75% mask-radial-at-[68%_45%]">
      </div>
      <div
        class="absolute top-0 left-1/2 h-px w-[min(900px,80vw)] -translate-x-1/2 bg-linear-to-r from-transparent via-[#9b7bff]/60 to-transparent">
      </div>
      <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_50%_45%,transparent_55%,rgba(0,0,0,.55))]"></div>
    </div>

    <!-- Navigation (turns to glass once the page is scrolled; links highlight via scroll-spy) -->
    <header data-header
      class="fixed inset-x-0 top-0 z-50 border-b border-transparent transition-[background-color,border-color] duration-300 data-scrolled:border-white/8 data-scrolled:bg-[#05060b]/70 data-scrolled:backdrop-blur-md">
      <nav aria-label="Primary"
        class="mx-auto flex h-14 max-w-[1440px] items-center justify-center gap-[clamp(24px,8vw,44px)] px-[clamp(20px,5vw,72px)] opacity-0 transition-opacity duration-1000 group-data-ready:opacity-100 motion-reduce:transition-none lg:landscape:h-16 lg:landscape:justify-end">
        <a href="#home" data-spy
          class="rounded-sm text-[14.5px] font-medium tracking-[.01em] text-[#9aa1b9] outline-none transition-colors duration-200 hover:text-white focus-visible:text-white focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[#9b7bff] data-active:text-white lg:landscape:text-[15px]">Home</a>
        <a href="#about" data-spy
          class="rounded-sm text-[14.5px] font-medium tracking-[.01em] text-[#9aa1b9] outline-none transition-colors duration-200 hover:text-white focus-visible:text-white focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[#9b7bff] data-active:text-white lg:landscape:text-[15px]">About</a>
      </nav>
    </header>

    <main class="relative z-10">

      <!-- Hero -->
      <section id="home" class="relative overflow-hidden">
        <div
          class="mx-auto grid min-h-dvh max-w-[1440px] grid-rows-[auto_minmax(0,1fr)] px-[clamp(20px,5vw,72px)] pt-[calc(56px+clamp(8px,2.5vh,28px))] lg:landscape:grid-rows-[auto_auto] lg:landscape:content-center lg:landscape:gap-y-[clamp(8px,2.5vh,28px)] lg:landscape:pt-[calc(64px+clamp(8px,2vh,24px))] lg:landscape:pb-[clamp(20px,4vh,44px)]">

          <div class="flex items-center justify-center lg:landscape:justify-start">
            <h1
              class="font-['Playfair_Display',Georgia,serif] text-[length:clamp(30px,min(7.6vw,5vh),54px)] leading-[1.1] font-bold tracking-[-.01em] whitespace-nowrap lg:landscape:text-[length:clamp(34px,min(4.8vw,7.4vh),78px)] [@media(max-width:1023px)_and_(max-height:580px)]:text-[length:clamp(24px,min(7.6vw,6.3vh),36px)] opacity-0 translate-y-4 transition-[opacity,translate] delay-120 duration-1000 ease-[cubic-bezier(.2,.7,.2,1)] group-data-ready:translate-y-0 group-data-ready:opacity-100 motion-reduce:translate-y-0 motion-reduce:transition-none">
              Abbas Apps Hub
            </h1>
          </div>

          <div
            class="flex min-h-0 flex-col items-center text-center lg:landscape:grid lg:landscape:grid-cols-[minmax(0,1.08fr)_minmax(0,1fr)] lg:landscape:items-center lg:landscape:gap-[clamp(24px,4vw,64px)] lg:landscape:text-left [@media(max-width:1023px)_and_(max-height:500px)]:justify-center">

            <!-- Copy -->
            <div
              class="relative z-20 mt-[clamp(10px,2.5vh,28px)] flex max-w-[640px] flex-col items-center lg:landscape:mt-0 lg:landscape:items-start [@media(max-width:1023px)_and_(max-height:500px)]:mt-0">

              <p
                class="inline-flex items-center gap-2.5 rounded-full border border-white/8 bg-white/5 py-[7px] pr-[14px] pl-[11px] text-xs font-medium tracking-[.14em] text-[#c4c9dc] uppercase backdrop-blur-sm opacity-0 translate-y-4 transition-[opacity,translate] delay-210 duration-1000 ease-[cubic-bezier(.2,.7,.2,1)] group-data-ready:translate-y-0 group-data-ready:opacity-100 motion-reduce:translate-y-0 motion-reduce:transition-none [@media(max-height:460px)]:hidden">
                <span class="relative flex size-[7px]">
                  <span
                    class="absolute inline-flex size-full animate-ping rounded-full bg-[#3ddc84] opacity-70 [animation-duration:2.2s]! motion-reduce:animate-none"></span>
                  <span
                    class="relative inline-flex size-[7px] rounded-full bg-[#3ddc84] shadow-[0_0_12px_#3ddc84]"></span>
                </span>
                Software Company · Building Mobile Apps
              </p>

              <h2
                class="mt-[clamp(18px,3.2vh,30px)] text-[length:clamp(32px,min(8.4vw,5.6vh),60px)] leading-[1.02] font-semibold tracking-[-.04em] text-balance lg:landscape:text-[length:clamp(38px,min(5.3vw,8.2vh),86px)] [@media(max-height:460px)]:mt-0 [@media(max-width:1023px)_and_(max-height:580px)]:text-[length:clamp(26px,min(8.4vw,7vh),40px)] opacity-0 translate-y-4 transition-[opacity,translate] delay-300 duration-1000 ease-[cubic-bezier(.2,.7,.2,1)] group-data-ready:translate-y-0 group-data-ready:opacity-100 motion-reduce:translate-y-0 motion-reduce:transition-none">
                <span class="whitespace-nowrap">Top-notch</span> mobile apps, built for
                <em
                  class="bg-linear-100 from-[#8ea2ff] via-[#b99cff] via-45% to-[#5fe3ad] bg-clip-text pr-[.06em] pl-[.1em] font-['Playfair_Display',Georgia,serif] font-normal tracking-[-.01em] text-transparent italic">
                  Android operating system.
                </em>
              </h2>

              <ul aria-label="Platforms"
                class="mt-[clamp(22px,4vh,40px)] flex flex-wrap justify-center gap-3 max-[380px]:gap-2 lg:landscape:justify-start opacity-0 translate-y-4 transition-[opacity,translate] delay-480 duration-1000 ease-[cubic-bezier(.2,.7,.2,1)] group-data-ready:translate-y-0 group-data-ready:opacity-100 motion-reduce:translate-y-0 motion-reduce:transition-none">
                <!-- <li class="flex items-center gap-3 rounded-[14px] border border-white/10 bg-linear-to-b from-white/7 to-white/2 py-[11px] pr-[22px] pl-4 text-left shadow-[inset_0_1px_0_rgba(255,255,255,.06),0_10px_30px_-12px_rgba(0,0,0,.6)] max-[380px]:gap-2.5 max-[380px]:py-[9px] max-[380px]:pr-[14px] max-[380px]:pl-3">
                  <svg viewBox="0 0 24 24" aria-hidden="true" class="size-6 shrink-0 fill-white max-[380px]:size-5"><path d="M12.152 6.896c-.948 0-2.415-1.078-3.96-1.04-2.04.027-3.91 1.183-4.961 3.014-2.117 3.675-.546 9.103 1.519 12.09 1.013 1.454 2.208 3.09 3.792 3.039 1.52-.065 2.09-.987 3.935-.987 1.831 0 2.35.987 3.96.948 1.637-.026 2.676-1.48 3.676-2.948 1.156-1.688 1.636-3.325 1.662-3.415-.039-.013-3.182-1.221-3.22-4.857-.026-3.04 2.48-4.494 2.597-4.559-1.429-2.09-3.623-2.324-4.39-2.376-2-.156-3.675 1.09-4.61 1.09zM15.53 3.83c.843-1.012 1.4-2.427 1.245-3.83-1.207.052-2.662.805-3.532 1.818-.78.896-1.454 2.338-1.273 3.714 1.338.104 2.715-.688 3.559-1.701"/></svg>
                  <span class="flex flex-col leading-[1.2]">
                    <small class="text-[10.5px] font-medium tracking-[.12em] text-[#6b7189] uppercase">iOS</small>
                    <b class="text-[16.5px] font-semibold tracking-[-.01em] max-[380px]:text-[14.5px]">App Store</b>
                  </span>
                </li> -->
                <li
                  class="flex items-center gap-3 rounded-[14px] border border-white/10 bg-linear-to-b from-white/7 to-white/2 py-[11px] pr-[22px] pl-4 text-left shadow-[inset_0_1px_0_rgba(255,255,255,.06),0_10px_30px_-12px_rgba(0,0,0,.6)] max-[380px]:gap-2.5 max-[380px]:py-[9px] max-[380px]:pr-[14px] max-[380px]:pl-3">
                  <svg viewBox="0 0 24 24" aria-hidden="true" class="size-6 shrink-0 fill-white max-[380px]:size-5">
                    <path
                      d="M22.018 13.298l-3.919 2.218-3.515-3.493 3.543-3.521 3.891 2.202a1.49 1.49 0 0 1 0 2.594zM1.337.924a1.486 1.486 0 0 0-.112.568v21.017c0 .217.045.419.124.6l11.155-11.087L1.337.924zm12.207 10.065l3.258-3.238L3.45.195a1.466 1.466 0 0 0-.946-.179l11.04 10.973zm0 2.067l-11 10.933c.298.036.612-.016.906-.183l13.324-7.54-3.23-3.21z" />
                  </svg>
                  <span class="flex flex-col leading-[1.2]">
                    <small class="text-[10.5px] font-medium tracking-[.12em] text-[#6b7189] uppercase">Android</small>
                    <b class="text-[16.5px] font-semibold tracking-[-.01em] max-[380px]:text-[14.5px]">Play Store</b>
                  </span>
                </li>
              </ul>

              <a href="mailto:getcreativeapps001@gmail.com"
                class="group/mail mt-[clamp(20px,3.6vh,36px)] inline-flex items-center gap-3 text-left opacity-0 translate-y-4 transition-[opacity,translate] delay-570 duration-1000 ease-[cubic-bezier(.2,.7,.2,1)] group-data-ready:translate-y-0 group-data-ready:opacity-100 motion-reduce:translate-y-0 motion-reduce:transition-none">
                <span
                  class="grid size-10 shrink-0 place-items-center rounded-full border border-white/10 bg-linear-135 from-[#5b7cff]/25 to-[#9b7bff]/10 shadow-[inset_0_1px_0_rgba(255,255,255,.08)] transition-colors duration-300 group-hover/mail:border-[#9b7bff]/50 max-[380px]:size-9">
                  <svg viewBox="0 0 24 24" fill="none" stroke="#c9cffc" stroke-width="1.6" stroke-linecap="round"
                    stroke-linejoin="round" aria-hidden="true" class="size-[18px]">
                    <rect x="3" y="5" width="18" height="14" rx="2.5" />
                    <path d="M3.5 6.5l8.5 6.5 8.5-6.5" />
                  </svg>
                </span>
                <span class="flex flex-col leading-tight">
                  <small class="text-[10.5px] font-medium tracking-[.16em] text-[#6b7189] uppercase">Get in
                    touch</small>
                  <span
                    class="relative mt-1 text-[15.5px] font-medium tracking-[-.005em] text-[#e6e8f3] transition-colors duration-300 group-hover/mail:text-white max-[380px]:text-[14px]">
                    getcreativeapps001@gmail.com
                    <span
                      class="absolute -bottom-[3px] left-0 h-px w-full origin-left scale-x-[.25] bg-linear-to-r from-[#8ea2ff] via-[#b99cff] to-[#5fe3ad] transition-transform duration-500 ease-[cubic-bezier(.2,.7,.2,1)] group-hover/mail:scale-x-100 group-focus-visible/mail:scale-x-100"></span>
                  </span>
                </span>
                <svg viewBox="0 0 24 24" fill="none" stroke="#9aa1b9" stroke-width="1.8" stroke-linecap="round"
                  stroke-linejoin="round" aria-hidden="true"
                  class="size-4 shrink-0 -translate-x-1 opacity-0 transition-[opacity,translate] duration-300 group-hover/mail:translate-x-0 group-hover/mail:opacity-100 max-[380px]:hidden">
                  <path d="M5 12h14M13 6l6 6-6 6" />
                </svg>
              </a>
            </div>

            <!-- Illustration (everything inside is sized in em, so the stage's font-size scales it) -->
            <div aria-hidden="true"
              class="-mx-[clamp(20px,5vw,72px)] mt-[clamp(18px,4.5vh,48px)] flex min-h-[clamp(240px,36vh,460px)] flex-1 items-start justify-center self-stretch lg:landscape:mx-0 lg:landscape:mt-0 lg:landscape:h-full lg:landscape:min-h-0 lg:landscape:items-center [@media(max-width:1023px)_and_(max-height:500px)]:hidden opacity-0 translate-y-10 scale-97 transition-[opacity,translate,scale] delay-390 duration-1400 ease-[cubic-bezier(.2,.7,.2,1)] group-data-ready:translate-y-0 group-data-ready:scale-100 group-data-ready:opacity-100 motion-reduce:translate-y-0 motion-reduce:scale-100 motion-reduce:transition-none">
              <div
                class="relative mt-[1.4em] h-[38em] w-[30em] shrink-0 text-[length:min(2.7vw,1.55vh,15px)] leading-[1.2] lg:landscape:mt-0 lg:landscape:text-[length:min(1.08vw,1.62vh,22px)]">

                <!-- Spotlight & orbits -->
                <div
                  class="pointer-events-none absolute top-1/2 left-1/2 size-[44em] -translate-x-1/2 -translate-y-1/2 bg-[radial-gradient(closest-side,rgba(91,124,255,.28),rgba(155,123,255,.1)_50%,transparent)]">
                </div>
                <div
                  class="absolute top-1/2 left-1/2 size-[28em] -translate-x-1/2 -translate-y-1/2 rounded-full border border-white/7">
                  <div class="relative size-full animate-spin [animation-duration:38s]! motion-reduce:animate-none">
                    <span
                      class="absolute -top-[3px] left-1/2 -ml-[3px] size-[6px] rounded-full bg-[#3ddc84] shadow-[0_0_12px_2px_#3ddc84]"></span>
                  </div>
                </div>
                <div
                  class="absolute top-1/2 left-1/2 size-[37em] -translate-x-1/2 -translate-y-1/2 rounded-full border border-dashed border-white/7">
                  <div
                    class="relative size-full animate-spin [animation-direction:reverse]! [animation-duration:60s]! motion-reduce:animate-none">
                    <span
                      class="absolute -top-[3px] left-1/2 -ml-[3px] size-[6px] rounded-full bg-[#5b7cff] shadow-[0_0_12px_2px_#5b7cff]"></span>
                  </div>
                </div>
                <div
                  class="absolute top-1/2 left-1/2 hidden size-[46em] -translate-x-1/2 -translate-y-1/2 rounded-full border border-white/5 lg:landscape:block">
                  <div class="relative size-full animate-spin [animation-duration:90s]! motion-reduce:animate-none">
                    <span
                      class="absolute -top-[3px] left-1/2 -ml-[3px] size-[6px] rounded-full bg-[#9b7bff] shadow-[0_0_12px_2px_#9b7bff]"></span>
                  </div>
                </div>

                <!-- Android phone -->
                <div
                  class="absolute top-[5.2em] left-[.5em] z-20 h-[30.5em] w-[14.6em] -rotate-8 translate-x-[calc(var(--mx,0)*-.5em)] translate-y-[calc(var(--my,0)*-.5em)] rounded-[2.7em] bg-linear-145 from-[#3a4052] via-[#0b0d13] to-[#2a2f3e] p-[.5em] shadow-[inset_0_0_0_.07em_rgba(255,255,255,.18),0_3em_5em_-1.5em_rgba(0,0,0,.8),0_1em_3em_-1em_rgba(60,80,200,.35)] transition-[translate] duration-900 ease-[cubic-bezier(.2,.7,.2,1)]">
                  <span
                    class="absolute top-[8.5em] -right-[.14em] h-[3.4em] w-[.2em] rounded-[.2em] bg-linear-to-r from-[#2a2f3e] to-[#4a5166]"></span>
                  <div
                    class="relative size-full overflow-hidden rounded-[2.25em] bg-[#0d1020] bg-[radial-gradient(120%_60%_at_0%_0%,#1d2240_0%,transparent_60%)] text-[#e8eaf4] shadow-[0_0_0_.2em_#040508]">
                    <span
                      class="absolute top-[.85em] left-1/2 z-10 -ml-[.4em] size-[.8em] rounded-full bg-black shadow-[0_0_0_.1em_#1b1e2c]"></span>

                    <div class="flex h-[2.6em] items-center justify-between px-[1.4em]">
                      <span class="text-[.66em] font-semibold">12:30</span>
                      <span class="flex items-center gap-[.3em]">
                        <span class="flex h-[.6em] items-end gap-[.14em]"><span
                            class="block h-[40%] w-[.2em] bg-current"></span><span
                            class="block h-[70%] w-[.2em] bg-current"></span><span
                            class="block h-full w-[.2em] bg-current"></span></span>
                        <span
                          class="block h-[.62em] w-[1.25em] rounded-[.2em] border-[.08em] border-current p-[.08em]"><span
                            class="block h-full w-3/4 rounded-[.08em] bg-current"></span></span>
                      </span>
                    </div>

                    <div class="px-[1em]">
                      <p class="mt-[.3em] text-[1.25em] leading-[1.15] font-bold tracking-[-.02em] text-white">Discover
                      </p>

                      <div
                        class="mt-[.6em] flex h-[2.2em] items-center gap-[.5em] rounded-[1.1em] bg-[#1a1e33] px-[.8em]">
                        <svg viewBox="0 0 24 24" fill="none" stroke="#8b92b3" stroke-width="2.5" stroke-linecap="round"
                          class="size-[.9em]">
                          <circle cx="11" cy="11" r="7" />
                          <path d="M20 20l-3.5-3.5" />
                        </svg>
                        <span class="block h-[.4em] w-[45%] rounded-[.3em] bg-[#343a58]"></span>
                      </div>

                      <div
                        class="relative mt-[.75em] flex h-[8.6em] flex-col justify-between overflow-hidden rounded-[1.3em] bg-linear-140 from-[#0ea5e9] via-[#14b8a6] to-[#3ddc84] p-[.8em]">
                        <span
                          class="absolute -top-[2em] -right-[2em] size-[7em] rounded-full border-[1.2em] border-white/14"></span>
                        <span
                          class="relative self-start rounded-[1em] bg-[#050a1e]/25 px-[.8em] py-[.4em] text-[.52em] font-semibold tracking-[.12em] text-white uppercase">Featured</span>
                        <div class="relative flex items-center gap-[.6em]">
                          <span class="grid size-[2.1em] shrink-0 place-items-center rounded-full bg-white"><svg
                              viewBox="0 0 24 24" class="ml-[.12em] size-[.9em] fill-[#0d1020]">
                              <path d="M8 5v14l11-7z" />
                            </svg></span>
                          <span class="flex flex-1 flex-col gap-[.35em]"><span
                              class="block h-[.42em] w-3/4 rounded-[.3em] bg-white/80"></span><span
                              class="block h-[.42em] w-[48%] rounded-[.3em] bg-white/50"></span></span>
                        </div>
                      </div>

                      <div class="mt-[.6em] grid grid-cols-2 gap-[.55em]">
                        <span class="relative h-[3.9em] rounded-[1em] bg-linear-140 from-[#ff8a5b] to-[#ff5f8f]"><span
                            class="absolute top-[.65em] left-[.65em] size-[1.2em] rounded-[.4em] bg-white/35"></span><span
                            class="absolute bottom-[.7em] left-[.65em] h-[.4em] w-[55%] rounded-[.3em] bg-white/55"></span></span>
                        <span class="relative h-[3.9em] rounded-[1em] bg-linear-140 from-[#7b8cff] to-[#a978ff]"><span
                            class="absolute top-[.65em] left-[.65em] size-[1.2em] rounded-[.4em] bg-white/35"></span><span
                            class="absolute bottom-[.7em] left-[.65em] h-[.4em] w-[55%] rounded-[.3em] bg-white/55"></span></span>
                        <span class="relative h-[3.9em] rounded-[1em] bg-linear-140 from-[#ffd166] to-[#ff9f43]"><span
                            class="absolute top-[.65em] left-[.65em] size-[1.2em] rounded-[.4em] bg-white/35"></span><span
                            class="absolute bottom-[.7em] left-[.65em] h-[.4em] w-[55%] rounded-[.3em] bg-white/55"></span></span>
                        <span class="relative h-[3.9em] rounded-[1em] bg-linear-140 from-[#34d3c6] to-[#3b82f6]"><span
                            class="absolute top-[.65em] left-[.65em] size-[1.2em] rounded-[.4em] bg-white/35"></span><span
                            class="absolute bottom-[.7em] left-[.65em] h-[.4em] w-[55%] rounded-[.3em] bg-white/55"></span></span>
                      </div>
                    </div>

                    <div
                      class="absolute right-[.8em] bottom-[1.1em] left-[.8em] flex h-[3em] items-center justify-around rounded-[1.5em] bg-[#1a1e33]/95 shadow-[0_.5em_1em_rgba(0,0,0,.4)]">
                      <span class="grid h-[1.5em] w-[2.8em] place-items-center rounded-[1em] bg-[#3ddc84]/20"><span
                          class="block size-[1em] rounded-[.3em] bg-[#3ddc84]"></span></span>
                      <span class="block size-[1.1em] rounded-[.3em] bg-[#4a5070]"></span>
                      <span class="block size-[1.1em] rounded-full bg-[#4a5070]"></span>
                      <span class="block size-[1.1em] rounded-[.3em] bg-[#4a5070]"></span>
                    </div>
                    <span
                      class="absolute bottom-[.4em] left-1/2 -ml-[2em] h-[.22em] w-[4em] rounded-[1em] bg-white/55"></span>

                    <span
                      class="pointer-events-none absolute inset-0 z-30 bg-linear-115 from-white/16 to-transparent to-30%"></span>
                  </div>
                </div>

                <!-- iPhone -->
                <div
                  class="absolute top-[1.6em] left-[12.6em] z-30 h-[32em] w-[15.4em] rotate-4 translate-x-[calc(var(--mx,0)*.9em)] translate-y-[calc(var(--my,0)*.9em)] rounded-[2.7em] bg-linear-145 from-[#3a4052] via-[#0b0d13] to-[#2a2f3e] p-[.5em] shadow-[inset_0_0_0_.07em_rgba(255,255,255,.18),0_3em_5em_-1.5em_rgba(0,0,0,.8),0_1em_3em_-1em_rgba(60,80,200,.35)] transition-[translate] duration-900 ease-[cubic-bezier(.2,.7,.2,1)]">
                  <span
                    class="absolute top-[8.5em] -right-[.14em] h-[3.4em] w-[.2em] rounded-[.2em] bg-linear-to-r from-[#2a2f3e] to-[#4a5166]"></span>
                  <div
                    class="relative size-full overflow-hidden rounded-[2.25em] bg-[#f3f4f9] text-[#0e1122] shadow-[0_0_0_.2em_#040508]">
                    <span
                      class="absolute top-[.55em] left-1/2 z-10 -ml-[2.2em] h-[1.3em] w-[4.4em] rounded-[1em] bg-black"></span>

                    <div class="flex h-[2.6em] items-center justify-between px-[1.4em]">
                      <span class="text-[.66em] font-semibold">9:41</span>
                      <span class="flex items-center gap-[.3em]">
                        <span class="flex h-[.6em] items-end gap-[.14em]"><span
                            class="block h-[40%] w-[.2em] bg-current"></span><span
                            class="block h-[70%] w-[.2em] bg-current"></span><span
                            class="block h-full w-[.2em] bg-current"></span></span>
                        <span
                          class="block h-[.62em] w-[1.25em] rounded-[.2em] border-[.08em] border-current p-[.08em]"><span
                            class="block h-full w-3/4 rounded-[.08em] bg-current"></span></span>
                      </span>
                    </div>

                    <div class="px-[1em]">
                      <div class="mt-[.4em] flex items-center justify-between">
                        <div>
                          <p class="text-[.6em] font-medium text-[#8a90a6]">Good morning</p>
                          <p class="text-[1.25em] leading-[1.15] font-bold tracking-[-.02em]">Overview</p>
                        </div>
                        <span
                          class="block size-[2em] rounded-full bg-linear-135 from-[#ffb347] to-[#ff6a88] shadow-[0_0_0_.15em_#fff,0_0_0_.25em_#e3e6f0]"></span>
                      </div>

                      <div
                        class="relative mt-[.8em] overflow-hidden rounded-[1.2em] bg-linear-140 from-[#4f6bff] via-[#7c5cff] via-60% to-[#a26bff] px-[.95em] pt-[.9em] text-white shadow-[0_.8em_1.6em_-.6em_rgba(79,107,255,.6)]">
                        <div class="flex items-center justify-between">
                          <span class="text-[.6em] font-medium opacity-85">Active users</span>
                          <span
                            class="rounded-[1em] bg-white/20 px-[.65em] py-[.25em] text-[.55em] font-semibold">+18%</span>
                        </div>
                        <p class="mt-[.1em] text-[1.6em] font-bold tracking-[-.03em]">24.8k</p>
                        <svg viewBox="0 0 120 36" preserveAspectRatio="none"
                          class="-mx-[.95em] mt-[.2em] block h-[3.2em] w-[calc(100%+1.9em)] max-w-none">
                          <defs>
                            <linearGradient id="sf" x1="0" y1="0" x2="0" y2="1">
                              <stop offset="0" stop-color="#fff" stop-opacity=".35" />
                              <stop offset="1" stop-color="#fff" stop-opacity="0" />
                            </linearGradient>
                          </defs>
                          <path d="M0 28 C12 26 18 18 30 20 S48 30 60 22 S80 6 92 12 S110 8 120 4 L120 36 L0 36Z"
                            fill="url(#sf)" />
                          <path d="M0 28 C12 26 18 18 30 20 S48 30 60 22 S80 6 92 12 S110 8 120 4" fill="none"
                            stroke="#fff" stroke-width="2" stroke-linecap="round" vector-effect="non-scaling-stroke" />
                        </svg>
                      </div>

                      <div class="mt-[.7em] grid grid-cols-2 gap-[.6em]">
                        <div class="rounded-[1em] bg-white p-[.75em] shadow-[0_.3em_1em_rgba(20,25,60,.06)]">
                          <svg viewBox="0 0 36 36" class="size-[2.4em] -rotate-90">
                            <circle cx="18" cy="18" r="14" fill="none" stroke="#e9ebf3" stroke-width="4.5" />
                            <circle cx="18" cy="18" r="14" fill="none" stroke="#5b7cff" stroke-width="4.5"
                              stroke-linecap="round" pathLength="100" stroke-dasharray="72 100" />
                          </svg>
                          <p class="mt-[.55em] text-[.56em] font-medium text-[#8a90a6]">Goals</p>
                          <p class="text-[.9em] font-bold tracking-[-.02em]">72%</p>
                        </div>
                        <div class="rounded-[1em] bg-white p-[.75em] shadow-[0_.3em_1em_rgba(20,25,60,.06)]">
                          <div class="flex h-[2.4em] items-end gap-[.22em]">
                            <span class="block h-[40%] flex-1 rounded-[.18em] bg-[#dfe3f5]"></span>
                            <span class="block h-[65%] flex-1 rounded-[.18em] bg-[#dfe3f5]"></span>
                            <span class="block h-[50%] flex-1 rounded-[.18em] bg-[#dfe3f5]"></span>
                            <span
                              class="block h-[90%] flex-1 rounded-[.18em] bg-linear-to-b from-[#9b7bff] to-[#5b7cff]"></span>
                            <span class="block h-[70%] flex-1 rounded-[.18em] bg-[#dfe3f5]"></span>
                          </div>
                          <p class="mt-[.55em] text-[.56em] font-medium text-[#8a90a6]">Sessions</p>
                          <p class="text-[.9em] font-bold tracking-[-.02em]">1,204</p>
                        </div>
                      </div>

                      <div class="mt-[.6em] flex items-center gap-[.7em] rounded-[1em] bg-white px-[.75em] py-[.65em]">
                        <span
                          class="block size-[2em] shrink-0 rounded-[.6em] bg-linear-135 from-[#ff8a5b] to-[#ff5f8f]"></span>
                        <span class="flex flex-1 flex-col gap-[.35em]"><span
                            class="block h-[.42em] w-3/4 rounded-[.3em] bg-[#e3e6f0]"></span><span
                            class="block h-[.42em] w-[48%] rounded-[.3em] bg-[#eef0f6]"></span></span>
                        <span class="relative block h-[1.2em] w-[2.1em] shrink-0 rounded-[1em] bg-[#3ddc84]"><span
                            class="absolute top-[.15em] left-[1.05em] size-[.9em] rounded-full bg-white shadow-[0_.1em_.2em_rgba(0,0,0,.2)]"></span></span>
                      </div>
                      <div class="mt-[.6em] flex items-center gap-[.7em] rounded-[1em] bg-white px-[.75em] py-[.65em]">
                        <span
                          class="block size-[2em] shrink-0 rounded-[.6em] bg-linear-135 from-[#34d3c6] to-[#3b82f6]"></span>
                        <span class="flex flex-1 flex-col gap-[.35em]"><span
                            class="block h-[.42em] w-3/4 rounded-[.3em] bg-[#e3e6f0]"></span><span
                            class="block h-[.42em] w-[48%] rounded-[.3em] bg-[#eef0f6]"></span></span>
                        <span class="relative block h-[1.2em] w-[2.1em] shrink-0 rounded-[1em] bg-[#dfe2ec]"><span
                            class="absolute top-[.15em] left-[.15em] size-[.9em] rounded-full bg-white shadow-[0_.1em_.2em_rgba(0,0,0,.2)]"></span></span>
                      </div>
                    </div>

                    <div
                      class="absolute right-0 bottom-0 left-0 flex h-[4em] items-center justify-around border-t border-[#e7e8f0] bg-white/90 pb-[1em] backdrop-blur-sm">
                      <span
                        class="block size-[1.15em] rounded-[.35em] bg-linear-135 from-[#5b7cff] to-[#9b7bff]"></span>
                      <span class="block size-[1.15em] rounded-full bg-[#c9ccd9]"></span>
                      <span class="block size-[1.15em] rounded-[.35em] bg-[#c9ccd9]"></span>
                      <span class="block size-[1.15em] rounded-[.35em] bg-[#c9ccd9]"></span>
                    </div>
                    <span
                      class="absolute bottom-[.45em] left-1/2 z-10 -ml-[2.6em] h-[.28em] w-[5.2em] rounded-[1em] bg-[#111]"></span>

                    <span
                      class="pointer-events-none absolute inset-0 z-30 bg-linear-115 from-white/16 to-transparent to-30%"></span>
                  </div>
                </div>

                <!-- Floating app tiles -->
                <span
                  class="absolute -top-[.8em] left-[5.6em] z-30 grid size-[3.4em] -rotate-10 translate-x-[calc(var(--mx,0)*1.8em)] translate-y-[calc(var(--my,0)*1.8em)] place-items-center rounded-[.95em] bg-linear-135 from-[#7b8cff] to-[#a978ff] shadow-[inset_0_1px_0_rgba(255,255,255,.35),0_1em_2em_-.6em_rgba(0,0,0,.6)] transition-[translate] duration-900 ease-[cubic-bezier(.2,.7,.2,1)]">
                  <svg viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.4" stroke-linecap="round"
                    stroke-linejoin="round" class="size-[46%]">
                    <path d="M8 7l-5 5 5 5M16 7l5 5-5 5" />
                  </svg>
                </span>
                <span
                  class="absolute -right-[1.6em] bottom-[9.5em] z-30 grid size-[3em] rotate-12 translate-x-[calc(var(--mx,0)*2em)] translate-y-[calc(var(--my,0)*2em)] place-items-center rounded-[.95em] bg-linear-135 from-[#3ddc84] to-[#16a3b8] shadow-[inset_0_1px_0_rgba(255,255,255,.35),0_1em_2em_-.6em_rgba(0,0,0,.6)] transition-[translate] duration-900 ease-[cubic-bezier(.2,.7,.2,1)]">
                  <svg viewBox="0 0 24 24" class="size-[46%] fill-white">
                    <path d="M12 2.5l2.3 7.2 7.2 2.3-7.2 2.3L12 21.5l-2.3-7.2L2.5 12l7.2-2.3z" />
                  </svg>
                </span>
                <span
                  class="absolute top-[12.5em] -left-[2.2em] z-30 grid size-[2.6em] rotate-8 translate-x-[calc(var(--mx,0)*1.4em)] translate-y-[calc(var(--my,0)*1.4em)] place-items-center rounded-[.95em] bg-linear-135 from-[#ffb347] to-[#ff6a88] shadow-[inset_0_1px_0_rgba(255,255,255,.35),0_1em_2em_-.6em_rgba(0,0,0,.6)] transition-[translate] duration-900 ease-[cubic-bezier(.2,.7,.2,1)]">
                  <svg viewBox="0 0 24 24" class="size-[46%] fill-white">
                    <path d="M13 2L4.5 13.5H11L10 22l8.5-11.5H12z" />
                  </svg>
                </span>

                <!-- Notification card -->
                <div
                  class="absolute top-[6.4em] -right-[3.4em] z-40 flex w-[15em] translate-x-[calc(var(--mx,0)*1.5em)] translate-y-[calc(var(--my,0)*1.5em)] items-start gap-[.75em] rounded-[1.1em] border border-white/10 bg-[#121522]/65 px-[.95em] py-[.85em] shadow-[inset_0_1px_0_rgba(255,255,255,.06),0_1.6em_3em_-1em_rgba(0,0,0,.65)] backdrop-blur-[14px] backdrop-saturate-150 transition-[translate] duration-900 ease-[cubic-bezier(.2,.7,.2,1)]">
                  <span
                    class="grid size-[2.3em] shrink-0 place-items-center rounded-[.65em] bg-linear-135 from-[#5b7cff] to-[#9b7bff] shadow-[inset_0_1px_0_rgba(255,255,255,.35)]">
                    <span
                      class="font-['Playfair_Display',Georgia,serif] text-[1.3em] leading-none text-white italic">A</span>
                  </span>
                  <div class="min-w-0 flex-1">
                    <p class="flex justify-between gap-[.6em] text-[.7em] text-[#c7cbe0]"><b
                        class="font-semibold text-white">Abbas Apps Hub</b><time class="text-[#6b7189]">now</time></p>
                    <p class="mt-[.25em] text-[.76em] leading-[1.4] text-[#d5d8e8]">Your app is live on the App Store
                      &amp; Play Store.</p>
                  </div>
                </div>

                <!-- Terminal card -->
                <div
                  class="absolute bottom-[2.4em] -left-[3.2em] z-40 w-[15.5em] translate-x-[calc(var(--mx,0)*1.2em)] translate-y-[calc(var(--my,0)*1.2em)] rounded-[1.1em] border border-white/10 bg-[#121522]/65 px-[1em] pt-[.9em] pb-[1em] font-['Geist_Mono',ui-monospace,monospace] shadow-[inset_0_1px_0_rgba(255,255,255,.06),0_1.6em_3em_-1em_rgba(0,0,0,.65)] backdrop-blur-[14px] backdrop-saturate-150 transition-[translate] duration-900 ease-[cubic-bezier(.2,.7,.2,1)]">
                  <div class="mb-[.7em] flex gap-[.35em]">
                    <span class="block size-[.5em] rounded-full bg-[#ff5f57]"></span>
                    <span class="block size-[.5em] rounded-full bg-[#febc2e]"></span>
                    <span class="block size-[.5em] rounded-full bg-[#28c840]"></span>
                  </div>
                  <p class="text-[.72em] leading-[1.75] whitespace-nowrap text-[#cfd3e6]"><span
                      class="text-[#9b7bff]">$</span> build --ios --android</p>
                  <p class="text-[.72em] leading-[1.75] whitespace-nowrap text-[#3ddc84]">✓ 2 builds succeeded</p>
                  <p class="text-[.72em] leading-[1.75] whitespace-nowrap text-[#cfd3e6]"><span
                      class="text-[#9b7bff]">$</span><span
                      class="ml-[.2em] inline-block h-[1.05em] w-[.55em] animate-pulse bg-[#cfd3e6] align-[-.18em] motion-reduce:animate-none"></span>
                  </p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- About -->
      <section id="about" aria-label="About" data-reveal class="group/sec relative overflow-hidden">
        <div
          class="mx-auto grid min-h-dvh max-w-[1440px] content-center items-center justify-items-center gap-y-[clamp(36px,6vh,64px)] px-[clamp(20px,5vw,72px)] pt-[calc(56px+clamp(32px,6vh,72px))] pb-[clamp(48px,8vh,96px)] text-center lg:landscape:grid-cols-[minmax(0,1.08fr)_minmax(0,1fr)] lg:landscape:justify-items-stretch lg:landscape:gap-x-[clamp(24px,4vw,64px)] lg:landscape:pt-[calc(64px+clamp(24px,4vh,48px))] lg:landscape:text-left">

          <p
            class="max-w-[640px] text-[length:clamp(21px,5.6vw,30px)] leading-[1.5] font-medium tracking-[-.02em] text-[#9aa1b9] lg:landscape:text-[length:clamp(24px,min(2.5vw,4.4vh),40px)] opacity-0 translate-y-6 transition-[opacity,translate] duration-1000 ease-[cubic-bezier(.2,.7,.2,1)] group-data-inview/sec:translate-y-0 group-data-inview/sec:opacity-100 motion-reduce:translate-y-0 motion-reduce:transition-none">
            <strong class="font-semibold text-[#f3f4fa]">Abbas Apps Hub</strong> is a software company delivering
            top-notch mobile applications
            for Google Play Store — crafted with
            <em
              class="bg-linear-100 from-[#8ea2ff] via-[#b99cff] via-45% to-[#5fe3ad] bg-clip-text pr-[.06em] font-['Playfair_Display',Georgia,serif] font-normal tracking-[-.01em] text-transparent italic">professional
              care.</em>
          </p>

          <!-- Android with orbiting apps (sized in em, like the hero stage). Each app tile spins against its orbit so it stays upright. -->
          <div aria-hidden="true"
            class="flex justify-center opacity-0 translate-y-10 scale-97 transition-[opacity,translate,scale] delay-150 duration-1400 ease-[cubic-bezier(.2,.7,.2,1)] group-data-inview/sec:translate-y-0 group-data-inview/sec:scale-100 group-data-inview/sec:opacity-100 motion-reduce:translate-y-0 motion-reduce:scale-100 motion-reduce:transition-none">
            <div
              class="relative size-[36em] shrink-0 text-[length:min(2.4vw,15px)] leading-[1.2] lg:landscape:text-[length:min(1.08vw,1.62vh,22px)]">

              <div
                class="pointer-events-none absolute top-1/2 left-1/2 size-[44em] -translate-x-1/2 -translate-y-1/2 bg-[radial-gradient(closest-side,rgba(61,220,132,.2),rgba(91,124,255,.08)_55%,transparent)]">
              </div>

              <!-- Outer orbit: glowing dots (desktop) -->
              <div
                class="absolute top-1/2 left-1/2 hidden size-[44em] -translate-x-1/2 -translate-y-1/2 rounded-full border border-white/5 lg:landscape:block">
                <div class="relative size-full animate-spin [animation-duration:90s]! motion-reduce:animate-none">
                  <span
                    class="absolute -top-[3px] left-1/2 -ml-[3px] size-[6px] rounded-full bg-[#9b7bff] shadow-[0_0_12px_2px_#9b7bff]"></span>
                  <span
                    class="absolute -bottom-[3px] left-1/2 -ml-[3px] size-[6px] rounded-full bg-[#3ddc84] shadow-[0_0_12px_2px_#3ddc84]"></span>
                </div>
              </div>

              <!-- Middle orbit: 4 apps, counter-clockwise -->
              <div
                class="absolute top-1/2 left-1/2 size-[32em] -translate-x-1/2 -translate-y-1/2 rounded-full border border-dashed border-white/8">
                <div
                  class="relative size-full animate-spin [animation-direction:reverse]! [animation-duration:56s]! motion-reduce:animate-none">
                  <span
                    class="absolute top-[14.64%] left-[85.36%] grid size-[3.6em] -translate-x-1/2 -translate-y-1/2 animate-spin place-items-center rounded-[1em] bg-linear-135 from-[#ffd166] to-[#ff9f43] shadow-[inset_0_1px_0_rgba(255,255,255,.35),0_1em_2em_-.6em_rgba(0,0,0,.6)] [animation-duration:56s]! motion-reduce:animate-none">
                    <svg viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round"
                      stroke-linejoin="round" class="size-[48%]">
                      <rect x="3" y="7" width="18" height="13" rx="3" />
                      <path d="M8.5 7l1.5-2.5h4L15.5 7" />
                      <circle cx="12" cy="13.5" r="3.5" />
                    </svg>
                  </span>
                  <span
                    class="absolute top-[85.36%] left-[85.36%] grid size-[3.6em] -translate-x-1/2 -translate-y-1/2 animate-spin place-items-center rounded-[1em] bg-linear-135 from-[#3ddc84] to-[#16a3b8] shadow-[inset_0_1px_0_rgba(255,255,255,.35),0_1em_2em_-.6em_rgba(0,0,0,.6)] [animation-duration:56s]! motion-reduce:animate-none">
                    <svg viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round"
                      stroke-linejoin="round" class="size-[48%]">
                      <path d="M5.5 8h13l-1 12.5h-11z" />
                      <path d="M9 8V7a3 3 0 0 1 6 0v1" />
                    </svg>
                  </span>
                  <span
                    class="absolute top-[85.36%] left-[14.64%] grid size-[3.6em] -translate-x-1/2 -translate-y-1/2 animate-spin place-items-center rounded-[1em] bg-linear-135 from-[#f472b6] to-[#a855f7] shadow-[inset_0_1px_0_rgba(255,255,255,.35),0_1em_2em_-.6em_rgba(0,0,0,.6)] [animation-duration:56s]! motion-reduce:animate-none">
                    <svg viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round"
                      stroke-linejoin="round" class="size-[48%]">
                      <path
                        d="M12 20s-7.5-4.6-7.5-10.2A4.3 4.3 0 0 1 12 7.2a4.3 4.3 0 0 1 7.5 2.6C19.5 15.4 12 20 12 20z" />
                    </svg>
                  </span>
                  <span
                    class="absolute top-[14.64%] left-[14.64%] grid size-[3.6em] -translate-x-1/2 -translate-y-1/2 animate-spin place-items-center rounded-[1em] bg-linear-135 from-[#5b7cff] to-[#38bdf8] shadow-[inset_0_1px_0_rgba(255,255,255,.35),0_1em_2em_-.6em_rgba(0,0,0,.6)] [animation-duration:56s]! motion-reduce:animate-none">
                    <svg viewBox="0 0 24 24" class="size-[48%] fill-white">
                      <path d="M8 5.5v13l10.5-6.5z" />
                    </svg>
                  </span>
                </div>
              </div>

              <!-- Inner orbit: 3 apps, clockwise -->
              <div
                class="absolute top-1/2 left-1/2 size-[21em] -translate-x-1/2 -translate-y-1/2 rounded-full border border-white/8">
                <div class="relative size-full animate-spin [animation-duration:34s]! motion-reduce:animate-none">
                  <span
                    class="absolute top-0 left-1/2 grid size-[3.1em] -translate-x-1/2 -translate-y-1/2 animate-spin place-items-center rounded-[.9em] bg-linear-135 from-[#7b8cff] to-[#a978ff] shadow-[inset_0_1px_0_rgba(255,255,255,.35),0_1em_2em_-.6em_rgba(0,0,0,.6)] [animation-direction:reverse]! [animation-duration:34s]! motion-reduce:animate-none">
                    <svg viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round"
                      stroke-linejoin="round" class="size-[48%]">
                      <path
                        d="M5 5.5h14A1.5 1.5 0 0 1 20.5 7v8.5A1.5 1.5 0 0 1 19 17h-9l-4.5 3.5V17H5a1.5 1.5 0 0 1-1.5-1.5V7A1.5 1.5 0 0 1 5 5.5z" />
                    </svg>
                  </span>
                  <span
                    class="absolute top-[75%] left-[93.3%] grid size-[3.1em] -translate-x-1/2 -translate-y-1/2 animate-spin place-items-center rounded-[.9em] bg-linear-135 from-[#ff8a5b] to-[#ff5f8f] shadow-[inset_0_1px_0_rgba(255,255,255,.35),0_1em_2em_-.6em_rgba(0,0,0,.6)] [animation-direction:reverse]! [animation-duration:34s]! motion-reduce:animate-none">
                    <svg viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round"
                      stroke-linejoin="round" class="size-[48%]">
                      <path d="M9 18V6l10-2v12" />
                      <circle cx="6.5" cy="18" r="2.5" />
                      <circle cx="16.5" cy="16" r="2.5" />
                    </svg>
                  </span>
                  <span
                    class="absolute top-[75%] left-[6.7%] grid size-[3.1em] -translate-x-1/2 -translate-y-1/2 animate-spin place-items-center rounded-[.9em] bg-linear-135 from-[#34d3c6] to-[#3b82f6] shadow-[inset_0_1px_0_rgba(255,255,255,.35),0_1em_2em_-.6em_rgba(0,0,0,.6)] [animation-direction:reverse]! [animation-duration:34s]! motion-reduce:animate-none">
                    <svg viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round"
                      stroke-linejoin="round" class="size-[48%]">
                      <path d="M12 21s-6.5-5.8-6.5-11a6.5 6.5 0 0 1 13 0c0 5.2-6.5 11-6.5 11z" />
                      <circle cx="12" cy="10" r="2.3" />
                    </svg>
                  </span>
                </div>
              </div>

              <!-- Android -->
              <div class="absolute top-1/2 left-1/2 size-[11em] -translate-x-1/2 -translate-y-1/2">
                <span
                  class="absolute inset-0 animate-ping rounded-[2.8em] bg-[#3ddc84]/12 [animation-duration:3.2s]! motion-reduce:animate-none"></span>
                <div
                  class="relative grid size-full place-items-center rounded-[2.8em] border border-white/10 bg-linear-145 from-[#15261f] via-[#0b0f1a] to-[#101a2b] shadow-[inset_0_1px_0_rgba(255,255,255,.08),0_2em_5em_-1em_rgba(61,220,132,.4)]">
                  <svg viewBox="0 0 120 140" class="h-[7em] w-[6em] drop-shadow-[0_0_1.4em_rgba(61,220,132,.5)]">
                    <g fill="#3ddc84">
                      <path d="M26 46a34 34 0 0 1 68 0z" />
                      <path d="M26 51h68v46a10 10 0 0 1-10 10H36a10 10 0 0 1-10-10z" />
                      <rect x="8" y="53" width="13" height="40" rx="6.5" />
                      <rect x="99" y="53" width="13" height="40" rx="6.5" />
                      <rect x="40" y="100" width="13" height="32" rx="6.5" />
                      <rect x="67" y="100" width="13" height="32" rx="6.5" />
                    </g>
                    <path d="M44 21L36 7M76 21l8-14" stroke="#3ddc84" stroke-width="4" stroke-linecap="round" />
                    <circle cx="47" cy="33" r="3.6" fill="#0b0f1a" />
                    <circle cx="73" cy="33" r="3.6" fill="#0b0f1a" />
                  </svg>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

    </main>
  </div>

  <script>
    // Reveal once Tailwind has generated its styles (avoids a flash of unstyled content), then trigger the entrance.
    (function () {
      var app = document.getElementById('app'), start = performance.now();
      function styled() { return getComputedStyle(document.body).backgroundColor === 'rgb(5, 6, 11)'; }
      (function wait() {
        if (!styled() && performance.now() - start < 3000) return requestAnimationFrame(wait);
        app.hidden = false;
        startScrollEffects();
        requestAnimationFrame(function () {
          requestAnimationFrame(function () { document.body.setAttribute('data-ready', ''); });
        });
      })();
    })();

    // Scroll-spy for the nav, glass header once scrolled, and fade-in of sections as they enter the viewport.
    function startScrollEffects() {
      var header = document.querySelector('[data-header]'),
        links = Array.prototype.slice.call(document.querySelectorAll('[data-spy]')),
        sections = links.map(function (a) { return document.querySelector(a.getAttribute('href')); }),
        frame = 0;

      function update() {
        frame = 0;
        var line = innerHeight * 0.4, current = sections[0];
        sections.forEach(function (s) { if (s.getBoundingClientRect().top <= line) current = s; });
        if (innerHeight + scrollY >= document.documentElement.scrollHeight - 2) current = sections[sections.length - 1];
        links.forEach(function (a, i) {
          var on = sections[i] === current;
          a.toggleAttribute('data-active', on);
          if (on) a.setAttribute('aria-current', 'true'); else a.removeAttribute('aria-current');
        });
        header.toggleAttribute('data-scrolled', scrollY > 8);
      }
      function queue() { if (!frame) frame = requestAnimationFrame(update); }
      addEventListener('scroll', queue, { passive: true });
      addEventListener('resize', queue);

      // The page was hidden while Tailwind loaded, so the browser couldn't jump to a #section link — do it now.
      var target = location.hash && document.getElementById(location.hash.slice(1));
      if (target) target.scrollIntoView({ behavior: 'instant' });
      update();

      var reveals = document.querySelectorAll('[data-reveal]');
      if (!('IntersectionObserver' in window)) {
        reveals.forEach(function (el) { el.setAttribute('data-inview', ''); });
        return;
      }
      var io = new IntersectionObserver(function (entries) {
        entries.forEach(function (e) {
          if (e.isIntersecting) { e.target.setAttribute('data-inview', ''); io.unobserve(e.target); }
        });
      }, { threshold: 0.2 });
      reveals.forEach(function (el) { io.observe(el); });
    }

    // Gentle parallax on the phone stage — desktop pointers only, off for reduced motion.
    (function () {
      if (!matchMedia('(pointer: fine)').matches || matchMedia('(prefers-reduced-motion: reduce)').matches) return;
      var root = document.documentElement, frame = 0, x = 0, y = 0;
      function apply() {
        root.style.setProperty('--mx', x.toFixed(3));
        root.style.setProperty('--my', y.toFixed(3));
        frame = 0;
      }
      addEventListener('pointermove', function (e) {
        x = (e.clientX / innerWidth) * 2 - 1;
        y = (e.clientY / innerHeight) * 2 - 1;
        if (!frame) frame = requestAnimationFrame(apply);
      }, { passive: true });
      document.addEventListener('pointerleave', function () {
        x = 0; y = 0;
        if (!frame) frame = requestAnimationFrame(apply);
      });
    })();

    // mailto: only works when the visitor's device has a default email app — most desktops using webmail don't,
    // so the click does nothing. On desktop, open Gmail's compose window instead; phones keep mailto: (opens their mail app).
    document.querySelectorAll('a[href^="mailto:"]').forEach(function (link) {
      link.addEventListener('click', function (e) {
        if (!matchMedia('(hover: hover) and (pointer: fine)').matches) return;
        e.preventDefault();
        var to = link.getAttribute('href').slice('mailto:'.length);
        window.open('https://mail.google.com/mail/?view=cm&fs=1&to=' + encodeURIComponent(to), '_blank', 'noopener');
      });
    });
  </script>
</body>

</html>