"""Run the locally installed axe-core WCAG scan in Light and Dark modes."""
import json
import os
from pathlib import Path
from playwright.sync_api import sync_playwright

axe_path = Path(os.environ['AXE_CORE_PATH'])
base_url = os.environ.get('BASE_URL', 'http://127.0.0.1:8000')
report_path = Path(os.environ.get('AXE_REPORT', 'test-results/phase-01/task-002-axe-final.json'))
report_path.parent.mkdir(parents=True, exist_ok=True)
results = []

with sync_playwright() as playwright:
    browser = playwright.chromium.launch(headless=True)
    for theme in ('light', 'dark'):
        context = browser.new_context(viewport={'width': 1440, 'height': 1000})
        context.add_init_script(f"localStorage.setItem('prairie-theme', '{theme}')")
        page = context.new_page()
        response = page.goto(f'{base_url}/design-system', wait_until='networkidle')
        assert response and response.status == 200
        page.wait_for_function(f"document.documentElement.dataset.theme === '{theme}'")
        page.add_script_tag(path=str(axe_path))
        scan = page.evaluate("""async () => {
            const result = await axe.run(document, {
                runOnly: { type: 'tag', values: ['wcag2a','wcag2aa','wcag21a','wcag21aa','wcag22aa','best-practice'] }
            });
            return {
                passes: result.passes.length,
                incomplete: result.incomplete.map(item => ({
                    id: item.id,
                    nodes: item.nodes.map(node => ({ target: node.target, summary: node.failureSummary }))
                })),
                violations: result.violations.map(item => ({
                    id: item.id,
                    impact: item.impact,
                    description: item.description,
                    nodes: item.nodes.map(node => ({ target: node.target, failureSummary: node.failureSummary }))
                }))
            };
        }""")
        results.append({'theme': theme, **scan})
        context.close()
    browser.close()

report_path.write_text(json.dumps(results, indent=2) + '\n')
for result in results:
    print(f"{result['theme']}: {result['passes']} rules passed, {len(result['violations'])} violation types, {sum(len(v['nodes']) for v in result['violations'])} failing nodes, {sum(len(i['nodes']) for i in result['incomplete'])} manual review items")
    for issue in result['violations']:
        print(f"  {issue['id']} ({issue['impact']}): {len(issue['nodes'])} nodes")
    if result['incomplete']:
        print('  manual review:', ', '.join(f"{item['id']} ({len(item['nodes'])} nodes)" for item in result['incomplete']))
print(f'Axe report: {report_path}')
if any(result['violations'] for result in results):
    raise SystemExit(1)
