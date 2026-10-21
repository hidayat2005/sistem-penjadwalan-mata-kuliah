import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.store('sidebar', {
    open: localStorage.getItem('sbOpen') !== 'false',
    toggle() {
        this.open = !this.open;
        localStorage.setItem('sbOpen', this.open);
    }
});

Alpine.start();
