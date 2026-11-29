'use strict';

class BookCatalogFilter {
    constructor(root) {
        this.root = root;
        this.searchInput = root.querySelector('#live-search');
        this.genreSelect = root.querySelector('#live-genre');
        this.sortSelect = root.querySelector('#live-sort');
        this.resetButton = root.querySelector('#live-reset');
        this.countElement = root.querySelector('#live-count');
        this.emptyElement = root.querySelector('#live-empty');
        this.list = document.querySelector('#catalog-book-list');
        this.cards = Array.from(this.list.querySelectorAll('.book-card'));
        this.initialOrder = new Map(this.cards.map((card, index) => [card, index]));
        this.entries = this.cards.map((card) => this.readEntry(card));
        this.bindEvents();
        this.update();
    }

    normalize(value) {
        return String(value || '')
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '')
            .toLocaleLowerCase('sk')
            .trim();
    }

    readEntry(card) {
        const title = card.querySelector('.book-info h3')?.textContent || '';
        const author = card.querySelector('.book-info .author')?.textContent || '';
        const genre = card.querySelector('.genre-tag')?.textContent || '';
        const year = Number(card.dataset.year || 0);
        return {
            card,
            title: this.normalize(title),
            author: this.normalize(author),
            genre: this.normalize(genre),
            year
        };
    }

    bindEvents() {
        this.searchInput.addEventListener('input', () => this.update());
        this.genreSelect.addEventListener('change', () => this.update());
        this.sortSelect.addEventListener('change', () => this.update());
        this.resetButton.addEventListener('click', () => this.reset());
    }

    matches(entry, query, genre) {
        const searchMatches = !query || entry.title.includes(query) || entry.author.includes(query);
        const genreMatches = !genre || entry.genre === genre;
        return searchMatches && genreMatches;
    }

    compareEntries(first, second, order) {
        if (order === 'year-new') {
            return second.year - first.year || first.title.localeCompare(second.title, 'sk');
        }
        if (order === 'year-old') {
            return first.year - second.year || first.title.localeCompare(second.title, 'sk');
        }
        if (order === 'author') {
            return first.author.localeCompare(second.author, 'sk') || first.title.localeCompare(second.title, 'sk');
        }
        if (order === 'title') {
            return first.title.localeCompare(second.title, 'sk');
        }
        return this.initialOrder.get(first.card) - this.initialOrder.get(second.card);
    }

    update() {
        const query = this.normalize(this.searchInput.value);
        const genre = this.normalize(this.genreSelect.value);
        const order = this.sortSelect.value;
        const sorted = [...this.entries].sort((a, b) => this.compareEntries(a, b, order));
        let visibleCount = 0;

        for (const entry of sorted) {
            const visible = this.matches(entry, query, genre);
            entry.card.hidden = !visible;
            if (visible) visibleCount += 1;
            this.list.appendChild(entry.card);
        }

        this.countElement.textContent = `Zobrazené knihy: ${visibleCount} z ${this.entries.length}`;
        this.emptyElement.hidden = visibleCount !== 0 || this.entries.length === 0;
        this.resetButton.disabled = !query && !genre && order === 'original';
    }

    reset() {
        this.searchInput.value = '';
        this.genreSelect.value = '';
        this.sortSelect.value = 'original';
        this.update();
        this.searchInput.focus();
    }
}

document.addEventListener('DOMContentLoaded', () => {
    const root = document.querySelector('#live-catalog-tools');
    if (root && document.querySelector('#catalog-book-list')) {
        new BookCatalogFilter(root);
    }
});
