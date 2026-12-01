<?php

namespace Tests\Feature;

use Tests\TestCase;

class ClientBillingTest extends TestCase
{
    public function test_demo_client_sees_booking_estimate_and_completed_sample_invoice(): void
    {
        config(['app.data_mode' => 'demo']);
        $this->get('/account/payments')->assertRedirect('/login');
        $this->post('/login', ['email' => 'client@prairierentals.test', 'password' => 'prairie-demo'])->assertRedirect('/account/payments');
        $this->get('/account/payments')->assertOk()
            ->assertSee('Rental estimate')
            ->assertSee('PR-ACTIVE-1005')
            ->assertSee('Estimated total')
            ->assertSee('Demo invoice')
            ->assertSee('PR-YARD-1003')
            ->assertSee('CAD $258.30');
    }
}
