<?php

namespace Tests\Feature;

use Tests\TestCase;

class SitePagesTest extends TestCase
{
    public function test_the_home_page_shows_an_enquiry_link_for_each_service(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk()
            ->assertSee('Secure your long-term residency with our specialized Golden Visa processing services.')
            ->assertSee('?text='.rawurlencode("I'm interested in Golden Visa"), false);

        $this->assertSame(16, substr_count($response->getContent(), '?text='.rawurlencode("I'm interested in ")));
    }

    public function test_the_navigation_links_to_the_contact_page(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('href="'.route('contact.us').'"', false);
    }

    public function test_the_about_page_opens_from_the_navigation(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('href="'.route('about').'"', false);

        $this->get(route('about'))
            ->assertOk()
            ->assertSee('A message from our founder')
            ->assertSee('Haroon Sultan Khan')
            ->assertDontSee('Our vision and mission');
    }

    public function test_the_menu_has_no_home_link_and_lists_the_studio_page(): void
    {
        foreach (['home', 'about'] as $page) {
            $this->get(route($page))
                ->assertOk()
                ->assertDontSee('data-nav="home"', false)
                ->assertSee('<span>Studio</span>', false);
        }
    }

    public function test_the_landing_page_shows_the_project_filters_and_services(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk()
            ->assertSeeInOrder(['>Architecture</h3>', '>Interiors</h3>', '>Construction</h3>'], false);

        preg_match_all('/data-filter="([^"]+)"/', $response->getContent(), $filters);

        $this->assertSame(['all', 'Houses', 'Commercial', 'InProgress', 'Upcoming'], $filters[1]);
        $this->assertSame(3, substr_count($response->getContent(), 'class="group/svc '));
    }

    public function test_the_landing_and_about_pages_share_the_closing_call_to_action(): void
    {
        foreach (['home', 'about'] as $page) {
            $this->get(route($page))
                ->assertOk()
                ->assertSee('Start Your Project')
                ->assertSee('One message is all it takes.');
        }
    }

    public function test_the_about_page_navigation_links_back_to_the_landing_sections(): void
    {
        $this->get(route('about'))
            ->assertOk()
            ->assertSee('href="'.route('home').'#projects"', false)
            ->assertSee('href="'.route('home').'#services"', false);
    }

    public function test_the_landing_and_about_pages_show_the_configured_studio_figures(): void
    {
        config(['sitedetails.stats' => [
            'years_in_practice' => '41+',
            'projects_delivered' => '642+',
            'repeat_clients' => '73%',
            'cities' => '29',
        ]]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('<span class="counter">41+</span>', false)
            ->assertSee('<span class="counter">642+</span>', false)
            ->assertSee('<span class="counter">73%</span>', false)
            ->assertSee('with 41+ years in practice')
            ->assertSee('642+ projects across 29 cities in 41+ years in practice');

        $this->get(route('about'))
            ->assertOk()
            ->assertSeeInOrder(['41+', 'Years in Practice', '642+ projects delivered', '73%', '29 Cities']);
    }

    public function test_the_contact_page_shows_the_business_details(): void
    {
        $this->get('/contact-us')
            ->assertOk()
            ->assertSee(config('sitedetails.address'))
            ->assertSee(config('sitedetails.whatsapp'))
            ->assertSee(config('sitedetails.landline'))
            ->assertSee('mailto:'.config('sitedetails.email'), false);
    }

    public function test_the_whatsapp_buttons_open_a_chat_with_the_business_number(): void
    {
        foreach (['home', 'about', 'contact.us'] as $page) {
            $this->get(route($page))
                ->assertOk()
                ->assertSee('href="https://wa.me/923448840011?text=', false)
                ->assertDontSee('wa.me/923000000000', false);
        }
    }

    public function test_the_contact_page_shows_the_map_link_and_business_hours(): void
    {
        $this->get(route('contact.us'))
            ->assertOk()
            ->assertSee('https://www.google.com/maps/place/Maroon+Architects+Pvt+Ltd/data=!4m2!3m1!1s0x0:0x594abde705b23d78?sa=X&ved=1t:2428&ictx=111')
            ->assertSee(config('sitedetails.working_days'))
            ->assertSee(config('sitedetails.closed_days'));
    }

    public function test_the_contact_form_links_to_the_privacy_policy(): void
    {
        $this->get(route('contact.us'))
            ->assertOk()
            ->assertSee('href="'.route('privacy.policy').'"', false);

        $this->get(route('privacy.policy'))
            ->assertOk()
            ->assertSee('Privacy Policy')
            ->assertSee('How we use your information')
            ->assertSee('mailto:'.config('sitedetails.email'), false);
    }
}
