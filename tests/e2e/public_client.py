"""Phase 2 browser checks for public search and the session-only client flow."""
import os
from datetime import date, timedelta
from pathlib import Path
from playwright.sync_api import sync_playwright

base_url = os.environ.get('BASE_URL', 'http://127.0.0.1:8000')
shots = Path('docs/testing')
shots.mkdir(parents=True, exist_ok=True)
email = os.environ.get('DEMO_CLIENT_EMAIL', 'client@prairierentals.test')
password = os.environ.get('DEMO_CLIENT_PASSWORD', 'prairie-demo')
pickup = (date.today() + timedelta(days=8)).isoformat()
dropoff = (date.today() + timedelta(days=11)).isoformat()

with sync_playwright() as playwright:
    browser = playwright.chromium.launch(headless=True)
    context = browser.new_context(viewport={'width': 1440, 'height': 1000}, color_scheme='light')
    page = context.new_page()
    errors = []
    page.on('pageerror', lambda error: errors.append(str(error)))

    for path, heading in (
        ('/', 'A better vehicle for every road ahead.'),
        ('/locations', 'Pick up where your trip begins.'),
        ('/about', 'Good trips start with a good plan.'),
        ('/faq', 'Good to know before you go.'),
        ('/contact', 'Talk through your trip.'),
    ):
        response = page.goto(f'{base_url}{path}', wait_until='networkidle')
        assert response and response.status == 200, f'{path} returned {response.status if response else None}'
        page.get_by_role('heading', name=heading).wait_for()
        if path == '/':
            assert page.locator('.public-nav').evaluate('(el) => parseFloat(getComputedStyle(el).columnGap) > 0'), 'Public navigation links have no spacing'
            page.screenshot(path=str(shots / 'phase2-public-light.png'), full_page=True)

    page.goto(f'{base_url}/vehicles', wait_until='networkidle')
    page.get_by_label('Vehicle class').select_option('Hybrid SUV')
    page.get_by_label('Pick-up date').fill(pickup)
    page.get_by_label('Return date').fill(dropoff)
    page.get_by_role('button', name='Update search').click()
    page.get_by_role('heading', name='Toyota RAV4 Hybrid').wait_for()
    assert page.locator('.vehicle-grid article').count() == 1
    page.screenshot(path=str(shots / 'phase2-search-light.png'), full_page=True)

    page.get_by_label('Compare').check()
    page.get_by_role('button', name='Compare selected').click()
    page.get_by_role('heading', name='Compare your options.').wait_for()
    page.get_by_role('heading', name='Toyota RAV4 Hybrid').wait_for()

    page.goto(f'{base_url}/vehicles/1?pickup_date={pickup}&return_date={dropoff}&pickup_location=1&return_location=1', wait_until='networkidle')
    page.get_by_role('heading', name='Toyota RAV4 Hybrid').wait_for()
    page.get_by_role('button', name='Continue to booking').click()
    page.get_by_role('heading', name='Welcome back.').wait_for()
    page.get_by_label('Email address').fill(email)
    page.get_by_label('Password').fill(password)
    page.get_by_role('button', name='Sign in').click()
    page.get_by_role('heading', name='Review your trip').wait_for()
    assert page.get_by_text('Toyota RAV4 Hybrid').count() >= 1
    page.get_by_role('button', name='Confirm demo reservation').click()
    page.get_by_text('PR-DEMO-0001').wait_for()
    page.get_by_role('link', name='View reservations').click()
    page.get_by_role('heading', name='Reservations').wait_for()
    page.get_by_text('PR-DEMO-0001').wait_for()
    page.goto(f'{base_url}/account/profile', wait_until='networkidle')
    page.get_by_text(email).wait_for()
    page.screenshot(path=str(shots / 'phase2-client-light.png'), full_page=True)

    page.get_by_role('button', name='Dark', exact=True).click()
    page.wait_for_function("document.documentElement.dataset.theme === 'dark'")
    page.goto(f'{base_url}/', wait_until='networkidle')
    page.wait_for_function("document.documentElement.dataset.theme === 'dark'")
    page.screenshot(path=str(shots / 'phase2-public-dark.png'), full_page=True)

    page.goto(f'{base_url}/account', wait_until='networkidle')
    page.wait_for_function("document.documentElement.dataset.theme === 'dark'")
    page.screenshot(path=str(shots / 'phase2-client-dark.png'), full_page=True)

    page.goto(f'{base_url}/', wait_until='networkidle')
    for width in (390, 768, 1024, 1440):
        page.set_viewport_size({'width': width, 'height': 900})
        dimensions = page.evaluate('({doc:document.documentElement.scrollWidth,client:document.documentElement.clientWidth})')
        assert dimensions['doc'] <= dimensions['client'], f'Horizontal overflow on public site at {width}px: {dimensions}'

    page.goto(f'{base_url}/account', wait_until='networkidle')
    for width in (390, 768, 1024, 1440):
        page.set_viewport_size({'width': width, 'height': 900})
        dimensions = page.evaluate('({doc:document.documentElement.scrollWidth,client:document.documentElement.clientWidth})')
        assert dimensions['doc'] <= dimensions['client'], f'Horizontal overflow on client portal at {width}px: {dimensions}'

    page.goto(f'{base_url}/', wait_until='networkidle')
    page.keyboard.press('Tab')
    assert page.evaluate('document.activeElement.classList.contains("skip-link")'), 'Skip link is not the first keyboard stop'
    assert not errors, f'JavaScript errors: {errors}'
    print('Phase 2 Playwright passed: public routes, search/filter, compare, detail, guest booking redirect, demo sign-in, reservation confirmation, client portal, themes, keyboard entry and 390/768/1024/1440px reflow.')
    browser.close()
