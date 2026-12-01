<x-layouts.app title="Frequently asked questions">
<section class="page-shell page-intro"><p class="eyebrow">A few quick answers</p><h1>Good to know before you go.</h1><p>These answers describe this academic functional demo. Confirm rental terms with a branch.</p></section>
<section class="page-shell faq-list" aria-label="Frequently asked questions">
    <details open><summary>Can I search without signing in?</summary><p>Yes. Browse and compare vehicles first. Sign-in is requested when you continue to the demo booking step.</p></details>
    <details><summary>Are the prices live quotes?</summary><p>Demo prices are fictional. In PostgreSQL mode, rates are read from the existing rate table for the selected dates; vehicles without a matching rate are shown with “Rate unavailable.”</p></details>
    <details><summary>Does a booking charge my card?</summary><p>No. This demo does not collect card details or process payments. Demo reservations stay in the server session.</p></details>
    <details><summary>Can I change or cancel a reservation here?</summary><p>Not in this phase. Ask the branch for help; changes are not written to the PostgreSQL database.</p></details>
    <details><summary>What if vehicle details are incomplete?</summary><p>Base vehicle information remains visible. Optional specifications and rates may be absent, and the page will say when a detail is unavailable.</p></details>
</section>
<section class="page-shell contact-cta"><p>Still have a question?</p><a class="text-link" href="{{ route('contact') }}">Contact the team <span aria-hidden="true">→</span></a></section>
</x-layouts.app>
