<?php

namespace Tests\Feature;

use Tests\TestCase;

class PublicClientFlowTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        config(['app.data_mode' => 'demo']);
    }

    public function test_public_pages_and_vehicle_search_render_demo_catalog(): void
    {
        $this->get('/')->assertOk()->assertSee('A better vehicle for');
        $this->get('/vehicles')->assertOk()->assertSee('Toyota RAV4 Hybrid');
        $this->get('/vehicles?class=Hybrid%20SUV')->assertOk()->assertSee('Toyota RAV4 Hybrid');
        $this->from('/')->get('/vehicles?pickup_date=2020-01-01&return_date=2020-01-02')->assertRedirect('/');
        $this->get('/')->assertOk()->assertSee('Check your search');
        $this->get('/locations')->assertOk()->assertSee('Calgary International Airport');
        $this->get('/about')->assertOk()->assertSee('Good trips start with a good plan');
        $this->get('/faq')->assertOk()->assertSee('Frequently asked questions');
        $this->get('/contact')->assertOk()->assertSee('Contact PrairieRentals');
    }

    public function test_representative_vehicle_images_do_not_trust_demo_vehicle_ids(): void
    {
        $images = app(\App\Services\VehicleImageCatalog::class);
        $mismatchedId = $images->find(1, 'Toyota RAV4 Hybrid', 'Hybrid SUV', 2025);
        $this->assertSame('images/vehicles/toyota-rav4-hybrid-2025.webp', $mismatchedId['path']);
        $this->assertSame('model', $images->find(5, 'Honda Odyssey', 'Minivan', 2024)['match']);
        $this->assertNull($images->find(null, 'Unknown Vehicle', 'Unknown Category'));
    }

    public function test_client_routes_require_demo_sign_in(): void
    {
        $this->get('/account')->assertRedirect('/login');
        $this->post('/login', [
            'email' => 'client@prairierentals.test',
            'password' => 'prairie-demo',
        ])->assertRedirect('/account');
        $this->get('/account')->assertOk()->assertSee('Current rental');
        $this->get('/account/profile')->assertOk()->assertSee('Manage your personal information')->assertSee('Preferred payment method');
        $this->get('/account/active')->assertOk()->assertSee('PR-ACTIVE-1005')->assertSee('Subaru Outback');
    }

    public function test_guest_booking_keeps_selection_through_login_and_creates_session_reservation(): void
    {
        $this->post('/booking/start', [
            'vehicle_id' => 1,
            'pickup_date' => now()->addDays(5)->toDateString(),
            'return_date' => now()->addDays(8)->toDateString(),
            'pickup_location' => 1,
            'return_location' => 1,
        ])->assertRedirect('/login');

        $this->post('/login', [
            'email' => 'client@prairierentals.test',
            'password' => 'prairie-demo',
        ])->assertRedirect('/booking/checkout');

        $this->get('/booking/checkout')->assertOk()->assertSee('Toyota RAV4 Hybrid')->assertSee('toyota-rav4-hybrid-2025.webp');
        $this->post('/booking/confirm')->assertRedirect('/booking/confirmation');
        $this->get('/booking/confirmation')->assertOk()->assertSee('PR-DEMO-0001')->assertSee('toyota-rav4-hybrid-2025.webp');
        $this->get('/account/reservations')->assertOk()->assertSee('PR-DEMO-0001')->assertSee('toyota-rav4-hybrid-2025.webp');
    }

    public function test_read_only_postgres_mode_disables_demo_reservation_writes(): void
    {
        config(['app.data_mode' => 'postgres']);
        $this->withSession(['demo_client' => ['email' => 'client@example.test', 'label' => 'Demo Client']]);

        $this->post('/booking/confirm')->assertForbidden();
    }
}
