<?php

namespace Tests\Feature;

use Tests\TestCase;

class DesignSystemTest extends TestCase
{
    public function test_playground_is_available_at_its_dedicated_route(): void
    {
        $this->get('/design-system')->assertOk()->assertSee('PrairieRentals design system')->assertSee('Choose Light, Dark, or System');
    }

    public function test_playground_renders_actual_shared_component_examples(): void
    {
        $this->get('/design-system')
            ->assertOk()
            ->assertSee('ui-button--primary', false)
            ->assertSee('ui-input', false)
            ->assertSee('ui-alert--warning', false)
            ->assertSee('theme-switcher__option', false)
            ->assertSee('Recent returns')
            ->assertSee('Vehicle inspection')
            ->assertSee('ui-stat-card', false)
            ->assertSee('ui-dialog', false)
            ->assertSee('No photos yet')
            ->assertSee('This field is required.')
            ->assertSee('aria-invalid="true"', false)
            ->assertSee('Vehicle class')
            ->assertSee('Fuel level')
            ->assertSee('Page 2 of 4')
            ->assertSee('Breadcrumb', false)
            ->assertSee('R-10842')
            ->assertSee('Vehicle class')
            ->assertSee('Fuel level')
            ->assertSee('Page 2 of 4')
            ->assertSee('Pickup date')
            ->assertSee('Checklist and evidence details.')
            ->assertSee('Vehicle has been received at the branch.')
            ->assertSee('private demo storage', false)
            ->assertSee('Minor damage')
            ->assertSee('Evidence', false);
    }

    public function test_playground_exposes_foundation_navigation_and_generated_token_scales(): void
    {
        $this->get('/design-system')
            ->assertOk()
            ->assertSee('Design system foundations')
            ->assertSee('Design system components')
            ->assertSee('emerald.500')
            ->assertSee('#087A4C')
            ->assertSee('Primary brand and action')
            ->assertSee('fontSize.3xl')
            ->assertSee('space.16')
            ->assertSee('radius.lg')
            ->assertSee('shadow.md')
            ->assertSee('Dark surfaces')
            ->assertSee('Continue');
    }
}
