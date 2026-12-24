<x-layout title="About Us - Docs&Biz | Typing Services in UAE"
    description="Docs&Biz bridges the gap between business and government in UAE. Read our story, vision and mission, and meet the founders.">
    <main>
        <!-- ============ ABOUT INTRO ============ -->
        <section class="bg-white pt-28 pb-16 md:pt-32 md:pb-18 lg:pt-36 lg:pb-24">
            <div class="mx-auto w-full max-w-346 px-[clamp(24px,5.5556vw,80px)]">
                <div
                    class="grid grid-cols-1 items-start gap-8 md:gap-10 lg:grid-cols-2 lg:items-center lg:gap-x-[clamp(24px,4.4444vw,64px)] lg:gap-y-12">
                    <div data-reveal
                        class="min-w-0 translate-y-2.5 transition-transform duration-700 ease-[ease] data-revealed:translate-none motion-reduce:translate-none motion-reduce:transition-none">
                        <p class="mb-4 text-[.75rem] font-extrabold tracking-[.12em] uppercase">Who We Are</p>
                        <h1
                            class="max-w-[24ch] font-(family-name:--standard-heading-fonts) text-[clamp(2rem,8.2vw,2.6rem)] leading-[1.12] font-medium tracking-tight text-(--standard-royal-purple) text-pretty md:text-[clamp(2.35rem,3.75vw,3.4rem)] lg:max-w-[21ch]">
                            <x-two-tone text="Bridging the Gap Between Business & Government" />
                        </h1>
                        <p class="mt-4 max-w-[49ch] text-base leading-[1.75] wrap-break-word md:mt-6">
                            At {{ config('sitedetails.name') }}, we don&rsquo;t just process documents; we ensure your
                            business foundation is solid.
                        </p>
                    </div>
                    <div data-reveal
                        class="isolate grid aspect-[1.15] max-w-155 min-w-0 grid-cols-12 grid-rows-12 translate-y-2.5 transition-transform duration-700 ease-[ease] data-revealed:translate-none motion-reduce:translate-none motion-reduce:transition-none">
                        <img class="size-full min-h-0 min-w-0 rounded-2xl object-cover [grid-area:1/1/13/9] md:rounded-[20px]"
                            src="{{ asset('images/office.webp') }}" alt="Modern office interior">
                        <img class="z-1 size-full min-h-0 min-w-0 rounded-2xl border-[6px] border-white object-cover [grid-area:4/7/11/13] md:rounded-[20px]"
                            src="{{ asset('images/documents.webp') }}" alt="Two people reviewing documents at a desk">
                    </div>
                </div>
            </div>
        </section>

        <!-- ============ OUR STORY ============ -->
        <section class="bg-(--standard-light-background) py-16 md:py-18 lg:py-24" aria-label="Our story">
            <div
                class="mx-auto w-full max-w-346 px-[clamp(24px,5.5556vw,80px)] grid grid-cols-1 items-start gap-8 md:gap-10 lg:grid-cols-2 lg:gap-x-[clamp(24px,4.4444vw,64px)] lg:gap-y-12">
                <figure data-reveal
                    class="w-full max-w-[320px] min-w-0 translate-y-2.5 transition-transform duration-700 ease-[ease] data-revealed:translate-none motion-reduce:translate-none motion-reduce:transition-none lg:max-w-100">
                    <img class="aspect-4/5 w-full rounded-2xl object-cover object-[25%_center] md:rounded-[20px]"
                        src="{{ asset('images/team.webp') }}" alt="Team planning work at a whiteboard" loading="lazy">
                    <figcaption class="mt-4">
                        <p
                            class="font-(family-name:--standard-subheading-fonts) text-[1.3rem] leading-[1.35] text-(--standard-royal-purple)">
                            <x-two-tone text="10+ Years of Excellence" />
                        </p>
                        <p class="mt-2 text-[.76rem] leading-normal font-semibold">Trusted by 5000+ happy clients</p>
                    </figcaption>
                </figure>
                <div data-reveal
                    class="min-w-0 translate-y-2.5 transition-transform duration-700 ease-[ease] data-revealed:translate-none motion-reduce:translate-none motion-reduce:transition-none">
                    <p class="mb-4 text-[.75rem] font-extrabold tracking-[.12em] uppercase">Our Story</p>
                    <h2
                        class="mb-4 font-(family-name:--standard-heading-fonts) text-[clamp(2.1rem,3.25vw,3rem)] leading-[1.12] font-medium tracking-tight text-(--standard-royal-purple) text-balance md:mb-6">
                        <x-two-tone text="Your Trusted Partners in UAE" />
                    </h2>
                    <p
                        class="mb-6 font-(family-name:--standard-subheading-fonts) text-[clamp(1.25rem,1.8vw,1.55rem)] leading-normal">
                        From setup to compliance, we ensure your business foundation is solid.</p>
                    <p class="max-w-[62ch] text-base leading-[1.75] wrap-break-word">Our team of experts navigates the
                        complexities of government regulations so you can focus on what matters most: growing your
                        business.</p>
                    <p class="mt-4 max-w-[62ch] text-base leading-[1.75] wrap-break-word">We pride ourselves on
                        accuracy, speed, and 100% data privacy.</p>
                    <!-- Founders -->
                    <div class="mt-8 grid grid-cols-1 gap-6 sm:grid-cols-2">
                        <div>
                            <p class="font-(family-name:--standard-subheading-fonts) text-[1.3rem] leading-[1.35]">
                                Dummy Name
                            </p>
                            <p class="mt-2 text-[.76rem] leading-normal font-semibold">Founder & Chairman</p>
                        </div>
                        <div>
                            <p class="font-(family-name:--standard-subheading-fonts) text-[1.3rem] leading-[1.35]">
                                Dummy Name
                            </p>
                            <p class="mt-2 text-[.76rem] leading-normal font-semibold">Founder & CEO</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ============ FINAL CTA ============ -->
        <x-ready-to-start-section />

    </main>
</x-layout>
