#!/usr/bin/env python3
"""Rendered HTML snapshots with embedded computed CSS and same-origin assets."""
import argparse,base64,hashlib,json,mimetypes,os,re,sys,shutil
from storage import optimize
from pathlib import Path
from urllib.parse import urljoin,urlsplit
ROOT=Path(__file__).resolve().parents[1]
sys.path.insert(0,str(ROOT.parent/'figma-generator/scripts'))
from extract import credentials,atomic,source_hash
DEVICES={'desktop':(1440,900),'tablet':(768,1024),'mobile':(393,852)}
FREEZE='''() => {
const clone=document.documentElement.cloneNode(true),a=[document.documentElement,...document.documentElement.querySelectorAll('*')],b=[clone,...clone.querySelectorAll('*')];
for(let i=0;i<a.length;i++){const src=a[i],dst=b[i],s=getComputedStyle(src);if(!dst)continue;
let style='';for(const k of s)style+=k+':'+s.getPropertyValue(k)+';';dst.setAttribute('style',style);
if(src instanceof HTMLInputElement){if(['password','hidden'].includes(src.type)){dst.remove();continue;}dst.setAttribute('value',src.value);if(src.checked)dst.setAttribute('checked','');}
if(src instanceof HTMLTextAreaElement)dst.textContent=src.value;
if(src instanceof HTMLSelectElement)[...dst.options].forEach((o,j)=>{o.selected=src.options[j].selected;if(o.selected)o.setAttribute('selected','');else o.removeAttribute('selected')});
if(src instanceof HTMLCanvasElement){const img=document.createElement('img');img.src=src.toDataURL();img.setAttribute('style',dst.getAttribute('style'));dst.replaceWith(img);}
if(src instanceof HTMLImageElement){dst.setAttribute('src',src.currentSrc);dst.removeAttribute('srcset');dst.removeAttribute('loading');}
for(const attr of [...dst.attributes])if(attr.name.startsWith('on')||attr.name.startsWith('x-')||attr.name.startsWith('@')||attr.name.startsWith(':')||/csrf|token|password/i.test(attr.name))dst.removeAttribute(attr.name);
}
clone.querySelectorAll('script,meta[name="csrf-token"],input[type="hidden"],input[type="password"],base').forEach(n=>n.remove());
clone.querySelectorAll('form').forEach(n=>{n.removeAttribute('action');n.removeAttribute('method');n.setAttribute('data-static-form','true')});
clone.querySelectorAll('a').forEach(n=>{n.removeAttribute('href');n.removeAttribute('ping')});
return '<!doctype html>'+clone.outerHTML;
}'''
def data_uri(response):
 if not response.ok:raise ValueError('Asset HTTP '+str(response.status))
 return 'data:'+response.headers.get('content-type','application/octet-stream').split(';')[0]+';base64,'+base64.b64encode(response.body()).decode()
def compare(original,exported,target):
 from PIL import Image,ImageChops,ImageStat
 a=Image.open(original).convert('RGB');b=Image.open(exported).convert('RGB')
 if a.size!=b.size:return {'passed':False,'reason':'dimension mismatch','original':a.size,'exported':b.size}
 diff=ImageChops.difference(a,b);diff.save(str(target)+'-diff.png');side=Image.new('RGB',(a.width*2,a.height));side.paste(a);side.paste(b,(a.width,0));side.save(str(target)+'-side.png')
 changed=sum(max(v)>16 for v in diff.getdata());ratio=changed/(a.width*a.height);return {'passed':ratio<=0.002,'changedPixelRatioAbove16':ratio,'meanRGBError':ImageStat.Stat(diff).mean,'threshold':0.002}
