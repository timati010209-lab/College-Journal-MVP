import './bootstrap';
import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.data('themeToggle', () => ({
    theme: localStorage.getItem('theme') || 'dark',
    init() {
        this.apply();
    },
    toggle() {
        this.theme = this.theme === 'dark' ? 'light' : 'dark';
        localStorage.setItem('theme', this.theme);
        this.apply();
    },
    apply() {
        document.documentElement.classList.toggle('dark', this.theme === 'dark');
    },
}));

Alpine.start();
