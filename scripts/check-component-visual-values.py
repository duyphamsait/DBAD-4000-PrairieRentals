#!/usr/bin/env python3
"""Keep component styles tied to design tokens rather than raw visual values."""
import re
from pathlib import Path
root=Path(__file__).resolve().parents[1]
source=(root/'resources/css/app.css').read_text()
source=re.sub(r'@media\s*\(max-width:\s*\d+px\)', '@media', source)
patterns=[r'#[0-9a-fA-F]{3,8}\b',r'\b(?:rgb|rgba|hsl|hsla)\s*\(',r'(?<![\w.-])\d+(?:\.\d+)?px\b',r'box-shadow\s*:\s*(?!var\()',r'font-size\s*:\s*[^;]*(?:\d+(?:\.\d+)?px|\b(?:10|11|13|14|16|18|20|22|24|32)px\b)',r'font-weight\s*:\s*(?:[1-9]\d{2})\b',r'line-height\s*:\s*\d(?:\.\d+)?\b']
errors=[]
for pattern in patterns:
    match=re.search(pattern,source)
    if match: errors.append(f'raw component CSS value: {match.group(0)}')
if errors: raise SystemExit('\n'.join(errors))
print('Component stylesheet uses generated tokens for color, dimensions and elevation.')
