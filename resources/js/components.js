const searchUrl = () => document.body.dataset.searchUrl;

const normalize = (text) =>
    String(text ?? '')
        .normalize('NFD')
        .replace(/[̀-ͯ]/g, '')
        .toLowerCase();

/** Slide a tab list's indicator under the active tab (shared-layout style). */
function moveIndicator(tablist, key) {
    const tab = tablist?.querySelector(`[data-tab="${key}"]`);
    if (!tab) return;
    tablist.style.setProperty('--tab-x', `${tab.offsetLeft}px`);
    tablist.style.setProperty('--tab-w', `${tab.offsetWidth}px`);
}

function stepTab(tablist, current, direction) {
    const keys = [...tablist.querySelectorAll('[data-tab]')].map((tab) => tab.dataset.tab);
    const next = keys[(keys.indexOf(current) + direction + keys.length) % keys.length];
    tablist.querySelector(`[data-tab="${next}"]`)?.focus();
    return next;
}

function watchIndicator(component, getKey) {
    const update = () => moveIndicator(component.$refs.tablist, getKey());
    component.$nextTick(update);
    document.fonts?.ready.then(update);
    window.addEventListener('resize', update, { passive: true });
    return update;
}

async function fetchResults(query, scope = 'all', signal) {
    const url = new URL(searchUrl(), window.location.origin);
    url.searchParams.set('q', query);
    url.searchParams.set('scope', scope);

    const response = await fetch(url, { headers: { Accept: 'application/json' }, signal });
    if (!response.ok) throw new Error(`Search failed: ${response.status}`);
    return (await response.json()).results;
}

