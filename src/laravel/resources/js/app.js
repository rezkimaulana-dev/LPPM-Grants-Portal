import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.data('grantFilter', (config = {}) => ({
    scheme: 'all',
    funding: 'all',
    status: 'all',
    period: 'all',
    query: '',
    grants: Array.isArray(config.grants) ? config.grants : [],

    get filteredGrants() {
        const query = this.query.trim().toLowerCase();

        return this.grants.filter((grant) => {
            const matchScheme = this.scheme === 'all' || grant.scheme === this.scheme;
            const matchFunding = this.funding === 'all' || grant.funding === this.funding;
            const matchStatus = this.status === 'all' || grant.status === this.status;
            const matchPeriod = this.period === 'all' || String(grant.period) === String(this.period);
            const matchQuery = !query || String(grant.search || '').includes(query);

            return matchScheme && matchFunding && matchStatus && matchPeriod && matchQuery;
        });
    },

    get filteredCount() {
        return this.filteredGrants.length;
    },

    get totalCount() {
        return this.grants.length;
    },

    isVisible(slug) {
        return this.filteredGrants.some((grant) => grant.slug === slug);
    },

    resetFilters() {
        this.scheme = 'all';
        this.funding = 'all';
        this.status = 'all';
        this.period = 'all';
        this.query = '';

        this.$nextTick(() => {
            if (this.$refs.searchInput) {
                this.$refs.searchInput.focus();
            }
        });
    },
}));

Alpine.data('adminGrantsFilter', (config = {}) => ({
    scheme: config.initial?.scheme ?? 'all',
    funding: config.initial?.funding ?? 'all',
    status: config.initial?.status ?? 'all',
    query: config.initial?.query ?? '',
    grants: Array.isArray(config.grants) ? config.grants : [],
    total: Number(config.totalCount ?? (Array.isArray(config.grants) ? config.grants.length : 0)),

    get filteredGrants() {
        const query = this.query.trim().toLowerCase();

        return this.grants.filter((grant) => {
            const matchScheme = this.scheme === 'all' || grant.scheme === this.scheme;
            const matchFunding = this.funding === 'all' || grant.funding === this.funding;
            const matchStatus = this.status === 'all' || grant.status === this.status;
            const matchQuery = !query || String(grant.search || '').includes(query);

            return matchScheme && matchFunding && matchStatus && matchQuery;
        });
    },

    get filteredCount() {
        return this.filteredGrants.length;
    },

    get totalCount() {
        return this.total;
    },

    isVisible(id) {
        return this.filteredGrants.some((grant) => String(grant.id) === String(id));
    },
}));

Alpine.start();
