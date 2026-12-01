<x-layouts.app title="Contact PrairieRentals">
<section class="page-shell page-intro"><p class="eyebrow">We're here to help</p><h1>Talk through your trip.</h1><p>Send a note in the demo. It will not leave this application or send an email.</p></section>
<section class="page-shell contact-layout"><div><p class="eyebrow">A real person, at a local branch</p><h2>Questions about a vehicle or a trip?</h2><p>Choose a location on the <a class="text-link" href="{{ route('locations') }}">locations page</a> and contact that branch for live assistance.</p></div>
    <div>
        @if(session('status'))<x-ui.alert variant="success" title="Message saved">{{ session('status') }}</x-ui.alert>@endif
        <x-ui.card class="contact-card"><x-slot:header><h2>Send a demo message</h2><p>This form shows validation and confirmation behavior only.</p></x-slot:header><form method="post" action="{{ route('contact.send') }}" class="stack-form">@csrf<x-forms.input label="Your name" name="name" autocomplete="name" required/><x-forms.input label="Email address" name="email" type="email" autocomplete="email" required/><x-forms.textarea label="How can we help?" name="message" required/><x-ui.button type="submit" variant="primary">Send demo message</x-ui.button></form></x-ui.card>
    </div>
</section>
</x-layouts.app>
