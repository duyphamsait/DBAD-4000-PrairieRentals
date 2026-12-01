# PrairieRentals HTML export

Isolated HTML-first exporter. Existing Figma generator, A.fig and Laravel source remain unchanged.

## Local macOS execution

Start the existing Laravel app normally in a separate terminal. Use Python with Playwright and Pillow installed (the existing Anaconda interpreter is supported); set `PRAIRIE_PYTHON` if needed. Install missing packages in an isolated virtual environment, not the Laravel project:

```sh
cd tools/html-export
python3 -m venv .venv
.venv/bin/pip install playwright pillow
export PRAIRIE_PYTHON="$PWD/.venv/bin/python"
./scripts/export.sh --mode proof --base http://localhost:8000 --fresh
```

Supply `PRAIRIE_YARD_EMAIL` and `PRAIRIE_YARD_PASSWORD` or enter credentials at secure interactive prompts. Full export uses the analogous CLIENT, OFFICE and ADMIN environment pairs. No credentials are written into reports. Use installed Google Chrome; install it if absent.

```sh
./scripts/export.sh --mode proof --base http://localhost:8000
./scripts/export.sh --mode full --base http://localhost:8000 --bindings bindings.json
```

Bindings JSON maps route templates to existing valid records, e.g. `{"/vehicles/{vehicle}":"/vehicles/1"}`. No fixtures are created. Source fingerprint invalidates resume entries after source changes. Full mode requires four passing current-source Yard proof captures. This gate cannot be bypassed by successful script compilation.

Outputs: `output/{portal}/{screen}/{device}-{theme}.html`, gallery `output/index.html`, `output/manifest.json`, `reports/coverage.json`, original/exported PNGs, difference and side-by-side PNGs. Snapshots use inline computed styles plus embedded stylesheet rules/assets, native SVG, captured canvas images, frozen form values and viewport screenshots. Backend requests/scripts/forms are disabled. Only use fictional demo records.

Visual threshold: at most 0.1% pixels differing by more than 16 RGB levels. Dimensions must match; no resizing. Passing this metric is HTML evidence only, not accessibility or Figma-import verification. A failed comparison returns nonzero and blocks full export. Automatic renderer correction is not implemented; inspect emitted comparison artifacts and fix the exporter before rerunning fresh captures.

html.to.design's official File tab supports local HTML and ZIP webpages: https://html.to.design/docs/file-tab . Import one validated HTML file with the exact captured viewport first. Its conversion remains unverified until compared with actual imported Figma exports. No custom Figma renderer is used here.

Known limitations: interaction states beyond Default need capture recipes; externally inaccessible stylesheets, CSS imports, relative font URLs, shadow DOM, media and pseudo-elements need further runtime verification. The exporter fails when required asset fetching fails. CSP prevents network fallback. Gallery previews only exist after actual captures. No visual fidelity claim is made before successful browser comparisons.

Shared-asset optimization: keep the entire output directory together for offline viewing. HTML references content-addressed output/assets resources; computed CSS uses frozen priority to retain browser geometry. Four optimized proof pages passed the owner-authorized 0.2% pixel threshold. On-demand import file:

```sh
python3 scripts/storage.py output/yard/overview/desktop-light.html --standalone /tmp/yard-desktop-light.html
```

Full-export storage estimates are in reports/storage.json. Low-space guard reserves 150 MiB. No unrelated assets are deleted automatically.
