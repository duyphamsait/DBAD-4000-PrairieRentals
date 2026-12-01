from pathlib import Path
import json
from storage import optimize
root=Path(__file__).resolve().parents[1];out=root/'output'
for p in (out/'yard/overview').glob('*.html'):
 before=p.stat().st_size;p.write_text(optimize(p.read_text(),p,out));print(p.name,before,'->',p.stat().st_size)
