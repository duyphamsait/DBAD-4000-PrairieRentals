<dialog class="rental-help" id="rental-help" aria-labelledby="rental-help-title"><header><h3 id="rental-help-title"><i data-lucide="circle-help" aria-hidden="true"></i> Help Center</h3><button class="help-close" type="button" onclick="this.closest('dialog').close()" autofocus aria-label="Close help center"><i data-lucide="x" aria-hidden="true"></i></button></header><ul><li><i data-lucide="calendar-days" aria-hidden="true"></i><div><strong>Book a vehicle</strong><p>Choose your branches and rental dates, then search for vehicles.</p></div></li><li><i data-lucide="circle-check" aria-hidden="true"></i><div><strong>Before pick-up</strong><p>Have your driver’s licence, reservation confirmation and accepted payment method ready.</p></div></li><li><i data-lucide="map-pin" aria-hidden="true"></i><div><strong>Return location</strong><p>The branch where you bring the vehicle back. It may differ from your pick-up branch.</p></div></li><li><i data-lucide="info" aria-hidden="true"></i><div><strong>Payments and deposits</strong><p>Check your rental agreement for payment and deposit terms.</p></div></li><li><i data-lucide="circle-check" aria-hidden="true"></i><div><strong>Returning a vehicle</strong><p>Return at the agreed location and time. Contact your branch if your plans change.</p></div></li></ul></dialog>
<script>
(() => {
    const dialog = document.getElementById('rental-help');
    if (!dialog || dialog.dataset.initialized) return;
    dialog.dataset.initialized = 'true';
    let opener = null;
    const buttons = () => document.querySelectorAll('[data-global-help]');
    const open = (event) => {
        if (dialog.open) return;
        opener = event.currentTarget;
        window.dispatchEvent(new CustomEvent('close-return-help'));
        dialog.showModal();
        buttons().forEach(button => button.setAttribute('aria-expanded', 'true'));
    };
    buttons().forEach(button => button.addEventListener('click', open));
    dialog.addEventListener('close', () => {
        buttons().forEach(button => button.setAttribute('aria-expanded', 'false'));
        if (opener && opener.getClientRects().length) opener.focus();
        opener = null;
    });
    dialog.addEventListener('click', event => {
        if (event.target !== dialog) return;
        const rect = dialog.getBoundingClientRect();
        if (event.clientX < rect.left || event.clientX > rect.right || event.clientY < rect.top || event.clientY > rect.bottom) dialog.close();
    });
    window.addEventListener('close-global-help', () => { if (dialog.open) dialog.close(); });
})();
</script>
