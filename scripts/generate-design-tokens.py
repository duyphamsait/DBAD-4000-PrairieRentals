#!/usr/bin/env python3
"""Generate framework token artifacts from design/tokens.json."""
import json
from pathlib import Path

ROOT = Path(__file__).resolve().parents[1]
source = json.loads((ROOT / 'design/tokens.json').read_text())

def kebab(value):
    return ''.join(('-' + c.lower()) if c.isupper() else c for c in value)

def flatten(tree, prefix=''):
    for key, value in tree.items():
        path = f'{prefix}.{key}' if prefix else key
        if isinstance(value, dict):
            yield from flatten(value, path)
        else:
            yield path, value

def resolve(path):
    node = source['primitives']
    segments = path.split('.')
    if segments[0] not in node:
        node = node['color']
    for segment in segments:
        node = node[segment]
    return node

lines = [f'/* Generated from design/tokens.json. Do not edit. */', '@theme {']
for group, tokens in source['primitives'].items():
    if group in ('color',):
        for name, value in flatten(tokens):
            lines.append(f'  --color-{name.replace(".", "-")}: {value};')
    elif group in ('space', 'fontSize', 'radius'):
        family = {'space': 'spacing', 'fontSize': 'text', 'radius': 'radius'}[group]
        for name, value in tokens.items():
            lines.append(f'  --{family}-{name}: {value};')
    elif group == 'dimension':
        for name, value in tokens.items():
            lines.append(f'  --dimension-{name}: {value};')
    elif group in ('fontWeight','lineHeight'):
        family = {'fontWeight':'font-weight','lineHeight':'line-height'}[group]
        for name,value in tokens.items():
            lines.append(f'  --{family}-{kebab(name)}: {value};')
lines += ['}', ':root, [data-theme="light"] {']
for name, path in source['themes']['light'].items():
    lines.append(f'  --{kebab(name)}: {resolve(path)};')
lines += ['}', '[data-theme="dark"] {']
for name, path in source['themes']['dark'].items():
    lines.append(f'  --{kebab(name)}: {resolve(path)};')
lines += ['}', ':root {']
lines.append(f'  --font-family-sans: {source["fontFamily"]};')
for group in ('shadow', 'motion', 'layout'):
    for name, value in source['primitives'][group].items():
        lines.append(f'  --{group}-{kebab(name)}: {value};')
for name, key in source['components']['button'].items():
    group = {'radius': 'radius', 'fontSize': 'text', 'minHeight': 'layout'}[name]
    suffix = 'touch-target' if name == 'minHeight' else kebab(key)
    lines.append(f'  --component-button-{kebab(name)}: var(--{group}-{suffix});')
for name, key in source['components']['card'].items():
    value = f'var(--radius-{kebab(key)})' if name == 'radius' else (f'var(--shadow-{kebab(key)})' if name == 'shadow' else f'var(--spacing-{key})')
    lines.append(f'  --component-card-{kebab(name)}: {value};')
for name, key in source['components']['field'].items():
    value = resolve(key) if name == 'border' else (f'var(--radius-{kebab(key)})' if name == 'radius' else f'var(--layout-touch-target)')
    lines.append(f'  --component-field-{kebab(name)}: {value};')
lines += ['}']
css = '\n'.join(lines) + '\n'
(ROOT / 'resources/css/generated/tokens.css').parent.mkdir(parents=True, exist_ok=True)
(ROOT / 'resources/css/generated/tokens.css').write_text(css)
(ROOT / 'resources/js/generated/tokens.js').parent.mkdir(parents=True, exist_ok=True)
(ROOT / 'resources/js/generated/tokens.js').write_text('// Generated from design/tokens.json. Do not edit.\nexport const designTokens = ' + json.dumps(source, indent=2) + ';\n')
(ROOT / 'app/Support/DesignTokens.php').parent.mkdir(parents=True, exist_ok=True)
# Keep legacy registry paths as generated mirrors for existing project tooling.
mirrors = {
    'design-system/tokens/primitives.json': source['primitives'],
    'design-system/tokens/semantic.json': source['themes'],
    'design-system/tokens/components.json': source['components'],
    'design-system/themes/light.json': source['themes']['light'],
    'design-system/themes/dark.json': source['themes']['dark'],
}
for rel, value in mirrors.items():
    (ROOT / rel).write_text(json.dumps(value, indent=2) + '\n')
registry_outputs = {
    'design-system/components/registry.json': {'source':'design/components.json','policy':'Component contracts are validated against the named Blade views.','components':json.loads((ROOT/'design/components.json').read_text())['components']},
    'design-system/variants/registry.json': {'source':'design/variants.json','policy':'Variants are centralized and validated against Blade component implementation.','components':json.loads((ROOT/'design/variants.json').read_text())},
    'design-system/states/registry.json': {'source':'design/states.json','policy':'Native interaction states remain CSS/browser behaviors; only business-relevant states are explicit props.','states':json.loads((ROOT/'design/states.json').read_text())},
    'design-system/screens/registry.json': {'source':'design/screens.json','screens':json.loads((ROOT/'design/screens.json').read_text())},
}
for rel,value in registry_outputs.items(): (ROOT/rel).write_text(json.dumps(value,indent=2)+'\n')

def php_array(obj, indent=0):
    pad = '    ' * indent
    if isinstance(obj, dict):
        if not obj: return '[]'
        entries = []
        for k, v in obj.items():
            entries.append('    ' * (indent + 1) + "'" + str(k).replace("'", "\\'") + "' => " + php_array(v, indent + 1))
        return '[' + '\n' + ',\n'.join(entries) + '\n' + pad + ']'
    if isinstance(obj, list):
        return '[' + ', '.join(php_array(v, indent) for v in obj) + ']'
    if isinstance(obj, str): return "'" + obj.replace('\\', '\\\\').replace("'", "\\'") + "'"
    if isinstance(obj, bool): return 'true' if obj else 'false'
    if obj is None: return 'null'
    return str(obj)

(ROOT / 'app/Support/DesignTokens.php').write_text('<?php\n\n// Generated from design/tokens.json. Do not edit.\nreturn ' + php_array(source) + ';\n')
status_source=json.loads((ROOT/'design/statuses.json').read_text())
(ROOT/'app/Support/DomainStatuses.php').write_text('<?php\n\n// Generated from design/statuses.json. Do not edit.\nreturn '+php_array(status_source)+';\n')
(ROOT/'design-system/states/statuses.json').write_text(json.dumps(status_source,indent=2)+'\n')
print('Generated CSS, PHP and JavaScript token artifacts from design/tokens.json')
