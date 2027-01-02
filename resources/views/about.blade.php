<x-marc-layout pageTitle="About Us"
    description="Since 2019, Maroon Architects has shaped houses, offices and commercial buildings in Islamabad. Meet our founder, Haroon Sultan Khan, and read how our studio works.">

    <main>
        <!-- ============ FOUNDER MESSAGE ============ -->
        <section class="pb-28 pt-40 max-md:pb-16 max-md:pt-32" aria-label="Message from the founder">
            <div class="mx-auto w-[calc(100%-48px)] max-w-306 md:w-[calc(100%-128px)] xl:w-[calc(100%-160px)]">
                <div class="grid items-center gap-10 max-md:gap-12 lg:grid-cols-[.9fr_1.1fr] lg:gap-28">
                    <div
                        class="reveal transition-transform duration-700 ease-[ease] motion-reduce:transition-none @container max-w-184">
                        <h1
                            class="mb-8 whitespace-nowrap font-display text-[min(7.8cqw,3.2rem)] font-medium leading-[1.15] tracking-[-.015em]">
                            A message from our founder
                        </h1>
                        <p
                            class="max-w-176 font-serif text-[clamp(1.35rem,2.4vw,1.8rem)] leading-[1.45] text-[#4d0e12]">
                            Every space leaves a mark.
                        </p>
                        <p class="mt-[1.4rem] max-w-2xl leading-[1.85] text-[#525252]">
                            I ask two questions of every building we finish. Is it well made? Does it feel like it belongs to its owner? Everything we do at MARC is there to make both answers yes.
                        </p>
                    </div>
                    <figure
                        class="reveal transition-transform duration-700 ease-[ease] motion-reduce:transition-none relative aspect-3/4 overflow-hidden max-lg:order-first rounded-[20px] md:aspect-4/3 lg:aspect-11/12 bg-[#F0EFEB] after:absolute after:inset-0 after:bg-[linear-gradient(to_top,rgba(0,0,0,.55),transparent_55%)]">
                        <img class="absolute inset-0 size-full object-cover object-[70%_0%]"
                            src="{{ asset('images/about/haroon-sultan-khan-ceo.webp') }}"
                            alt="Haroon Sultan Khan, Principal Architect and CEO of Maroon Architects" width="1440"
                            height="1440" decoding="async" fetchpriority="high" />
                        <figcaption class="absolute inset-x-6 bottom-6 z-2 text-white">
                            <p class="font-serif text-[1.7rem]">Haroon Sultan Khan</p>
                            <p class="mt-[.35rem] text-[.78rem] font-bold uppercase tracking-[.22em] text-white/82">
                                Principal Architect & CEO, Maroon Architects
                            </p>
                        </figcaption>
                    </figure>
                </div>
            </div>
        </section>

        <!-- ============ OUR STORY ============ -->
        <section class="bg-(--standard-light-background) py-28 max-md:py-16" aria-label="Our story">
            <div
                class="mx-auto w-[calc(100%-48px)] max-w-306 md:w-[calc(100%-128px)] xl:w-[calc(100%-160px)] grid items-start gap-12 lg:grid-cols-[1.08fr_.92fr] lg:gap-28">
                <figure
                    class="reveal translate-y-2.5 transition-transform duration-700 ease-[ease] [&.in]:translate-none motion-reduce:translate-none motion-reduce:transition-none min-w-0">
                    <div class="relative pb-20" aria-hidden="true">
                        <img class="block aspect-3/4 w-[68%] rounded-[1.25rem] object-cover object-[40%_50%]"
                            src="{{ asset('images/about/founder-message-large.webp') }}" alt="" width="1440" height="960" loading="lazy" />
                        <img class="absolute bottom-0 left-[calc(68%-56px)] block aspect-4/3 w-[48%] rounded-[1.25rem] border-8 border-(--standard-light-background) object-cover object-right"
                            src="{{ asset('images/about/founder-message-small.webp') }}" alt="" width="960" height="640" loading="lazy" />
                    </div>
                    <figcaption class="mt-6">
                        <p class="font-serif text-[1.3rem] leading-[1.35]">
                            <span class="text-(--standard-maroon)">{{ config('sitedetails.stats.years_in_practice') }}</span> Years in Practice
                        </p>
                        <p class="mt-2 text-[.76rem] font-semibold leading-normal">{{ config('sitedetails.stats.projects_delivered') }} projects delivered</p>
                    </figcaption>
                </figure>
                <div
                    class="reveal translate-y-2.5 transition-transform duration-700 ease-[ease] [&.in]:translate-none motion-reduce:translate-none motion-reduce:transition-none min-w-0">
                    <p class="mb-4 text-[.75rem] font-extrabold uppercase tracking-[.12em]">Our Story</p>
                    <h2
                        class="mb-4 font-display text-[clamp(2.1rem,3.25vw,3rem)] font-medium leading-[1.12] tracking-tight text-balance md:mb-6">
                        <span class="text-(--standard-maroon)">MARC,</span> shapes spaces with clarity, craft and a quiet confidence.
                    </h2>
                    <p class="mb-6 font-serif text-[clamp(1.25rem,1.8vw,1.55rem)] leading-normal">
                        MARC (Maroon Architects), was founded by Haroon Sultan Khan.
                    </p>
                    <p class="max-w-[62ch] text-base leading-[1.75]">
                        Our work ranges from family houses to offices, restaurants and commercial buildings.
                        Some projects start with an empty plot. Others start with an existing building that
                        needs a new life.
                    </p>
                    <p class="mt-4 max-w-[62ch] text-base leading-[1.75]">
                        We study building traditions from many places and take from them what suits the project
                        in hand. That is why our projects don't all look alike: one house is wrapped in
                        terracotta, another turns inward to a court, and another is built around rough grey
                        stone.
                    </p>
                    <p class="mt-4 max-w-[62ch] text-base leading-[1.75]">
                        Today, architects, draftsmen, a visualizer and a site supervisor work as one team, from
                        the first sketch to the finished building.
                    </p>
                    {{-- These figures come from config/sitedetails.php. --}}
                    <div class="mt-8 grid grid-cols-1 gap-6 sm:grid-cols-2">
                        <div>
                            <p class="font-serif text-[1.3rem] leading-[1.35]">{{ config('sitedetails.stats.repeat_clients') }}</p>
                            <p class="mt-2 text-[.76rem] font-semibold leading-normal">Repeat & referral clients</p>
                        </div>
                        <div>
                            <p class="font-serif text-[1.3rem] leading-[1.35]">{{ config('sitedetails.stats.cities') }} Cities</p>
                            <p class="mt-2 text-[.76rem] font-semibold leading-normal">Where we have delivered projects</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ============ FINAL CTA ============ -->
        <x-ready-to-start-section />
    </main>
</x-marc-layout>
