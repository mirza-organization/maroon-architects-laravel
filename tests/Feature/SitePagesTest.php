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
            ->assertSee('href="'.route('contact').'"', false);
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

    public function test_the_contact_page_shows_the_business_details(): void
    {
        $this->get('/contact-us')
            ->assertOk()
            ->assertSee(config('sitedetails.address'))
            ->assertSee(config('sitedetails.mobile'))
            ->assertSee(config('sitedetails.landline'))
            ->assertSee('mailto:'.config('sitedetails.email'), false);
    }
}
