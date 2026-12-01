#!/usr/bin/env python3
"""Ensure design component and variant registries match real Blade implementations."""
import json,re
from pathlib import Path
root=Path(__file__).resolve().parents[1]
components=json.loads((root/'design/components.json').read_text())['components']
variant_contract=json.loads((root/'design/variants.json').read_text())
paths={
 'button':'resources/views/components/ui/button.blade.php',
 'card':'resources/views/components/ui/card.blade.php',
 'badge':'resources/views/components/ui/badge.blade.php',
 'input':'resources/views/components/forms/input.blade.php',
 'alert':'resources/views/components/ui/alert.blade.php',
 'theme-switcher':'resources/views/components/navigation/theme-switcher.blade.php',
 'stat-card':'resources/views/components/ui/stat-card.blade.php',
 'data-table':'resources/views/components/data/table.blade.php',
 'vehicle-card':'resources/views/components/domain/vehicle-card.blade.php',
 'vehicle-image':'resources/views/components/domain/vehicle-image.blade.php',
 'mobile-menu':'resources/views/components/navigation/mobile-menu.blade.php',
 'inspection-checklist':'resources/views/components/domain/inspection-checklist.blade.php',
 'icon':'resources/views/components/ui/icon.blade.php',
 'dropdown':'resources/views/components/ui/dropdown.blade.php',
 'dialog':'resources/views/components/ui/dialog.blade.php',
 'empty-state':'resources/views/components/ui/empty-state.blade.php',
 'select':'resources/views/components/forms/select.blade.php',
 'textarea':'resources/views/components/forms/textarea.blade.php',
 'checkbox':'resources/views/components/forms/checkbox.blade.php',
 'radio-group':'resources/views/components/forms/radio-group.blade.php',
 'pagination':'resources/views/components/data/pagination.blade.php',
 'stepper':'resources/views/components/ui/stepper.blade.php',
 'breadcrumb':'resources/views/components/navigation/breadcrumb.blade.php',
 'sidebar':'resources/views/components/navigation/sidebar.blade.php',
 'rental-card':'resources/views/components/domain/rental-card.blade.php',
 'auth-layout':'resources/views/components/layouts/auth.blade.php',
 'staff-layout':'resources/views/components/layouts/staff.blade.php',
 'icon-button':'resources/views/components/ui/icon-button.blade.php',
 'status-badge':'resources/views/components/domain/status-badge.blade.php',
 'skeleton':'resources/views/components/ui/skeleton.blade.php',
 'toast':'resources/views/components/feedback/toast.blade.php',
 'date-picker':'resources/views/components/forms/date-picker.blade.php',
 'tabs':'resources/views/components/ui/tabs.blade.php',
 'damage-marker':'resources/views/components/domain/damage-marker.blade.php',
 'photo-upload':'resources/views/components/domain/photo-upload.blade.php',
}
errors=[]
for component in components:
    name=component['name']; path='resources/views/'+component.get('view','')
    if not component.get('view','').startswith('components/') or path != paths.get(name): errors.append(f'{name}: missing or incorrect view mapping')
    if not path or not (root/path).exists(): errors.append(f'{name}: missing Blade implementation'); continue
    source=(root/path).read_text()
    declared=component.get('variants',[])+component.get('sizes',[])+component.get('states',[])
    registry={key:component[key] for key in ('variants','sizes','states') if component.get(key)}
    if registry != variant_contract.get(name,{}): errors.append(f'{name}: variant registry drift')
    for value in declared:
        if f"'{value}'" not in source and f'"{value}"' not in source:
            errors.append(f'{name}: contract value {value} missing from Blade implementation')
for name, contract in variant_contract.items():
    if name == 'interactiveStates': continue
    if name not in paths: errors.append(f'{name}: variant contract has no component mapping'); continue
    source=(root/paths[name]).read_text()
    for group, values in contract.items():
        for value in values:
            if f"'{value}'" not in source and f'"{value}"' not in source:
                errors.append(f'{name}: {group} value {value} missing from Blade implementation')
if errors: raise SystemExit('\n'.join(errors))
print(f'Validated {len(components)} component contracts against shared Blade implementations.')

# Domain status metadata stays in one machine-readable registry and must use
# real badge tones and icons supported by the shared primitives.
statuses=json.loads((root/'design/statuses.json').read_text())
badge_variants=set(next(c for c in components if c['name']=='badge')['variants'])
icon_source=(root/paths['icon']).read_text()
match=re.search(r'\$icons\s*=\s*\[(.*?)\]',icon_source,re.S)
icon_names=set(re.findall(r"'([^']+)'",match.group(1))) if match else set()
for group, registry in statuses.items():
    for status, definition in registry.items():
        for key in ('label','tone','icon','description','allowedActions'):
            if key not in definition: errors.append(f'status {group}.{status}: missing {key}')
        if definition.get('tone') not in badge_variants: errors.append(f'status {group}.{status}: unknown badge tone')
        if definition.get('icon') not in icon_names: errors.append(f'status {group}.{status}: unknown icon')
if errors: raise SystemExit('\n'.join(errors))
print(f'Validated {sum(map(len,statuses.values()))} domain status definitions against badge and icon registries.')
