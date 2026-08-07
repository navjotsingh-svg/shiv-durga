document.addEventListener('alpine:init', () => {
    Alpine.data('expenseForm', (config = {}) => ({
        mode: config.mode ?? 'simple',
        items: config.items ?? [{ particular: '', amount: '' }],
        isPaid: config.isPaid ?? false,

        addItem() {
            this.items.push({ particular: '', amount: '' });
        },

        removeItem(index) {
            if (this.items.length > 1) {
                this.items.splice(index, 1);
            }
        },

        switchToItems() {
            if (this.mode === 'items') {
                return;
            }

            const particular = document.getElementById('particular')?.value?.trim() ?? '';
            const amount = document.getElementById('amount')?.value ?? '';

            if (particular || amount) {
                this.items = [{ particular, amount }];
            } else if (this.items.length === 0) {
                this.items = [{ particular: '', amount: '' }];
            }

            this.mode = 'items';
        },

        switchToSimple() {
            this.mode = 'simple';
        },

        get total() {
            return this.items.reduce((sum, item) => sum + (parseFloat(item.amount) || 0), 0);
        },

        formatCurrency(value) {
            return new Intl.NumberFormat('en-IN', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2,
            }).format(value);
        },
    }));
});
