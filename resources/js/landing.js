import Alpine from 'alpinejs';

const number = new Intl.NumberFormat('id-ID');

const rupiah = (value) => `Rp ${number.format(Math.round(value))}`;

/**
 * Saran kulakan. Rumusnya mengikuti layanan rekomendasi di aplikasi:
 * target = kebutuhan selama lama tunggu + cadangan 7 hari, lalu dikurangi stok rak.
 */
const restockItems = [
    {
        name: 'Kopi sachet',
        unit: 'sachet',
        purchase: 2000,
        stock: 0,
        minStock: 10,
        leadTime: 1,
        sold: { 7: 42, 14: 84, 30: 186 },
    },
    {
        name: 'Minyak goreng 1 L',
        unit: 'botol',
        purchase: 16000,
        stock: 2,
        minStock: 6,
        leadTime: 3,
        sold: { 7: 14, 14: 30, 30: 60 },
    },
    {
        name: 'Beras 5 kg',
        unit: 'sak',
        purchase: 65000,
        stock: 4,
        minStock: 3,
        leadTime: 2,
        sold: { 7: 10, 14: 23, 30: 52 },
    },
    {
        name: 'Gula pasir 1 kg',
        unit: 'kg',
        purchase: 14000,
        stock: 12,
        minStock: 5,
        leadTime: 1,
        sold: { 7: 16, 14: 32, 30: 71 },
    },
];

Alpine.data('restock', () => ({
    days: 7,
    items: restockItems,

    get rows() {
        return this.items
            .map((item) => {
                const sold = item.sold[this.days];
                const average = sold / this.days;
                const daysLeft = average > 0 ? item.stock / average : null;
                const target = Math.max(
                    Math.ceil(average * (item.leadTime + 7)),
                    item.minStock + Math.ceil(average * item.leadTime)
                );
                const quantity = Math.max(1, target - item.stock);

                let priority;
                let rank;

                if (item.stock <= 0 || (daysLeft !== null && daysLeft <= item.leadTime)) {
                    priority = 'Segera Kulakan';
                    rank = 1;
                } else if (item.stock <= item.minStock || (daysLeft !== null && daysLeft <= item.leadTime + 3)) {
                    priority = 'Prioritas Tinggi';
                    rank = 2;
                } else {
                    priority = 'Perlu Dijadwalkan';
                    rank = 3;
                }

                return {
                    ...item,
                    sold,
                    daysLeft,
                    quantity,
                    priority,
                    rank,
                    estimatedCost: quantity * item.purchase,
                };
            })
            .sort((a, b) => a.rank - b.rank || (a.daysLeft ?? 9999) - (b.daysLeft ?? 9999));
    },

    get budget() {
        return this.rows.reduce((sum, row) => sum + row.estimatedCost, 0);
    },

    choose(days) {
        this.days = days;
    },

    fmt(value) {
        return rupiah(value);
    },

    badgeClass(priority) {
        if (priority === 'Segera Kulakan') {
            return 'bg-danger';
        }

        if (priority === 'Prioritas Tinggi') {
            return 'bg-warning text-dark';
        }

        return 'bg-info text-dark';
    },
}));

/**
 * Tab bagian fitur.
 */
Alpine.data('produk', () => ({
    tab: 'kasir',
    choose(tab) {
        this.tab = tab;
    },
}));

window.Alpine = Alpine;

Alpine.start();