export function registerComponents(Alpine) {
    /* Header: transparent over dark heroes, solid once scrolled, hides on scroll down. */
    Alpine.data('siteHeader', (theme = 'light') => ({
        theme,
        scrolled: false,
        hidden: false,
        lastY: 0,

        init() {
            this.onScroll();
        },

        onScroll() {
            const y = window.scrollY;
            this.scrolled = y > 24;
            this.hidden = y > 480 && y > this.lastY && !this.$store.ui.anyOpen;
            this.lastY = y;
        },

        classes() {
            const overDark = this.$store.ui.menuOpen || (this.theme === 'dark' && !this.scrolled);
            return [
                overDark ? 'on-dark bg-transparent text-paper border-transparent' : 'bg-alabaster/85 text-ink border-line backdrop-blur-md',
                this.hidden ? '-translate-y-full' : 'translate-y-0',
            ];
        },
    }));

    /* Accessible tabs with a morphing underline. */
    Alpine.data('tabs', (initial) => ({
        active: initial,

        init() {
            this.update = watchIndicator(this, () => this.active);
        },

        select(key) {
            this.active = key;
            this.$nextTick(this.update);
        },

        step(direction) {
            this.select(stepTab(this.$refs.tablist, this.active, direction));
        },
    }));

    /* Command palette (Cmd/Ctrl + K) with scope filters and keyboard navigation. */
    Alpine.data('commandPalette', ({ emptyTemplate }) => ({
        query: '',
        scope: 'all',
        results: [],
        active: 0,
        loading: false,
        searched: false,
        controller: null,

        init() {
            this.$watch('$store.ui.searchOpen', (open) => {
                if (open) this.$nextTick(() => this.$refs.input.focus());
            });
        },

        get emptyText() {
            return emptyTemplate.replace(':q', () => this.query.trim());
        },

        setScope(scope) {
            this.scope = scope;
            this.search();
            this.$refs.input.focus();
        },

        async search() {
            const query = this.query.trim();
            this.controller?.abort();

            if (!query) {
                this.results = [];
                this.searched = false;
                this.loading = false;
                return;
            }

            const controller = new AbortController();
            this.controller = controller;
            this.loading = true;

            try {
                this.results = await fetchResults(query, this.scope, controller.signal);
                this.active = 0;
                this.searched = true;
            } catch (error) {
                if (error.name !== 'AbortError') {
                    this.results = [];
                    this.searched = true;
                }
            } finally {
                // An aborted search must not hide the spinner of the one that replaced it.
                if (this.controller === controller) this.loading = false;
            }
        },

        move(direction) {
            if (!this.results.length) return;
            this.active = (this.active + direction + this.results.length) % this.results.length;
            document.getElementById(`palette-option-${this.active}`)?.scrollIntoView({ block: 'nearest' });
        },

        go(index = this.active) {
            const result = this.results[index];
            if (!result) return;
            this.$store.ui.closeSearch();
            window.location.href = result.url;
        },
    }));

    /* Research mode: filterable collections, reader pane, and research assistant. */
    Alpine.data('research', ({ documents, collection, selected, question }) => ({
        documents,
        collection,
        selectedSlug: selected,
        focus: false,
        filters: { q: '', year: '', status: '' },
        messages: [],
        draft: '',
        thinking: false,

        init() {
            this.update = watchIndicator(this, () => this.collection);

            if (!this.selectedSlug && window.matchMedia('(min-width: 1024px)').matches) {
                this.selectedSlug = this.filtered[0]?.slug ?? null;
            }

            if (question) {
                this.ask(question);
            }
        },

        byslug(slug) {
            return this.documents.find((document) => document.slug === slug) ?? null;
        },

        get current() {
            return this.byslug(this.selectedSlug);
        },

        get inCollection() {
            return this.documents.filter((document) => document.collection === this.collection);
        },

        get collectionCount() {
            return this.inCollection.length;
        },

        get years() {
            return [...new Set(this.inCollection.map((document) => document.year))].sort((a, b) => b - a);
        },

        get statuses() {
            return [...new Set(this.inCollection.map((document) => document.status))];
        },

        get filtered() {
            const query = normalize(this.filters.q).trim();
            return this.inCollection.filter(
                (document) =>
                    (!query || normalize(`${document.number} ${document.title} ${document.summary}`).includes(query)) &&
                    (!this.filters.year || String(document.year) === String(this.filters.year)) &&
                    (!this.filters.status || document.status === this.filters.status),
            );
        },

        setCollection(key) {
            this.collection = key;
            this.filters.year = '';
            this.filters.status = '';
            this.$nextTick(this.update);
            this.syncUrl({ collection: key, doc: null });
        },

        stepCollection(direction) {
            this.setCollection(stepTab(this.$refs.tablist, this.collection, direction));
        },

        select(slug) {
            const document = this.byslug(slug);
            if (!document) return;

            if (document.collection !== this.collection) this.setCollection(document.collection);
            this.selectedSlug = slug;
            this.syncUrl({ doc: slug, collection: null });

            // On narrow screens the reader sits below the list: bring it into view.
            if (!window.matchMedia('(min-width: 1024px)').matches) {
                this.$nextTick(() => {
                    window.lenis
                        ? window.lenis.scrollTo(this.$refs.reader)
                        : this.$refs.reader.scrollIntoView({ behavior: 'smooth' });
                });
            }
        },

        syncUrl(params) {
            const url = new URL(window.location.href);
            Object.entries(params).forEach(([key, value]) =>
                value ? url.searchParams.set(key, value) : url.searchParams.delete(key),
            );
            url.searchParams.delete('q');
            history.replaceState(null, '', url);
        },

        async ask(text = this.draft) {
            const query = String(text).trim();
            if (query.length < 2 || this.thinking) return;

            const strings = window.__researchStrings;
            this.messages.push({ role: 'user', text: query });
            this.draft = '';
            this.thinking = true;
            this.scrollThread();

            try {
                const results = (await fetchResults(query, 'all')).slice(0, 5);
                this.messages.push({ role: 'assistant', text: results.length ? strings.answer : strings.none, results });
            } catch {
                this.messages.push({ role: 'assistant', text: strings.none, results: [] });
            } finally {
                this.thinking = false;
                this.scrollThread();
            }
        },

        scrollThread() {
            this.$nextTick(() => {
                const thread = this.$refs.thread;
                if (thread) thread.scrollTop = thread.scrollHeight;
            });
        },
    }));

    /* Reading progress for long-form pages (0 → 1). */
    Alpine.data('readingProgress', () => ({
        progress: 0,

        init() {
            const update = () => {
                const max = document.documentElement.scrollHeight - window.innerHeight;
                this.progress = max > 0 ? Math.min(1, window.scrollY / max) : 0;
            };
            update();
            window.addEventListener('scroll', update, { passive: true });
        },
    }));
}
