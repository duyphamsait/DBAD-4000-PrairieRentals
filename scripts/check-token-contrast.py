#!/usr/bin/env python3
"""Check semantic text and filled-control contrast across each theme."""
import json
from pathlib import Path
root=Path(__file__).resolve().parents[1]
s=json.loads((root/'design/tokens.json').read_text())
def color(ref):
    parts=ref.split('.')
    node=s['primitives']
    if parts[0] not in node: node=node['color']
    for part in parts: node=node[part]
    return node
def luminance(value):
    channels=[int(value[i:i+2],16)/255 for i in (1,3,5)]
    channels=[c/12.92 if c<=0.04045 else ((c+0.055)/1.055)**2.4 for c in channels]
    return .2126*channels[0]+.7152*channels[1]+.0722*channels[2]
def contrast(a,b):
    hi,lo=sorted((luminance(a),luminance(b)),reverse=True)
    return (hi+.05)/(lo+.05)
fail=[]
for mode,tokens in s['themes'].items():
    background=color(tokens['surface'])
    for key in ('foreground','foregroundMuted','action','success','warning','error','info'):
        score=contrast(color(tokens[key]),background)
        print(f'{mode} {key}: {score:.2f}:1')
        if score<4.5: fail.append(f'{mode}.{key} {score:.2f}:1')
    for foreground_key,background_key in (('onAction','action'),('onSuccess','success'),('onError','error'),('onInfo','info'),('onAccent','accent')):
        score=contrast(color(tokens[foreground_key]),color(tokens[background_key]))
        print(f'{mode} {foreground_key}: {score:.2f}:1')
        if score<4.5: fail.append(f'{mode}.{foreground_key} {score:.2f}:1')
if fail: raise SystemExit('Contrast below 4.5:1: '+', '.join(fail))
print('All checked token text pairs and filled controls meet 4.5:1. UI/manual checks remain necessary.')
