"""Playwright smoke checks for the local Phase 1 design-system playground."""
import os
from pathlib import Path
from playwright.sync_api import sync_playwright

base_url = os.environ.get('BASE_URL', 'http://127.0.0.1:8000')
shots = Path('docs/testing')
shots.mkdir(parents=True, exist_ok=True)
with sync_playwright() as playwright:
    browser = playwright.chromium.launch(headless=True)
    context = browser.new_context(viewport={'width': 1440, 'height': 1100}, color_scheme='light')
    page = context.new_page()
    errors = []
    page.on('pageerror', lambda error: errors.append(str(error)))
    response = page.goto(f'{base_url}/design-system', wait_until='networkidle')
    assert response and response.status == 200
    page.get_by_role('heading', name='PrairieRentals design system').wait_for()
    foundation_nav = page.get_by_role('navigation', name='Design system foundations')
    components_nav = page.get_by_role('navigation', name='Design system components')
    assert foundation_nav.get_by_role('link', name='Colors & themes').get_attribute('href') == '#color-tokens'
    assert components_nav.get_by_role('link', name='Buttons').get_attribute('href') == '#buttons'
    foundation_nav.get_by_role('link', name='Colors & themes').focus()
    page.keyboard.press('Tab')
    assert page.evaluate('document.activeElement.textContent') == 'Typography', 'Sidebar links are not keyboard navigable in order'
    theme_colors = page.evaluate("""() => ['light','dark'].map(theme => getComputedStyle(document.querySelector(`[data-theme="${theme}"] .ui-button--primary`)).backgroundColor)""")
    assert theme_colors[0] != theme_colors[1], f'Light/Dark preview did not apply distinct component tokens: {theme_colors}'
    theme_text = page.evaluate("""() => ['light','dark'].map(theme => getComputedStyle(document.querySelector(`[data-theme="${theme}"] h3`)).color)""")
    assert theme_text[0] != theme_text[1], f'Light/Dark preview did not apply semantic foreground: {theme_text}'
    light_accent = page.locator('#component-matrix [data-theme="light"] .ui-button--accent').first
    dark_accent = page.locator('#component-matrix [data-theme="dark"] .ui-button--accent').first
    for accent_control in (light_accent, dark_accent):
        contrast_ratio = accent_control.evaluate("""el => { const rgb = value => value.match(/[\\d.]+/g).slice(0,3).map(Number).map(c => { c/=255; return c<=.04045?c/12.92:((c+.055)/1.055)**2.4 }); const lum = c => .2126*c[0]+.7152*c[1]+.0722*c[2]; const a=lum(rgb(getComputedStyle(el).color)), b=lum(rgb(getComputedStyle(el).backgroundColor)); return (Math.max(a,b)+.05)/(Math.min(a,b)+.05); }""")
        assert contrast_ratio >= 4.5, f'Accent button text contrast below 4.5:1: {contrast_ratio}'
    card_heights = page.evaluate("""() => [document.querySelector('.ui-stat-card').getBoundingClientRect().height, document.querySelector('.ui-vehicle-card').getBoundingClientRect().height]""")
    assert card_heights[0] < card_heights[1], f'Stat card stretched to vehicle card height: {card_heights}'
    assert page.get_by_label('Required field').get_attribute('aria-invalid') == 'true'
    assert page.get_by_role('navigation', name='Breadcrumb').count() == 1
    assert page.get_by_role('navigation', name='Example portal navigation').get_by_role('link', name='Dashboard').get_attribute('aria-current') == 'page'
    assert page.get_by_role('list', name='Progress').get_by_text('Checkout').count() == 1
    page.get_by_label('Vehicle class').select_option('suv')
    page.get_by_label('I agree to the rental terms').check()
    page.get_by_role('button', name='Open dialog').click()
    assert page.locator('dialog').evaluate('(element) => element.open')
    assert page.evaluate("document.activeElement.closest('dialog') !== null")
    page.get_by_role('button', name='Done').click()
    assert not page.locator('dialog').evaluate('(element) => element.open')
    page.get_by_role('button', name='Open dialog').click()
    page.keyboard.press('Escape')
    assert not page.locator('dialog').evaluate('(element) => element.open')
    dropdown = page.locator('.ui-dropdown')
    dropdown.locator('summary').click()
    assert dropdown.evaluate('(element) => element.open')
    assert page.locator('svg.lucide-car-front').count() >= 1
    page.get_by_role('tab', name='Overview').focus()
    page.keyboard.press('ArrowRight')
    assert page.get_by_role('tab', name='Inspection').get_attribute('aria-selected') == 'true'
    page.wait_for_function("document.activeElement.id === 'tab-1'")
    assert page.evaluate('document.activeElement.textContent') == 'Inspection'
    page.keyboard.press('ArrowLeft')
    assert page.get_by_role('tab', name='Overview').get_attribute('aria-selected') == 'true'
    page.get_by_role('tab', name='Inspection').click()
    assert page.get_by_role('tab', name='Inspection').get_attribute('aria-selected') == 'true'
    assert page.get_by_text('Checklist and evidence details.').is_visible()
    assert page.get_by_role('button', name='Close panel').count() == 1
    assert page.locator('.ui-status[title="Vehicle has been received at the branch."]').count() == 1
    for theme in ('light','dark'):
        panel=page.locator(f'#component-matrix [data-theme="{theme}"]')
        assert panel.locator('.ui-button--primary').count() == 8
        assert panel.locator('.ui-button--accent').count() == 3
        assert panel.locator('.ui-icon-button').count() == 16
        assert panel.locator('.ui-card').count() == 6
        assert panel.locator('.ui-badge').count() == 12
        assert panel.locator('.ui-field').count() == 12
        assert panel.locator('.ui-alert').count() == 4
        assert panel.locator('.ui-toast').count() == 4
        assert panel.locator('.icon-sm').count() == 1
        assert panel.locator('.icon-md').count() == 17
        assert panel.locator('.icon-lg').count() == 1
    assert page.get_by_label('Pickup date').get_attribute('type') == 'date'
    assert page.get_by_label('Add inspection photos').get_attribute('accept') == 'image/jpeg,image/png,image/webp'
    hover_button = page.locator('#matrix-hover-light')
    hover_button.hover()
    hover_background = hover_button.evaluate('(el) => getComputedStyle(el).backgroundColor')
    expected_hover = page.locator('#component-matrix [data-theme="light"]').evaluate('(el) => getComputedStyle(el).getPropertyValue("--action-hover").trim()')
    expected_hover_rgb = 'rgb(' + ', '.join(str(int(expected_hover[i:i+2], 16)) for i in (1, 3, 5)) + ')'
    assert hover_background == expected_hover_rgb, f'Gallery pseudo-state sample did not use action-hover token: {hover_background}, {expected_hover_rgb}'
    assert '0.98' in page.locator('#component-matrix [data-theme="light"] .matrix-state--pressed').evaluate('(el) => getComputedStyle(el).transform')
    focus_sample = page.locator('#component-matrix [data-theme="light"] .matrix-state--focus')
    assert focus_sample.evaluate('(el) => getComputedStyle(el).outlineStyle') == 'solid'
    assert focus_sample.evaluate('(el) => getComputedStyle(el).outlineWidth') == '3px'
    page.evaluate("localStorage.setItem('prairie-theme','light')")
    page.reload(wait_until='networkidle')
    page.evaluate('window.scrollTo(0,0)')
    page.screenshot(path=str(shots / 'phase1-playground-light.png'), full_page=True)
    page.get_by_role('button', name='Dark', exact=True).click()
    page.wait_for_function("document.documentElement.dataset.theme === 'dark'")
    assert page.evaluate("localStorage.getItem('prairie-theme')") == 'dark'
    page.evaluate('window.scrollTo(0,0)')
    page.screenshot(path=str(shots / 'phase1-playground-dark.png'), full_page=True)
    page.reload(wait_until='networkidle')
    assert page.locator('html').get_attribute('data-theme') == 'dark'
    page.get_by_role('button', name='System', exact=True).click()
    page.emulate_media(color_scheme='dark')
    page.wait_for_function("document.documentElement.dataset.theme === 'dark'")
    page.set_viewport_size({'width': 720, 'height': 900})  # 1440px viewport at 200% browser zoom
    zoom_dimensions = page.evaluate('({doc:document.documentElement.scrollWidth,client:document.documentElement.clientWidth})')
    assert zoom_dimensions['doc'] <= zoom_dimensions['client'], f'Horizontal overflow at 200% zoom-equivalent 720px layout width: {zoom_dimensions}'
    for width in (390, 768, 1024, 1440):
        page.set_viewport_size({'width': width, 'height': 900})
        dimensions = page.evaluate('({doc:document.documentElement.scrollWidth,client:document.documentElement.clientWidth})')
        assert dimensions['doc'] <= dimensions['client'], f'Horizontal overflow at {width}px: {dimensions}'
    page.keyboard.press('Tab')
    assert page.locator(':focus-visible').count() > 0, 'Keyboard focus indicator missing'
    assert not errors, f'JavaScript errors: {errors}'
    print('Playwright smoke checks passed: page, both-theme component matrix, hover/pressed/focus samples, dialog/dropdown/tabs, themes, persistence, keyboard focus, simulated 200% zoom and 390/768/1024/1440px reflow.')
    browser.close()