def gallery(m):
 from html import escape
 cards=[]
 for s in m['screens']:
  f=escape(s['file']);cards.append(f'<article data-portal="{s["portal"]}" data-device="{s["device"]}" data-theme="{s["theme"]}"><h2>{escape(s["screen"])} · {s["device"]} · {s["theme"]}</h2><p>{s["portal"]}</p><a href="{f}"><img src="{escape(s["preview"])}" alt="Screen preview" loading="lazy">Open HTML</a></article>')
 return '''<!doctype html><meta charset="utf-8"><meta name="viewport" content="width=device-width"><title>PrairieRentals HTML Gallery</title><style>body{font:16px system-ui;background:#f5f7fa;color:#111827;margin:32px}h1{color:#087a4c}main{display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:24px}article{background:white;border-radius:16px;padding:20px}img{width:100%;height:240px;object-fit:cover;object-position:top}select{padding:12px;margin:8px}h2{font-size:18px}</style><h1>PrairieRentals</h1><p>Independent rendered HTML snapshots. Figma import fidelity is unverified.</p>'''+''.join('<label>'+k+'<select data-filter="'+k+'"><option value="">All</option>'+''.join('<option>'+v+'</option>' for v in sorted({s[k] for s in m['screens']}))+'</select></label>' for k in ['portal','device','theme'])+'<main>'+''.join(cards)+'''</main><script>document.querySelectorAll('select').forEach(s=>s.onchange=()=>document.querySelectorAll('article').forEach(a=>a.hidden=[...document.querySelectorAll('select')].some(f=>f.value&&a.dataset[f.dataset.filter]!==f.value)))</script>'''
