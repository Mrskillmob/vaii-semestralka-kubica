class CatalogFilter {

    constructor(catalog) {
        this.catalog = catalog;
        this.grid = catalog.querySelector('#product-grid');
        this.products = Array.from(
            this.grid.querySelectorAll('.product-card')
        );

        this.filterForm = catalog.querySelector('#filter-form');
        this.searchForm = catalog.querySelector('#catalog-search');
        this.searchInput = catalog.querySelector('#catalog-query');
        this.sortSelect = catalog.querySelector('#sort');

        this.minPrice = catalog.querySelector('#min-price');
        this.maxPrice = catalog.querySelector('#max-price');
        this.inStock = catalog.querySelector('#in-stock');

        this.productCount = catalog.querySelector('#product-count');
        this.resultsInfo = catalog.querySelector('#results-info');
        this.noResults = catalog.querySelector('#no-results');

        const params = new URLSearchParams(window.location.search);
        this.searchInput.value = params.get('q') ?? '';

        this.bindEvents();
        this.updateCatalog();
    }

    // Spracovanie používateľských udalostí
    bindEvents() {

        this.searchForm.addEventListener('submit', event => {
            event.preventDefault();
            this.updateCatalog();
        });

        this.searchInput.addEventListener('input', () => {
            this.updateCatalog();
        });

        this.filterForm.addEventListener('submit', event => {
            event.preventDefault();
            this.updateCatalog();
        });

        this.filterForm.addEventListener('input', () => {
            this.updateCatalog();
        });

        this.sortSelect.addEventListener('change', () => {
            this.updateCatalog();
        });

        this.filterForm.addEventListener('reset', () => {
            this.searchInput.value = '';
            this.sortSelect.value = 'default';

            setTimeout(() => {
                this.updateCatalog();
            }, 0);
        });
    }

    // Získanie označených kategórií
    getSelectedCategories() {
        const selected = this.filterForm.querySelectorAll(
            'input[name="category[]"]:checked'
        );

        return Array.from(selected).map(input => input.value);
    }

    // Filtrovanie produktov
    filterProducts() {
        const query = this.searchInput.value
            .trim()
            .toLocaleLowerCase('sk');

        const categories = this.getSelectedCategories();

        const min = this.minPrice.value === ''
            ? 0
            : Number(this.minPrice.value);

        const max = this.maxPrice.value === ''
            ? Infinity
            : Number(this.maxPrice.value);

        return this.products.filter(product => {

            const name = product.dataset.name.toLocaleLowerCase('sk');
            const price = Number(product.dataset.price);
            const stock = Number(product.dataset.stock);
            const category = product.dataset.category;

            const matchesName = name.includes(query);

            const matchesCategory =
                categories.length === 0 ||
                categories.includes(category);

            const matchesPrice =
                price >= min && price <= max;

            const matchesStock =
                !this.inStock.checked || stock > 0;

            return matchesName &&
                matchesCategory &&
                matchesPrice &&
                matchesStock;
        });
    }

    // Triedenie produktov
    sortProducts(products) {

        const sortType = this.sortSelect.value;

        return [...products].sort((a, b) => {

            switch (sortType) {

                case 'price-asc':
                    return Number(a.dataset.price) -
                        Number(b.dataset.price);

                case 'price-desc':
                    return Number(b.dataset.price) -
                        Number(a.dataset.price);

                case 'name-asc':
                    return a.dataset.name.localeCompare(
                        b.dataset.name, 'sk'
                    );

                case 'name-desc':
                    return b.dataset.name.localeCompare(
                        a.dataset.name, 'sk'
                    );

                default:
                    return Number(b.dataset.id) -
                        Number(a.dataset.id);
            }
        });
    }

    // Aktualizácia zobrazených produktov
    updateCatalog() {

        const filteredProducts = this.filterProducts();
        const sortedProducts = this.sortProducts(filteredProducts);

        this.products.forEach(product => {
            product.style.display = 'none';
        });

        sortedProducts.forEach(product => {
            product.style.display = '';
            this.grid.appendChild(product);
        });

        this.updateProductCount(sortedProducts.length);
    }

    // Aktualizácia počtu výsledkov
    updateProductCount(count) {

        this.productCount.textContent = `${count} produktov`;

        this.resultsInfo.textContent =
            `Zobrazené produkty: ${count} z ${this.products.length}`;

        this.noResults.hidden = count !== 0;
    }
}

// Inicializácia katalógu
document.addEventListener('DOMContentLoaded', () => {

    const catalog = document.querySelector('#catalog');

    if (catalog) {
        new CatalogFilter(catalog);
    }
});
