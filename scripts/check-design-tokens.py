#!/usr/bin/env python3
"""Validate token references and detect generated artifact drift."""
import json, subprocess, sys
from pathlib import Path
root = Path(__file__).resolve().parents[1]
spec = json.loads((root / 'design/tokens.json').read_text())
def flatten(d, p=''):
    for k,v in d.items():
        key=f'{p}.{k}' if p else k
        if isinstance(v,dict): yield from flatten(v,key)
        else: yield key
primitive=set(flatten(spec['primitives']))
colors=set(flatten(spec['primitives']['color']))
missing=[]
for theme, values in spec['themes'].items():
    for token, ref in values.items():
        if ref not in primitive and ref not in colors: missing.append(f'{theme}.{token} -> {ref}')
if missing:
    print('Unresolved token references:\n'+'\n'.join(missing)); sys.exit(1)
outputs=['resources/css/generated/tokens.css','resources/js/generated/tokens.js','app/Support/DesignTokens.php','app/Support/DomainStatuses.php','design-system/states/statuses.json','design-system/tokens/primitives.json','design-system/tokens/semantic.json','design-system/tokens/components.json','design-system/themes/light.json','design-system/themes/dark.json','design-system/components/registry.json','design-system/variants/registry.json','design-system/states/registry.json','design-system/screens/registry.json']
before={p:(root/p).read_bytes() if (root/p).exists() else None for p in outputs}
subprocess.run([sys.executable,str(root/'scripts/generate-design-tokens.py')],check=True,capture_output=True)
stale=[p for p in outputs if before[p] is None or before[p]!=(root/p).read_bytes()]
if stale:
    print('Generated token artifacts were stale and have been refreshed: '+', '.join(stale)); sys.exit(1)
print(f'Validated {len(primitive)+len(colors)} primitive/color tokens, all theme references, and generated artifacts.')
