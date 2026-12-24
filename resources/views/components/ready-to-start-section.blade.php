<section class="relative overflow-hidden border-t border-black/10 bg-white">
    <img src="{{ asset('images/meeting.webp') }}" alt="" aria-hidden="true"
        class="absolute inset-0 size-full object-cover" loading="lazy">
    <div class="absolute inset-0 bg-linear-to-r from-white via-white/90 to-white/60 lg:to-white/20"
        aria-hidden="true"></div>
    <div data-reveal
        class="relative mx-auto w-full max-w-346 px-[clamp(24px,5.5556vw,80px)] py-16 md:py-18 lg:py-24 text-left translate-y-2.5 transition-transform duration-700 ease-[ease] data-revealed:translate-none motion-reduce:translate-none motion-reduce:transition-none">
        <h2
            class="max-w-2xl font-(family-name:--standard-heading-fonts) text-4xl leading-tight font-medium tracking-[-.015em] text-(--standard-royal-purple) sm:text-5xl sm:leading-none lg:text-6xl">
            <x-two-tone text="Ready to Start?" />
        </h2>
        <p class="mt-5 max-w-lg leading-relaxed">Visit our office or send us a message. We are ready to
            assist you with all your business needs.</p>
        <x-contact-us-button href="{{ route('contact') }}" class="mt-6 lg:mt-8">Contact Us</x-contact-us-button>
    </div>
</section>
