export default function registerRentalDateRange(Alpine) {
    Alpine.data('rentalDateRange', () => ({
        nextDay(value) {
            if (!/^\d{4}-\d{2}-\d{2}$/.test(value)) return '';
            const date = new Date(value + 'T12:00:00Z');
            if (!Number.isFinite(date.getTime())) return '';
            date.setUTCDate(date.getUTCDate() + 1);
            return date.toISOString().slice(0, 10);
        },
        init() { this.$nextTick(() => this.syncValidity()); },
        syncValidity() {
            const pickup = (this.$el.querySelector('[data-home-date="pickup"]') || this.$refs.pickup);
            const end = (this.$el.querySelector('[data-home-date="returnDate"]') || this.$refs.returnDate);
            pickup.min = this.$el.dataset.today;
            end.min = this.nextDay(pickup.value) || this.nextDay(pickup.min);
            end.setCustomValidity(end.value && end.value < end.min ? 'Return date must be after pick-up date.' : '');
        },
        pickupChanged() {
            this.syncValidity();
            const pickup = (this.$el.querySelector('[data-home-date="pickup"]') || this.$refs.pickup);
            const end = (this.$el.querySelector('[data-home-date="returnDate"]') || this.$refs.returnDate);
            if (!pickup.value || !pickup.validity.valid) return;
            if (!end.value || end.value < end.min) end.value = end.min;
            this.syncValidity();
            end.dispatchEvent(new Event('home-date-refresh', { bubbles: true }));
            end.focus();
            try { if (typeof end.showPicker === 'function') end.showPicker(); } catch (_) { /* Focus remains available. */ }
        },
    }));
}
