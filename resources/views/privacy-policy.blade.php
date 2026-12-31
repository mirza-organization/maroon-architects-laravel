@php
    /* Keep this in step with the contact form, the cookies and the outside services the website uses. */
    $lastUpdated = '31 December 2026';

    $policySections = [
        [
            'title' => 'Information you give us',
            'paragraphs' => ['When you send an enquiry from our Contact page, we collect:'],
            'points' => [
                'Your name and your phone or WhatsApp number.',
                'Your project type and its place.',
                'Your email address, project size and message, if you choose to add them.',
                'Your agreement to be contacted, and the date and time of your enquiry.',
            ],
            'note' =>
                'Please do not send CNIC numbers, bank details or other sensitive information through the form. We do not need them to answer an enquiry.',
        ],
        [
            'title' => 'Information collected automatically',
            'paragraphs' => [
                'When you visit, our website keeps a short session record with your IP address, your browser type and the time of your last activity. It helps the website work and keeps the contact form secure.',
                'The form also checks how quickly it was filled in, so that we can block spam.',
            ],
        ],
        [
            'title' => 'How we use your information',
            'paragraphs' => ['We use your information to:'],
            'points' => [
                'Reply to your enquiry by phone, WhatsApp or email.',
                'Understand your project and prepare a proposal for you.',
                'Keep a record of our conversation with you.',
                'Protect the website from spam and misuse.',
            ],
            'note' => 'We do not sell your information, and we do not use it for advertising.',
        ],
        [
            'title' => 'Cookies',
            'paragraphs' => [
                'We use only two cookies, and both are needed for the website to work. One remembers your session and the other protects the contact form. They expire after about two hours without activity.',
                'We do not use advertising or analytics cookies.',
            ],
        ],
        [
            'title' => 'Other services',
            'paragraphs' => [
                'Your enquiry reaches our team by email, and our email service is provided by Google.',
                'Our website loads its fonts and styling from Google Fonts, Fontshare and jsDelivr. Your browser connects to them directly, so they can see your IP address.',
                'If you open our WhatsApp, Google Maps or Instagram links, you leave our website and their own privacy policies apply.',
            ],
        ],
        [
            'title' => 'Who can see your information',
            'paragraphs' => [
                'Only the Maroon Architects team, and the services that run our website and email, can see your enquiry. We share it with anyone else only if you ask us to, or if the law requires it.',
            ],
        ],
        [
            'title' => 'How long we keep it',
            'paragraphs' => [
                'We keep your enquiry only for as long as we need it to answer you, to work on your project or to meet our legal duties. You can ask us to delete it sooner.',
            ],
        ],
        [
            'title' => 'Your choices',
            'paragraphs' => ['You can contact us at any time to:'],
            'points' => [
                'Ask what information we hold about you.',
                'Correct anything that is wrong.',
                'Ask us to delete your information.',
                'Tell us to stop contacting you.',
            ],
        ],
        [
            'title' => 'Changes to this policy',
            'paragraphs' => [
                'If we change how we handle your information, we will update this page and the date at the top.',
            ],
        ],
    ];
@endphp

<x-marc-layout pageTitle="Privacy Policy"
    description="How Maroon Architects collects, uses and protects the information you share through our website and contact form.">

    <main>
        <!-- ============ PRIVACY INTRO ============ -->
        <section class="bg-white pt-28 pb-16 md:pt-32 md:pb-18 lg:pt-36 lg:pb-24">
            <div
                class="reveal mx-auto w-full max-w-346 px-[clamp(24px,5.5556vw,80px)] translate-y-2.5 transition-transform duration-700 ease-[ease] [&.in]:translate-none motion-reduce:translate-none motion-reduce:transition-none">
                <p class="mb-4 text-[.75rem] font-extrabold tracking-[.12em] uppercase">
                    Last updated: {{ $lastUpdated }}
                </p>
                <h1
                    class="font-display text-[clamp(2rem,8.2vw,2.6rem)] leading-[1.12] font-medium tracking-tight text-(--standard-maroon) md:text-[clamp(2.35rem,3.75vw,3.4rem)]">
                    Privacy Policy
                </h1>
                <p class="mt-4 max-w-[62ch] text-base leading-[1.75] md:mt-6">
                    You trust us with the details of your project, and we take care of them. This page explains what
                    Maroon Architects collects through this website, why we need it and the choices you have.
                </p>
            </div>
        </section>

        <!-- ============ PRIVACY DETAILS ============ -->
        <section class="border-t border-black/10 bg-(--standard-light-background) py-16 md:py-18 lg:py-24"
            aria-label="Privacy policy details">
            <div class="mx-auto w-full max-w-346 px-[clamp(24px,5.5556vw,80px)]">
                <div class="border-t border-black/15">
                    @foreach ($policySections as $policySection)
                        <div
                            class="reveal grid gap-4 border-b border-black/15 py-8 translate-y-2.5 transition-transform duration-700 ease-[ease] [&.in]:translate-none motion-reduce:translate-none motion-reduce:transition-none md:py-10 lg:grid-cols-[1fr_1.6fr] lg:gap-16">
                            <h2 class="font-serif text-2xl/snug text-(--standard-maroon)">
                                {{ $policySection['title'] }}
                            </h2>
                            <div class="grid max-w-[68ch] gap-4 text-base leading-[1.75]">
                                @foreach ($policySection['paragraphs'] as $paragraph)
                                    <p>{{ $paragraph }}</p>
                                @endforeach
                                @isset($policySection['points'])
                                    <ul class="grid list-disc gap-2 pl-5 marker:text-(--standard-maroon)">
                                        @foreach ($policySection['points'] as $point)
                                            <li>{{ $point }}</li>
                                        @endforeach
                                    </ul>
                                @endisset
                                @isset($policySection['note'])
                                    <p>{{ $policySection['note'] }}</p>
                                @endisset
                            </div>
                        </div>
                    @endforeach

                    <div
                        class="reveal grid gap-4 py-8 translate-y-2.5 transition-transform duration-700 ease-[ease] [&.in]:translate-none motion-reduce:translate-none motion-reduce:transition-none md:py-10 lg:grid-cols-[1fr_1.6fr] lg:gap-16">
                        <h2 class="font-serif text-2xl/snug text-(--standard-maroon)">
                            Contact us
                        </h2>
                        <div class="grid max-w-[68ch] gap-4 text-base leading-[1.75]">
                            <p>
                                For any question about your privacy, or to make a request, reach us here:
                            </p>
                            <address class="grid gap-2 not-italic">
                                <a href="mailto:{{ config('sitedetails.email') }}"
                                    class="justify-self-start wrap-anywhere underline decoration-black/30 underline-offset-4 hover:text-(--standard-maroon) hover:decoration-(--standard-maroon)">
                                    {{ config('sitedetails.email') }}
                                </a>
                                <a href="tel:{{ str_replace(' ', '', config('sitedetails.whatsapp')) }}"
                                    class="justify-self-start underline decoration-black/30 underline-offset-4 hover:text-(--standard-maroon) hover:decoration-(--standard-maroon)">
                                    {{ config('sitedetails.whatsapp') }}
                                </a>
                                <span>{{ config('sitedetails.address') }}</span>
                            </address>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
</x-marc-layout>
