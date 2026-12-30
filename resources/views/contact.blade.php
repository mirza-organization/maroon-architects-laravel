@php
    // Project types from MARC website brief v03, section 7 (Contact).
    $projectTypes = [
        'House',
        'Renovation',
        'Office',
        'Shop or restaurant',
        'Other',
    ];
@endphp

<x-marc-layout
    pageTitle="Contact Us"
    description="Contact Maroon Architects for your Construction, Interior Design, and Architecture works."
>
    <main>
        <!-- ============ CONTACT INTRO ============ -->
        <section class="bg-white pt-28 pb-16 md:pt-32 md:pb-18 lg:pt-36 lg:pb-24">
            <div data-reveal class="mx-auto w-full max-w-346 px-[clamp(24px,5.5556vw,80px)] translate-y-2.5 transition-transform duration-700 ease-[ease] data-revealed:translate-none motion-reduce:translate-none motion-reduce:transition-none">
                <p class="mb-4 text-[.75rem] font-extrabold tracking-[.12em] uppercase">Get in Touch</p>
                <h1 class="max-w-[24ch] font-(family-name:--standard-heading-fonts) text-[clamp(2rem,8.2vw,2.6rem)] leading-[1.12] font-medium tracking-tight text-(--standard-royal-purple) text-pretty md:text-[clamp(2.35rem,3.75vw,3.4rem)] lg:max-w-[21ch]">
                    <x-two-tone text="Ready to Start?" />
                </h1>
                <p class="mt-4 max-w-[49ch] text-base leading-[1.75] wrap-break-word md:mt-6">
                    Visit our office or send us a message about your project. We are ready to assist you with architecture, interiors and construction.
                </p>
            </div>
        </section>

        <!-- ============ CONTACT DETAILS & FORM ============ -->
        <section class="border-t border-black/10 bg-(--standard-light-background) py-16 md:py-18 lg:py-24" aria-label="Contact details">
            <div class="mx-auto w-full max-w-346 px-[clamp(24px,5.5556vw,80px)] grid grid-cols-1 items-start gap-8 md:gap-10 lg:grid-cols-2 lg:gap-x-[clamp(24px,4.4444vw,64px)]">
                <div data-reveal class="min-w-0 translate-y-2.5 transition-transform duration-700 ease-[ease] data-revealed:translate-none motion-reduce:translate-none motion-reduce:transition-none">
                    <h2 class="font-(family-name:--standard-heading-fonts) text-[clamp(2.1rem,3.25vw,3rem)] leading-[1.12] font-medium tracking-tight text-(--standard-royal-purple)">
                        <x-two-tone text="Let's Connect" />
                    </h2>
                    <p class="mt-4 max-w-[62ch] text-base leading-[1.75] wrap-break-word md:mt-6">
                        We&rsquo;re here to help! Reach out to us through any of the following channels, and our team will get back to you as soon as possible.
                    </p>
                    <dl class="mt-8 border-t border-black">
                        <div class="grid grid-cols-1 gap-1 border-b border-black/15 py-4 sm:grid-cols-[140px_minmax(0,1fr)] sm:gap-4">
                            <dt class="text-sm font-bold">Our Location</dt>
                            <dd class="leading-relaxed">
                                @if (config('sitedetails.map_url') && config('sitedetails.map_url') !== '#')
                                    <a href="{{ config('sitedetails.map_url') }}" target="_blank" rel="noopener" class="underline decoration-black/30 underline-offset-4 hover:text-(--standard-royal-purple) hover:decoration-(--standard-royal-purple)">{{ config('sitedetails.address') }}</a>
                                @else
                                    {{ config('sitedetails.address') }}
                                @endif
                            </dd>
                        </div>
                        <div class="grid grid-cols-1 gap-1 border-b border-black/15 py-4 sm:grid-cols-[140px_minmax(0,1fr)] sm:gap-4">
                            <dt class="text-sm font-bold">Call Us</dt>
                            <dd class="leading-relaxed">
                                <a href="tel:{{ str_replace(' ', '', config('sitedetails.mobile')) }}" class="underline decoration-black/30 underline-offset-4 hover:text-(--standard-royal-purple) hover:decoration-(--standard-royal-purple)">{{ config('sitedetails.mobile') }}</a>
                                @if (config('sitedetails.phone2'))
                                    <br><a href="tel:{{ str_replace(' ', '', config('sitedetails.phone2')) }}" class="underline decoration-black/30 underline-offset-4 hover:text-(--standard-royal-purple) hover:decoration-(--standard-royal-purple)">{{ config('sitedetails.phone2') }}</a>
                                @endif
                            </dd>
                        </div>
                        <div class="grid grid-cols-1 gap-1 border-b border-black/15 py-4 sm:grid-cols-[140px_minmax(0,1fr)] sm:gap-4">
                            <dt class="text-sm font-bold">Email Us</dt>
                            <dd class="leading-relaxed wrap-anywhere"><a href="mailto:{{ config('sitedetails.email') }}" class="underline decoration-black/30 underline-offset-4 hover:text-(--standard-royal-purple) hover:decoration-(--standard-royal-purple)">{{ config('sitedetails.email') }}</a></dd>
                        </div>
                        @if (config('sitedetails.whatsapp_url') && config('sitedetails.whatsapp_url') !== '#')
                            <div class="grid grid-cols-1 gap-1 border-b border-black/15 py-4 sm:grid-cols-[140px_minmax(0,1fr)] sm:gap-4">
                                <dt class="text-sm font-bold">WhatsApp</dt>
                                <dd class="leading-relaxed"><a href="{{ config('sitedetails.whatsapp_url') }}?text={{ urlencode('Hello MARC, I would like to discuss a project.') }}" target="_blank" rel="noopener" class="underline decoration-black/30 underline-offset-4 hover:text-(--standard-royal-purple) hover:decoration-(--standard-royal-purple)">Chat with us on WhatsApp</a></dd>
                            </div>
                        @endif
                        @if (config('sitedetails.social.instagram') && config('sitedetails.social.instagram') !== '#')
                            <div class="grid grid-cols-1 gap-1 border-b border-black/15 py-4 sm:grid-cols-[140px_minmax(0,1fr)] sm:gap-4">
                                <dt class="text-sm font-bold">Instagram</dt>
                                <dd class="leading-relaxed wrap-anywhere"><a href="{{ config('sitedetails.social.instagram') }}" target="_blank" rel="noopener" class="underline decoration-black/30 underline-offset-4 hover:text-(--standard-royal-purple) hover:decoration-(--standard-royal-purple)">instagram.com/maroon.architects</a></dd>
                            </div>
                        @endif
                        @if (config('sitedetails.working_days') || config('sitedetails.closed_days'))
                            <div class="grid grid-cols-1 gap-1 border-b border-black/15 py-4 sm:grid-cols-[140px_minmax(0,1fr)] sm:gap-4">
                                <dt class="text-sm font-bold">Business Hours</dt>
                                <dd class="leading-relaxed">{{ config('sitedetails.working_days') }}<br>{{ config('sitedetails.closed_days') }}</dd>
                            </div>
                        @endif
                    </dl>
                </div>

                <!-- Enquiry form: MARC website brief v03, section 7 (Contact).
                     Each enquiry is saved for the admin panel and emailed to MARC.
                     "Thank you" shows only after it has really been sent. -->
                <form id="contactForm" method="POST" action="{{ route('contact.store') }}" data-reveal class="relative grid min-w-0 gap-5 rounded-2xl border border-black/10 bg-white p-6 translate-y-2.5 transition-transform duration-700 ease-[ease] data-revealed:translate-none motion-reduce:translate-none motion-reduce:transition-none md:rounded-[20px] lg:p-8">
                    @csrf
                    <input type="hidden" name="form_started_at" value="{{ time() }}">
                    <h2 class="font-(family-name:--standard-subheading-fonts) text-2xl text-(--standard-royal-purple) sm:text-3xl"><x-two-tone text="Send Us a Message" /></h2>
                    @if (session('success'))
                        <p role="status" class="rounded-xl border border-green-700/30 bg-green-50 px-4 py-3 text-sm leading-relaxed text-green-800">{{ session('success') }}</p>
                    @endif
                    @if (session('error'))
                        <p role="alert" class="rounded-xl border border-red-700/30 bg-red-50 px-4 py-3 text-sm leading-relaxed text-red-800">{{ session('error') }}</p>
                    @endif
                    @if ($errors->any())
                        <p role="alert" class="rounded-xl border border-red-700/30 bg-red-50 px-4 py-3 text-sm leading-relaxed text-red-800">Please check the form and try again, or call us on {{ config('sitedetails.mobile') }}.</p>
                    @endif
                    {{-- Spam protection without puzzles (brief section 7): this honeypot
                         field is hidden from people, so only bots fill it in.
                         Do not ask for CNIC, full address or files in this form. --}}
                    <div aria-hidden="true" class="absolute -left-[9999px] top-auto h-px w-px overflow-hidden">
                        <label>
                            Website
                            <input type="text" name="website" tabindex="-1" autocomplete="off">
                        </label>
                    </div>
                    {{-- Group: your details --}}
                    <div class="grid gap-5 sm:grid-cols-2">
                    <label class="grid gap-2 text-sm font-bold">
                        Name *
                        <input type="text" name="name" value="{{ old('name') }}" autocomplete="name" required class="w-full rounded-xl border border-black/25 bg-white px-4 py-3 text-base font-normal focus:border-(--standard-royal-purple) focus:outline-2 focus:outline-(--standard-royal-purple)/30">
                    </label>
                    <label class="grid gap-2 text-sm font-bold">
                        Phone or WhatsApp *
                        <input type="tel" name="phone" value="{{ old('phone') }}" autocomplete="tel" required class="w-full rounded-xl border border-black/25 bg-white px-4 py-3 text-base font-normal focus:border-(--standard-royal-purple) focus:outline-2 focus:outline-(--standard-royal-purple)/30">
                    </label>
                    </div>
                    <label class="grid gap-2 text-sm font-bold">
                        Email Address (optional)
                        <input type="email" name="email" value="{{ old('email') }}" autocomplete="email" class="w-full rounded-xl border border-black/25 bg-white px-4 py-3 text-base font-normal focus:border-(--standard-royal-purple) focus:outline-2 focus:outline-(--standard-royal-purple)/30">
                    </label>
                    {{-- Group: project details --}}
                    <div class="grid gap-5 sm:grid-cols-2">
                    <label class="grid gap-2 text-sm font-bold">
                        Project Type *
                        <select name="project_type" required class="w-full rounded-xl border border-black/25 bg-white px-4 py-3 text-base font-normal focus:border-(--standard-royal-purple) focus:outline-2 focus:outline-(--standard-royal-purple)/30">
                            <option value="">Select a project type</option>
                            @foreach ($projectTypes as $projectType)
                                <option value="{{ $projectType }}" @selected(old('project_type') === $projectType)>{{ $projectType }}</option>
                            @endforeach
                        </select>
                    </label>
                    <label class="grid gap-2 text-sm font-bold">
                        Place *
                        <input type="text" name="place" value="{{ old('place') }}" placeholder="City or area" required class="w-full rounded-xl border border-black/25 bg-white px-4 py-3 text-base font-normal focus:border-(--standard-royal-purple) focus:outline-2 focus:outline-(--standard-royal-purple)/30">
                    </label>
                    </div>
                    <label class="grid gap-2 text-sm font-bold">
                        Size (optional)
                        <input type="text" name="size" value="{{ old('size') }}" placeholder="For example: 1 kanal or 3,000 sq ft" class="w-full rounded-xl border border-black/25 bg-white px-4 py-3 text-base font-normal focus:border-(--standard-royal-purple) focus:outline-2 focus:outline-(--standard-royal-purple)/30">
                    </label>
                    <label class="grid gap-2 text-sm font-bold">
                        Message (optional)
                        <textarea name="message" rows="5" class="w-full rounded-xl border border-black/25 bg-white px-4 py-3 text-base font-normal focus:border-(--standard-royal-purple) focus:outline-2 focus:outline-(--standard-royal-purple)/30">{{ old('message') }}</textarea>
                    </label>
                    <label class="flex items-start gap-3 text-sm font-normal leading-relaxed">
                        <input type="checkbox" name="agreement" value="1" @checked(old('agreement')) required class="mt-1 size-4 shrink-0 accent-(--standard-royal-purple)">
                        <span>I agree to be contacted about my enquiry. See our <a href="/privacy" class="font-bold underline decoration-black/30 underline-offset-4 hover:text-(--standard-royal-purple) hover:decoration-(--standard-royal-purple)">Privacy</a> page. *</span>
                    </label>
                    <button type="submit" class="mt-2 w-full cursor-pointer rounded-full bg-[#4d0e12] px-7 py-4 text-center text-base font-bold text-white shadow-[0_8px_24px_rgba(77,14,18,.25)] transition hover:bg-black focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#4d0e12]">
                        Submit
                    </button>
                </form>
            </div>
        </section>
    </main>

</x-marc-layout>
