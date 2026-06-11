import './bootstrap';

const html = document.documentElement;
const savedTheme = localStorage.getItem('theme');
const systemPrefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;

const applyTheme = (isDark) => {
    html.classList.toggle('dark', isDark);
    localStorage.setItem('theme', isDark ? 'dark' : 'light');
};

const initializeTheme = () => {
    const isDark = savedTheme === 'dark' || (!savedTheme && systemPrefersDark);
    html.classList.toggle('dark', isDark);
};

const attachToggleListeners = () => {
    const buttons = document.querySelectorAll('#dark-mode-toggle');

    buttons.forEach((button) => {
        button.addEventListener('click', () => {
            const isDark = html.classList.toggle('dark');
            localStorage.setItem('theme', isDark ? 'dark' : 'light');
        });
    });
};

initializeTheme();
attachToggleListeners();

// Delete confirmation helper
window.confirmDelete = (formEl, message) => {
    const finalMessage = message || 'Êtes-vous sûr de vouloir supprimer ?';
    return window.confirm(finalMessage);
};

