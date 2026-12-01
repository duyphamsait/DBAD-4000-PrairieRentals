import base64,hashlib,mimetypes,os,re,shutil
from pathlib import Path
DATA=re.compile(r'data:([\w.+/-]+)(?:;charset=[^;,]+)?;base64,([A-Za-z0-9+/=]+)')
def optimize(html,target,out):
 assets=out/'assets';assets.mkdir(exist_ok=True)
 def store(data,ext):
  p=assets/(hashlib.sha256(data).hexdigest()+ext)
  if not p.exists():p.write_bytes(data)
  return os.path.relpath(p,target.parent)
 def asset(m):

  if 'font' in m[1] or 'woff' in m[1]:return m[0]
  ext=mimetypes.guess_extension(m[1]) or '.bin'
  return store(base64.b64decode(m[2]),ext)
 html=DATA.sub(asset,html)
 styles={}
 def style(m):
  value=m[1];key='s'+hashlib.sha256(value.encode()).hexdigest()[:16];styles[key]=value;return ' id="'+key+'"'
 # Preserve original IDs by using a custom attribute and high-specificity selector.
 def freeze(m):
  value=m[1];key='s'+hashlib.sha256(value.encode()).hexdigest()[:16];styles[key]=value;return ' data-frozen="'+key+'"'
 html=re.sub(r' style="([^"]*)"',freeze,html)
 css='\n'.join(':root[data-frozen="'+k+'"],:root [data-frozen="'+k+'"]'+('{'+re.sub(r';', ' !important;',v)+'}') for k,v in styles.items())
 css=css.replace('../../assets/','./')
 cssurl=store(css.encode(),'.css');html=html.replace('</head>','<link rel="stylesheet" href="'+cssurl+'"></head>')
 # Keep font URLs inline for file:// CORS compatibility.

 # Font data URLs remain inline because file:// font loads are CORS-sensitive.
 html=html.replace("default-src data: blob:","default-src 'self' data: blob:").replace("style-src 'unsafe-inline' data:","style-src 'self' 'unsafe-inline' data:").replace('font-src data:',"font-src 'self' data:").replace('img-src data: blob:',"img-src 'self' data: blob:")
 return html

def standalone(path):
 html=path.read_text()
 def link(m):
  p=(path.parent/m[1]).resolve();css=p.read_text()
  css=re.sub(r'url\(["\']?([^"\')]+)["\']?\)',lambda x:'url("'+uri(p.parent/x[1])+'")',css)
  return '<style>'+css+'</style>'
 def uri(p):return 'data:'+(mimetypes.guess_type(p)[0] or 'application/octet-stream')+';base64,'+base64.b64encode(p.read_bytes()).decode()
 html=re.sub(r'<link rel="stylesheet" href="([^"]+)">',link,html)
 html=re.sub(r'(?:\.\./)+assets/[a-f0-9]+\.[\w]+',lambda m:uri(path.parent/m[0]),html)
 return html
if __name__=='__main__':
 import argparse
 p=argparse.ArgumentParser();p.add_argument('html');p.add_argument('--standalone',required=True);a=p.parse_args();Path(a.standalone).write_text(standalone(Path(a.html)))
