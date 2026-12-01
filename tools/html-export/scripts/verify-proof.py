from pathlib import Path
import json
from playwright.sync_api import sync_playwright
from export import compare,gallery
root=Path(__file__).resolve().parents[1];out=root/'output';m=json.loads((out/'manifest.json').read_text())
with sync_playwright() as p:
 b=p.chromium.launch(channel='chrome',headless=True)
 for s in m['screens']:
  w,h=(1440,900) if s['device']=='desktop' else (393,852);ctx=b.new_context(viewport={'width':w,'height':h},offline=True);page=ctx.new_page();path=out/s['file'];page.goto(path.as_uri());page.evaluate('document.fonts.ready');page.screenshot(path=str(path.with_suffix('.exported.png')));s['visual']=compare(path.with_suffix('.original.png'),path.with_suffix('.exported.png'),path.with_suffix(''));s['storageVersion']=2;print(s['device'],s['theme'],s['visual'],flush=True);ctx.close()
 b.close()
(out/'manifest.json').write_text(json.dumps(m));(out/'index.html').write_text(gallery(m));(root/'reports/coverage.json').write_text(json.dumps(m))
raise SystemExit(0 if all(s['visual']['passed'] for s in m['screens']) else 1)