def main():
 p=argparse.ArgumentParser();p.add_argument('--base',default='http://localhost:8000');p.add_argument('--mode',choices=['proof','full'],default='proof');p.add_argument('--fresh',action='store_true');p.add_argument('--bindings');args=p.parse_args();out=ROOT/'output';out.mkdir(exist_ok=True);fp=source_hash();mp=out/'manifest.json'
 old=json.loads(mp.read_text()) if mp.exists() and not args.fresh else {};
 if args.mode=='full':
  storage_report=ROOT/'reports/storage.json'
  if storage_report.exists():
   estimate=json.loads(storage_report.read_text()).get('estimated432ScreenBytesConservative',0)
   if shutil.disk_usage(out).free < estimate+150*1024*1024:
    print('Full export blocked: insufficient disk space for conservative estimate; see reports/storage.json');return 1
  proof=[s for s in old.get('screens',[]) if s['portal']=='yard' and s['screen']=='overview' and s['device'] in ['desktop','mobile']]
  if old.get('sourceHash')!=fp or len(proof)!=4 or not all(s['visual']['passed'] for s in proof):print('Full export blocked: current-source four-screen Yard proof must pass first');return 1
 m={'version':1,'sourceHash':fp,'screens':[],'failures':[],'figmaImport':'unverified'}
 def save():atomic(mp,m);(out/'index.html').write_text(gallery(m));atomic(ROOT/'reports/coverage.json',m)
 save()
 try:
  from playwright.sync_api import sync_playwright
  routes=json.loads((ROOT.parent/'figma-generator/audit/screens.json').read_text());bindings=json.loads(Path(args.bindings).read_text()) if args.bindings else {}
  routes=[r for r in routes if r['capture'] and (args.mode!='proof' or r['route']=='/yard')]
  with sync_playwright() as p:
   browser=p.chromium.launch(channel='chrome',headless=True)
   for portal in dict.fromkeys(r['portal'] for r in routes):
    context=browser.new_context();page=context.new_page();prefix={'Client Portal':'client','Yard Staff Portal':'yard','Office Staff Portal':'office','Admin Portal':'admin'}.get(portal)
    try:
     if prefix:
      email,password=credentials(prefix);page.goto(args.base+('/login' if prefix=='client' else '/'+prefix+'/login'));page.locator('[name=email]').fill(email);page.locator('[name=password]').fill(password);page.locator('button[type=submit]').first.click();page.wait_for_load_state('networkidle')
      if urlsplit(page.url).path.rstrip('/')!=('/account' if prefix=='client' else '/'+prefix):raise ValueError('Authentication failed')
     for r in [r for r in routes if r['portal']==portal]:
      route=bindings.get(r['route'],r['route'])
      if '{' in route:
       m['failures'].append({'route':route,'status':'unavailable','error':'Requires existing session operation; no database writes permitted'});save();continue
      slug='overview' if route in ['/yard','/office','/admin','/account'] else re.sub(r'[^a-z0-9]+','-',route.lower()).strip('-') or 'home';group=prefix or ('auth' if portal=='Authentication' else 'public')
      for device,(w,h) in DEVICES.items():
       if args.mode=='proof' and device=='tablet':continue
       for theme in ['light','dark']:
        rel=Path(group)/slug/(device+'-'+theme+'.html');target=out/rel;target.parent.mkdir(parents=True,exist_ok=True)
        cached=next((s for s in old.get('screens',[]) if s['file']==str(rel)),None)
        if old.get('sourceHash')==fp and cached and target.exists() and cached.get('storageVersion')==2 and cached['visual']['passed']:m['screens'].append(cached);save();continue
        try:
         page.set_viewport_size({'width':w,'height':h});page.goto(args.base+route);page.evaluate('(t)=>localStorage.setItem("prairie-theme",t)',theme);response=page.reload(wait_until='networkidle');page.evaluate('document.fonts.ready');page.wait_for_timeout(300)
         if not response or response.status>=400 or urlsplit(page.url).path.rstrip('/')!=urlsplit(args.base+route).path.rstrip('/'):raise ValueError('Screen unavailable or redirected')
         if page.evaluate('document.documentElement.dataset.theme')!=theme:raise ValueError('Theme mismatch')
         original=target.with_suffix('.original.png');page.screenshot(path=str(original),full_page=False);html=page.evaluate(FREEZE)
         # Inline stylesheet rules (including fonts/pseudo-elements) and recursive CSS URLs.
         sheets=page.evaluate('''() => [...document.styleSheets].map(s=>{try{return [...s.cssRules].map(r=>r.cssText).join('\\n')}catch{return ''}}).join('\\n')''')
         cache={}
         def embed(url):
          absolute=urljoin(page.url,url)
          if url.startswith('data:') or url.startswith('#'):return url
          if absolute not in cache:cache[absolute]=data_uri(page.request.get(absolute))
          return cache[absolute]
         def cssurl(match):return 'url("'+embed(match.group(1).strip('"\\\''))+'")'
         sheets=re.sub(r'url\(([^)]+)\)',cssurl,sheets)
         html=re.sub(r'<link\b[^>]*>', '',html,flags=re.I);html=html.replace('</head>','<style>'+sheets+'</style><meta http-equiv="Content-Security-Policy" content="default-src data: blob:; style-src \'unsafe-inline\' data:; font-src data:; img-src data: blob:; script-src \'none\'; connect-src \'none\'; form-action \'none\' "></head>')
         html=re.sub(r'src="(https?://[^"<>]+|/[^"<>]+)"',lambda x:'src="'+embed(x.group(1))+'"',html)

         if shutil.disk_usage(out).free < 150*1024*1024:raise ValueError('Storage safety reserve reached (150 MiB)')
         target.write_text(optimize(html,target,out))
         offline=browser.new_context(viewport={'width':w,'height':h},offline=True);check=offline.new_page();check.goto(target.as_uri());check.evaluate('document.fonts.ready');check.wait_for_timeout(300);exported=target.with_suffix('.exported.png');check.screenshot(path=str(exported));offline.close();visual=compare(original,exported,target.with_suffix(''))
         m['screens'].append({'storageVersion':2,'portal':group,'screen':slug,'device':device,'theme':theme,'file':str(rel),'preview':str(original.relative_to(out)),'visual':visual});print(('[PASS] ' if visual['passed'] else '[FAIL visual] ')+str(rel),flush=True)
        except Exception as e:m['failures'].append({'route':route,'device':device,'theme':theme,'error':str(e)[:200]});print('[FAIL] '+route,flush=True)
        finally:save()
    except Exception as e:m['failures'].append({'portal':portal,'error':str(e)[:200]});save()
    finally:context.close()
   browser.close()
 except Exception as e:m['failures'].append({'error':str(e)[:300]});print('[FAIL] '+str(e)[:200]);save()
 passed=bool(m['screens']) and not m['failures'] and all(s['visual']['passed'] for s in m['screens']);print('Exported:',len(m['screens']),'Visual gate:',passed);return 0 if passed else 1
if __name__=='__main__':sys.exit(main())
