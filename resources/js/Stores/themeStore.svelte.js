const STORAGE_KEY = 'appTheme';

// The colors of each theme are defined in resources/css/app.css.
export const themes = [
    { value: 'orange', label: 'Orange' },
    { value: 'blue', label: 'Blue Ocean' },
    { value: 'emerald', label: 'Emerald Green' },
    { value: 'purple', label: 'Royal Purple' },
    { value: 'slate', label: 'Slate Gray' },
];

const isTheme = (value) => themes.some((theme) => theme.value === value);

// The server renders the default theme (APP_THEME) on the <html> element.
let current = $state(document.documentElement.dataset.theme || 'orange');

function apply(theme) {
    current = theme;
    document.documentElement.dataset.theme = theme;
}

/** Apply the theme that was chosen earlier in this browser, if any. */
export function restoreTheme() {
    const saved = localStorage.getItem(STORAGE_KEY);

    if (isTheme(saved)) apply(saved);
}

export const themeStore = {
    get current() {
        return current;
    },
    /** Change the theme and remember it in this browser. */
    setTheme(theme) {
        if (!isTheme(theme)) return;

        apply(theme);
        localStorage.setItem(STORAGE_KEY, theme);
    },
};
