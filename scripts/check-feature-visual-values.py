#!/usr/bin/env python3
"""Reject inline/raw visual styling in feature templates; tokens/components own styling."""
import re
from pathlib import Path
root=Path(__file__).resolve().parents[1]
paths=[]
for role in ('public','auth','client','yard','office'):
    folder=root/'resources/views'/role
    if folder.exists(): paths += list(folder.rglob('*.blade.php'))
patterns=[re.compile(r'#[0-9a-fA-F]{3,8}\b'),re.compile(r'\b(?:rgb|rgba|hsl|hsla)\s*\('),re.compile(r'\bstyle\s*='),re.compile(r'\[[^\]]*(?:px|rem|#[0-9a-fA-F]{3,8}|rgb\s*\()[^\]]*\]')]
fail=[]
for path in paths:
    text=path.read_text()
    for line_no,line in enumerate(text.splitlines(),1):
        if any(pattern.search(line) for pattern in patterns): fail.append(f'{path.relative_to(root)}:{line_no}: raw visual styling')
if fail: raise SystemExit('\n'.join(fail))
print(f'Checked {len(paths)} feature templates; no raw visual values or inline styles found.')
