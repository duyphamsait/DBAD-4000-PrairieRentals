"""Scan Phase 2 public and client screens with locally installed axe-core."""
import json
import os
from pathlib import Path
from playwright.sync_api import sync_playwright

axe_path = Path(os.environ['AXE_CORE_PATH'])
base_url = os.environ.get('BASE_URL', 'http://127.0.0.1:8000')
report_path = Path(os.environ.get('AXE_REPORT', 'test-results/phase-02/axe.json'))
email = os.environ.get('DEMO_CLIENT_EMAIL', 'client@prairierentals.test')
password = os.environ.get('DEMO_CLIENT_PASSWORD', 'prairie-demo')
screens = ['/', '/vehicles', '/vehicles/1', '/compare?vehicle%5B%5D=1&vehicle%5B%5D=2', '/locations', '/about', '/faq', '/contact', '/login', '/register', '/forgot-password']
client_screens = ['/account', '/account/reservations', '/account/active', '/account/history', '/account/returns', '/account/payments', '/account/profile']
results = []

with sync_playwright() as playwright:
    browser = playwright.chromium.launch(headless=True)
    for theme in ('light', 'dark'):
        context = browser.new_context(viewport={'width': 1440, 'height': 1000})
        context.add_init_script(f"localStorage.setItem('prairie-theme', '{theme}')")
        page = context.new_page()
        for path in screens:
            response = page.goto(f'{base_url}{path}', wait_until='networkidle')
            assert response and response.status == 200, f'{path} returned {response.status if response else None}'
            page.add_script_tag(path=str(axe_path))
            scan = page.evaluate("""async () => {
                const result = await axe.run(document, {runOnly: {type:'tag', values:['wcag2a','wcag2aa','wcag21a','wcag21aa','wcag22aa','best-practice']}});
                return {
                    passes: result.passes.length,
                    incomplete: result.incomplete.map(item => ({id:item.id,nodes:item.nodes.map(node => ({target:node.target,summary:node.failureSummary}))})),
                    violations: result.violations.map(item => ({id:item.id,impact:item.impact,description:item.description,nodes:item.nodes.map(node => ({target:node.target,summary:node.failureSummary}))}))
                };
            }""")
            results.append({'theme': theme, 'path': path, **scan})
        page.goto(f'{base_url}/login', wait_until='networkidle')
        page.get_by_label('Email address').fill(email)
        page.get_by_label('Password').fill(password)
        page.get_by_role('button', name='Sign in').click()
        page.wait_for_load_state('networkidle')
        if '/account' not in page.url:
            print(f"Demo sign-in did not reach the Client portal; current URL: {page.url}")
            print((page.locator('body').inner_text())[:1000])
            raise SystemExit(2)
        page.get_by_role('heading', name='Your trips').wait_for()
        page.goto(f'{base_url}/vehicles/1', wait_until='networkidle')
        page.get_by_role('button', name='Continue to booking').click()
        for path in ('/booking/checkout',):
            response = page.goto(f'{base_url}{path}', wait_until='networkidle')
            assert response and response.status == 200, f'{path} returned {response.status if response else None}'
            page.add_script_tag(path=str(axe_path))
            scan = page.evaluate("""async () => {
                const result = await axe.run(document, {runOnly: {type:'tag', values:['wcag2a','wcag2aa','wcag21a','wcag21aa','wcag22aa','best-practice']}});
                return {passes:result.passes.length,incomplete:result.incomplete.map(item=>({id:item.id,nodes:item.nodes.map(node=>({target:node.target,summary:node.failureSummary}))})),violations:result.violations.map(item=>({id:item.id,impact:item.impact,description:item.description,nodes:item.nodes.map(node=>({target:node.target,summary:node.failureSummary}))}))};
            }""")
            results.append({'theme': theme, 'path': path, **scan})
        page.get_by_role('button', name='Confirm demo reservation').click()
        page.get_by_text('PR-DEMO-0001').wait_for()
        response = page.goto(f'{base_url}/booking/confirmation', wait_until='networkidle')
        assert response and response.status == 200
        page.add_script_tag(path=str(axe_path))
        scan = page.evaluate("""async () => {
            const result = await axe.run(document, {runOnly: {type:'tag', values:['wcag2a','wcag2aa','wcag21a','wcag21aa','wcag22aa','best-practice']}});
            return {passes:result.passes.length,incomplete:result.incomplete.map(item=>({id:item.id,nodes:item.nodes.map(node=>({target:node.target,summary:node.failureSummary}))})),violations:result.violations.map(item=>({id:item.id,impact:item.impact,description:item.description,nodes:item.nodes.map(node=>({target:node.target,summary:node.failureSummary}))}))};
        }""")
        results.append({'theme': theme, 'path': '/booking/confirmation', **scan})
        for path in client_screens:
            response = page.goto(f'{base_url}{path}', wait_until='networkidle')
            assert response and response.status == 200, f'{path} returned {response.status if response else None}'
            page.add_script_tag(path=str(axe_path))
            scan = page.evaluate("""async () => {
                const result = await axe.run(document, {runOnly: {type:'tag', values:['wcag2a','wcag2aa','wcag21a','wcag21aa','wcag22aa','best-practice']}});
                return {
                    passes: result.passes.length,
                    incomplete: result.incomplete.map(item => ({id:item.id,nodes:item.nodes.map(node => ({target:node.target,summary:node.failureSummary}))})),
                    violations: result.violations.map(item => ({id:item.id,impact:item.impact,description:item.description,nodes:item.nodes.map(node => ({target:node.target,summary:node.failureSummary}))}))
                };
            }""")
            results.append({'theme': theme, 'path': path, **scan})
        context.close()
    browser.close()

report_path.parent.mkdir(parents=True, exist_ok=True)
report_path.write_text(json.dumps(results, indent=2) + '\n')
for result in results:
    violation_count = sum(len(issue['nodes']) for issue in result['violations'])
    incomplete_count = sum(len(issue['nodes']) for issue in result['incomplete'])
    print(f"{result['theme']} {result['path']}: {result['passes']} rules passed; {len(result['violations'])} violation types / {violation_count} nodes; {incomplete_count} manual review nodes")
if any(result['violations'] for result in results):
    raise SystemExit(1)
print(f'Axe report: {report_path}')
