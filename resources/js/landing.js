import Alpine from 'alpinejs';

const number = new Intl.NumberFormat('id-ID');

const rupiah = (value) => `Rp${number.format(Math.round(value))}`;

/**
 * Nota contoh di bagian pembuka. Angka di sini ilustrasi, bukan data toko.
 */
Alpine.data('nota', () => ({
    method: 'cash',
    saved: false,
    items: [
        { name: 'Beras 5 kg', unit: 'sak', qty: 2, price: 72000, cost: 65000, stock: 10 },
        { name: 'Telur 1 kg', unit: 'kg', qty: 2, price: 28000, cost: 24000, stock: 8 },
        { name: 'Indomie goreng', unit: 'bungkus', qty: 5, price: 3500, cost: 3000, stock: 40 },
        { name: 'Minyak goreng 1 L', unit: 'botol', qty: 2, price: 18000, cost: 16000, stock: 6 },
    ],
    nextItems: [
        { name: 'Kecap manis', unit: 'botol', qty: 1, price: 12000, cost: 9500, stock: 5 },
        { name: 'Sabun cuci', unit: 'bungkus', qty: 1, price: 8000, cost: 6500, stock: 12 },
    ],

    get total() {
        return this.items.reduce((sum, item) => sum + item.qty * item.price, 0);
    },

    get cost() {
        return this.items.reduce((sum, item) => sum + item.qty * item.cost, 0);
    },

    get profit() {
        return this.total - this.cost;
    },

    get paid() {
        return this.method === 'cash'
            ? Math.ceil(this.total / 50000) * 50000
            : 100000;
    },

    get change() {
        return this.method === 'cash' ? this.paid - this.total : 0;
    },

    get remaining() {
        return this.method === 'debt' ? this.total - this.paid : 0;
    },

    get stockNote() {
        return this.items
            .map((item) => `${item.name.split(' ')[0]} ${item.stock} → ${item.stock - item.qty}`)
            .join('\n');
    },

    choose(method) {
        this.method = method;
        this.saved = false;
    },

    addItem() {
        if (this.nextItems.length === 0) {
            return;
        }

        this.items.push(this.nextItems.shift());
        this.saved = false;
    },

    save() {
        this.saved = true;
    },

    fmt(value) {
        return rupiah(value);
    },
}));

/**
 * Simulasi saran kulakan. Rumusnya mengikuti layanan rekomendasi di aplikasi:
 * target = kebutuhan selama lama tunggu + cadangan 7 hari, lalu dikurangi stok rak.
 */
const restockItems = [
    {
        name: 'Kopi sachet',
        unit: 'sachet',
        purchase: 2000,
        stock: 6,
        minStock: 10,
        leadTime: 1,
        sold: { 7: 42, 14: 84, 30: 186 },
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

Alpine.data('kulakan', () => ({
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
}));

/**
 * Rel tab bagian produk.
 */
Alpine.data('produk', () => ({
    tab: 'kasir',
    choose(tab) {
        this.tab = tab;
    },
}));

window.Alpine = Alpine;

Alpine.start();
