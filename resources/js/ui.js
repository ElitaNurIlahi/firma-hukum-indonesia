/**
 * Global UI state: full-screen menu, command palette, and quick-preview drawer.
 * Only one overlay is open at a time; smooth scrolling pauses while any is open.
 */
export function registerUi(Alpine) {
    const isMac = /Mac|iPhone|iPad/.test(navigator.platform || navigator.userAgent);

    Alpine.store('ui', {
        menuOpen: false,
        searchOpen: false,
        drawerOpen: false,
        drawerItem: null,
        modKey: isMac ? '⌘' : 'Ctrl',
        lastFocus: null,

        get anyOpen() {
            return this.menuOpen || this.searchOpen || this.drawerOpen;
        },

        sync() {
            const lenis = window.lenis;
            if (this.anyOpen) {
                lenis?.stop();
            } else {
                lenis?.start();
            }

            // The menu is not focus-trapped (the header toggle must stay reachable),
            // so make the page behind it inert instead.
            document.querySelectorAll('main, body > footer').forEach((element) => {
                element.inert = this.menuOpen;
            });
        },

        toggleMenu() {
            this.menuOpen ? this.closeMenu() : this.openMenu();
        },

        openMenu() {
            this.lastFocus = document.activeElement;
            this.searchOpen = false;
            this.drawerOpen = false;
            this.menuOpen = true;
            this.sync();
        },

        closeMenu() {
            if (!this.menuOpen) return;
            this.menuOpen = false;
            this.sync();
            this.lastFocus?.focus?.({ preventScroll: true });
        },

        openSearch() {
            this.menuOpen = false;
            this.drawerOpen = false;
            this.searchOpen = true;
            this.sync();
        },

        closeSearch() {
            this.searchOpen = false;
            this.sync();
        },

        openDrawer(item) {
            this.drawerItem = item;
            this.drawerOpen = true;
            this.sync();
        },

        closeDrawer() {
            this.drawerOpen = false;
            this.sync();
        },
    });

    // Cmd/Ctrl + K anywhere, or "/" when not typing, opens the palette.
    window.addEventListener('keydown', (event) => {
        const store = Alpine.store('ui');
        const typing = event.target.closest?.('input, textarea, select, [contenteditable="true"]');

        if ((event.metaKey || event.ctrlKey) && event.key.toLowerCase() === 'k') {
            event.preventDefault();
            store.searchOpen ? store.closeSearch() : store.openSearch();
        } else if (event.key === '/' && !typing && !store.anyOpen) {
            event.preventDefault();
            store.openSearch();
        }
    });
}
