from pathlib import Path
p = Path('resources/js/app.js')
s = p.read_text()
if "registerRentalDateRange(Alpine);" not in s:
    assert 'Alpine.start();' in s, 'Cannot locate Alpine.start(); register the module manually.'
    s = "import registerRentalDateRange from './rental-date-range';\n" + s.replace('Alpine.start();', 'registerRentalDateRange(Alpine);\nAlpine.start();', 1)
    p.write_text(s)
print('Rental date range registered.')
