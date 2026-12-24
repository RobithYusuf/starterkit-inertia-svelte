import js from '@eslint/js';
import svelte from 'eslint-plugin-svelte';
import globals from 'globals';
import svelteConfig from './svelte.config.js';

export default [
    { ignores: ['vendor/', 'node_modules/', 'public/', 'storage/', 'bootstrap/'] },
    js.configs.recommended,
    ...svelte.configs.recommended,
    ...svelte.configs.prettier,
    {
        languageOptions: {
            ecmaVersion: 'latest',
            sourceType: 'module',
            globals: { ...globals.browser, route: 'readonly' },
        },
        rules: {
            'no-unused-vars': ['error', { argsIgnorePattern: '^_', varsIgnorePattern: '^_' }],
            // User content must be rendered as text, see ConfirmModal.svelte.
            'svelte/no-at-html-tags': 'error',
            // Only applies to SvelteKit's router.
            'svelte/no-navigation-without-resolve': 'off',
        },
    },
    {
        files: ['**/*.svelte', '**/*.svelte.js'],
        languageOptions: { parserOptions: { svelteConfig } },
    },
    {
        files: ['*.config.js'],
        languageOptions: { globals: globals.node },
    },
];
