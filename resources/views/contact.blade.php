@php
    $services = [
        'Business Setup',
        'PRO Services',
        'Golden Visa',
        'All Emirates Family Visa',
        'Domestic Visa',
        'Maid Visa',
        'Driving License',
        'Document Attestation',
        'Legal Translation',
        'Traffic Services',
        'Vehicle Insurance',
        'Health Insurance',
        'Visit Visa',
        'Visa Extension',
        'Air Ticket',
        'Police Clearance (PCC)',
    ];
@endphp

<x-layout
    title="Contact Us - Docs&Biz | Typing Services in Abu Dhabi, UAE"
    description="Visit the Docs&Biz office in Mohamed Bin Zayed City, Abu Dhabi, call us, or send us a message on WhatsApp."
>
    <main>
        <!-- ============ CONTACT INTRO ============ -->
        <section class="bg-white pt-28 pb-16 md:pt-32 md:pb-18 lg:pt-36 lg:pb-24">
            <div data-reveal class="mx-auto w-full max-w-346 px-[clamp(24px,5.5556vw,80px)] translate-y-2.5 transition-transform duration-700 ease-[ease] data-revealed:translate-none motion-reduce:translate-none motion-reduce:transition-none">
                <p class="mb-4 text-[.75rem] font-extrabold tracking-[.12em] uppercase">Get in Touch</p>
                <h1 class="max-w-[24ch] font-(family-name:--standard-heading-fonts) text-[length:clamp(2rem,8.2vw,2.6rem)] leading-[1.12] font-medium tracking-[-.025em] text-(--standard-royal-purple) text-pretty md:text-[length:clamp(2.35rem,3.75vw,3.4rem)] lg:max-w-[21ch]">
                    <x-two-tone text="Ready to Start?" />
                </h1>
                <p class="mt-4 max-w-[49ch] text-base leading-[1.75] wrap-break-word md:mt-6">
                    Visit our office or send us a message. We are ready to assist you with all your business needs.
                </p>
            </div>
        </section>

        <!-- ============ CONTACT DETAILS & FORM ============ -->
        <section class="border-t border-black/10 bg-(--standard-light-background) py-16 md:py-18 lg:py-24" aria-label="Contact details">
            <div class="mx-auto w-full max-w-346 px-[clamp(24px,5.5556vw,80px)] grid grid-cols-1 items-start gap-8 md:gap-10 lg:grid-cols-2 lg:gap-x-[clamp(24px,4.4444vw,64px)]">
                <div data-reveal class="min-w-0 translate-y-2.5 transition-transform duration-700 ease-[ease] data-revealed:translate-none motion-reduce:translate-none motion-reduce:transition-none">
                    <h2 class="font-(family-name:--standard-heading-fonts) text-[length:clamp(2.1rem,3.25vw,3rem)] leading-[1.12] font-medium tracking-[-.025em] text-(--standard-royal-purple)">
                        <x-two-tone text="Let's Connect" />
                    </h2>
                    <p class="mt-4 max-w-[62ch] text-base leading-[1.75] wrap-break-word md:mt-6">
                        We&rsquo;re here to help! Reach out to us through any of the following channels, and our team will get back to you as soon as possible.
                    </p>
                    <dl class="mt-8 border-t border-black">
                        <div class="grid grid-cols-1 gap-1 border-b border-black/15 py-4 sm:grid-cols-[140px_minmax(0,1fr)] sm:gap-4">
                            <dt class="text-sm font-bold">Our Location</dt>
                            <dd class="leading-relaxed"><a href="{{ config('sitedetails.map_url') }}" target="_blank" rel="noopener" class="underline decoration-black/30 underline-offset-4 hover:text-(--standard-royal-purple) hover:decoration-(--standard-royal-purple)">{{ config('sitedetails.address') }}</a></dd>
                        </div>
                        <div class="grid grid-cols-1 gap-1 border-b border-black/15 py-4 sm:grid-cols-[140px_minmax(0,1fr)] sm:gap-4">
                            <dt class="text-sm font-bold">Call Us</dt>
                            <dd class="leading-relaxed">
                                <a href="tel:{{ str_replace(' ', '', config('sitedetails.mobile')) }}" class="underline decoration-black/30 underline-offset-4 hover:text-(--standard-royal-purple) hover:decoration-(--standard-royal-purple)">{{ config('sitedetails.mobile') }}</a> (Mobile)<br>
                                <a href="tel:{{ str_replace(' ', '', config('sitedetails.landline')) }}" class="underline decoration-black/30 underline-offset-4 hover:text-(--standard-royal-purple) hover:decoration-(--standard-royal-purple)">{{ config('sitedetails.landline') }}</a> (Landline)
                            </dd>
                        </div>
                        <div class="grid grid-cols-1 gap-1 border-b border-black/15 py-4 sm:grid-cols-[140px_minmax(0,1fr)] sm:gap-4">
                            <dt class="text-sm font-bold">Email Us</dt>
                            <dd class="leading-relaxed wrap-anywhere"><a href="mailto:{{ config('sitedetails.email') }}" class="underline decoration-black/30 underline-offset-4 hover:text-(--standard-royal-purple) hover:decoration-(--standard-royal-purple)">{{ config('sitedetails.email') }}</a></dd>
                        </div>
                        <div class="grid grid-cols-1 gap-1 border-b border-black/15 py-4 sm:grid-cols-[140px_minmax(0,1fr)] sm:gap-4">
                            <dt class="text-sm font-bold">WhatsApp</dt>
                            <dd class="leading-relaxed"><a href="{{ config('sitedetails.whatsapp_url') }}" target="_blank" rel="noopener" class="underline decoration-black/30 underline-offset-4 hover:text-(--standard-royal-purple) hover:decoration-(--standard-royal-purple)">Chat with us on WhatsApp</a></dd>
                        </div>
                        <div class="grid grid-cols-1 gap-1 border-b border-black/15 py-4 sm:grid-cols-[140px_minmax(0,1fr)] sm:gap-4">
                            <dt class="text-sm font-bold">Business Hours</dt>
                            <dd class="leading-relaxed">{{ config('sitedetails.working_days') }}<br>{{ config('sitedetails.closed_days') }}</dd>
                        </div>
                    </dl>
                </div>

                <!-- The form has no backend: it opens WhatsApp with the message filled in. -->
                <form id="contactForm" data-reveal data-whatsapp-url="{{ config('sitedetails.whatsapp_url') }}" class="grid min-w-0 gap-5 rounded-2xl border border-black/10 bg-white p-6 translate-y-2.5 transition-transform duration-700 ease-[ease] data-revealed:translate-none motion-reduce:translate-none motion-reduce:transition-none md:rounded-[20px] lg:p-8">
                    <h2 class="font-(family-name:--standard-subheading-fonts) text-2xl text-(--standard-royal-purple) sm:text-3xl"><x-two-tone text="Send Us a Message" /></h2>
                    <label class="grid gap-2 text-sm font-bold">
                        Full Name *
                        <input type="text" name="name" autocomplete="name" required class="w-full rounded-xl border border-black/25 bg-white px-4 py-3 text-base font-normal focus:border-(--standard-royal-purple) focus:outline-2 focus:outline-(--standard-royal-purple)/30">
                    </label>
                    <label class="grid gap-2 text-sm font-bold">
                        Email Address *
                        <input type="email" name="email" autocomplete="email" required class="w-full rounded-xl border border-black/25 bg-white px-4 py-3 text-base font-normal focus:border-(--standard-royal-purple) focus:outline-2 focus:outline-(--standard-royal-purple)/30">
                    </label>
                    <label class="grid gap-2 text-sm font-bold">
                        Phone Number *
                        <input type="tel" name="phone" autocomplete="tel" required class="w-full rounded-xl border border-black/25 bg-white px-4 py-3 text-base font-normal focus:border-(--standard-royal-purple) focus:outline-2 focus:outline-(--standard-royal-purple)/30">
                    </label>
                    <label class="grid gap-2 text-sm font-bold">
                        Service Interested In
                        <select name="service" class="w-full rounded-xl border border-black/25 bg-white px-4 py-3 text-base font-normal focus:border-(--standard-royal-purple) focus:outline-2 focus:outline-(--standard-royal-purple)/30">
                            <option value="">Select a service</option>
                            @foreach ($services as $service)
                                <option>{{ $service }}</option>
                            @endforeach
                            <option>Other</option>
                        </select>
                    </label>
                    <label class="grid gap-2 text-sm font-bold">
                        Message *
                        <textarea name="message" rows="5" required class="w-full rounded-xl border border-black/25 bg-white px-4 py-3 text-base font-normal focus:border-(--standard-royal-purple) focus:outline-2 focus:outline-(--standard-royal-purple)/30"></textarea>
                    </label>
                    <button type="submit" class="cursor-pointer justify-self-start rounded-full bg-(--standard-royal-purple) px-7 py-3.5 text-sm font-bold text-(--standard-light-text-color) transition hover:bg-(--standard-teal-blue) focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-(--standard-royal-purple)">
                        Send on WhatsApp
                    </button>
                </form>
            </div>
        </section>
    </main>

    @push('scripts')
        <script>
            /* Contact form: opens WhatsApp with the visitor's details filled in. */
            const contactForm = document.getElementById('contactForm');

            const sendContactForm = (event) => {
                event.preventDefault();

                const formData = new FormData(contactForm);
                const service = formData.get('service') || 'Not selected';
                const message = [
                    'Name: ' + formData.get('name'),
                    'Email: ' + formData.get('email'),
                    'Phone: ' + formData.get('phone'),
                    'Service: ' + service,
                    'Message: ' + formData.get('message'),
                ].join('\n');

                window.open(contactForm.dataset.whatsappUrl + '?text=' + encodeURIComponent(message), '_blank', 'noopener');
            };

            contactForm.addEventListener('submit', sendContactForm);
        </script>
    @endpush
</x-layout>
