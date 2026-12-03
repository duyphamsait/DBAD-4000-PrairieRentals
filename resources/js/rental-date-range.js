export default function registerRentalDateRange(Alpine) {
    Alpine.data('rentalDateRange', () => ({
        dateDisplays: { pickup: '', returnDate: '' },
        formatDate(value) {
            if (!value) return 'Choose a date';
            const date = new Date(value + 'T12:00:00');
            return Number.isNaN(date.getTime()) ? 'Choose a date' : new Intl.DateTimeFormat('en-US', { month: 'short', day: 'numeric', year: 'numeric' }).format(date);
        },
        init() {
            this.$nextTick(() => {
                this.dateDisplays.pickup = this.formatDate(this.$el.querySelector('#pickup_date').value);
                this.dateDisplays.returnDate = this.formatDate(this.$el.querySelector('#return_date').value);
                this.syncValidity();
            });
        },
        syncValidity() {
            const pickup = (this.$el.querySelector('[data-home-date="pickup"]') || this.$refs.pickup);
            const end = (this.$el.querySelector('[data-home-date="returnDate"]') || this.$refs.returnDate);
            pickup.min = this.$el.dataset.today;
            end.min = pickup.value || pickup.min;
            end.setCustomValidity(end.value && pickup.value && end.value < pickup.value ? 'Return date cannot be before pick-up date.' : '');
        },
    }));

    const renderError = (form, id, message) => {
        const input = form.querySelector(`#${id}`);
        const error = form.querySelector(`[data-home-error="${id}"]`) || form.querySelector(`#${id}-error`);
        if (!input || !error) return;
        input.setAttribute('aria-invalid', message ? 'true' : 'false');
        error.hidden = !message;
        error.style.setProperty('display', message ? 'flex' : 'none', 'important');
        const text = error.querySelector('[data-error-message]');
        if (text) text.textContent = message;
    };
    const renderLocationError = (form, message) => {
        const input = form.querySelector('#pickup_location');
        const error = form.querySelector('#pickup-location-error');
        if (!input || !error) return;
        input.setAttribute('aria-invalid', message ? 'true' : 'false');
        input.setAttribute('aria-describedby', message ? 'pickup-hint pickup-location-error' : 'pickup-hint');
        error.hidden = !message;
        error.style.removeProperty('display');
    };
    const syncFormDates = (form) => {
        const pickup = form.querySelector('#pickup_date');
        const end = form.querySelector('#return_date');
        pickup.min = form.dataset.today;
        end.min = pickup.value || pickup.min;
        const beforePickup = Boolean(end.value && pickup.value && end.value < pickup.value);
        end.setCustomValidity(beforePickup ? 'Return date cannot be before pick-up date.' : '');
        return { pickup, end, beforePickup };
    };
    const updateHomeErrors = (event) => {
        const form = event.target.closest('form.home-trip-v4');
        if (!form) return;
        const { pickup, end, beforePickup } = syncFormDates(form);
        if (event.target.id === 'pickup_location') {
            renderLocationError(form, event.target.value ? '' : 'Choose a pick-up branch.');
        } else if (event.target.id === 'pickup_date') {
            renderError(form, 'pickup_date', pickup.validationMessage);
            renderError(form, 'return_date', beforePickup ? 'Return date cannot be before pick-up date.' : (end.validity.valid ? '' : end.validationMessage));
        } else if (event.target.id === 'return_date') {
            renderError(form, 'return_date', beforePickup ? 'Return date cannot be before pick-up date.' : end.validationMessage);
        }
    };
    document.addEventListener('change', updateHomeErrors);
    document.addEventListener('input', updateHomeErrors);
    document.addEventListener('submit', (event) => {
        const form = event.target.closest('form.home-trip-v4');
        if (!form) return;
        const location = form.querySelector('#pickup_location');
        const { pickup, end, beforePickup } = syncFormDates(form);
        const locationMissing = !location.value;
        const pickupError = pickup.validity.valid ? '' : pickup.validationMessage;
        const returnError = beforePickup ? 'Return date cannot be before pick-up date.' : (end.validity.valid ? '' : end.validationMessage);
        renderLocationError(form, locationMissing ? 'Choose a pick-up branch.' : '');
        renderError(form, 'pickup_date', pickupError);
        renderError(form, 'return_date', returnError);
        if (locationMissing || pickupError || returnError) {
            event.preventDefault();
        }
    }, true);
}
