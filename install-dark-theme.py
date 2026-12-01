from pathlib import Path
p = Path('resources/css/app.css')
new = Path('resources/css/themes/dark-refinement.css')
if not p.is_file() or not new.is_file():
    raise SystemExit('Run from the PrairieRentals project root.')
s = p.read_text()
line = "@import './themes/dark-refinement.css';"
anchor = "@import './generated/tokens.css';"
if line not in s:
    if s.count(anchor) != 1:
        raise SystemExit('Expected token import not found uniquely; app.css unchanged.')
    p.write_text(s.replace(anchor, anchor + '\n' + line, 1))
print('Dark theme CSS import installed.')
