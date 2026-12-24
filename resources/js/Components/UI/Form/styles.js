export const sizes = {
    sm: 'py-1.5 text-sm',
    md: 'py-2 text-sm',
    lg: 'py-2.5 text-base',
};

/** Shared look of every form control. */
export function controlClass({ error = '', disabled = false, readonly = false } = {}) {
    return [
        'w-full rounded-lg border transition-colors',
        'focus:border-primary-500 focus:ring-2 focus:ring-primary-500/20 focus:outline-none',
        error ? 'border-red-500 bg-red-50' : 'border-gray-300 hover:border-gray-400',
        disabled ? 'cursor-not-allowed bg-gray-100 text-gray-500' : '',
        !error && !disabled ? (readonly ? 'bg-gray-50' : 'bg-white') : '',
    ].join(' ');
}

/** Options may be plain values or { value, label, disabled } objects. */
export const toItems = (options) =>
    options.map((option) => (typeof option === 'object' ? option : { value: option, label: String(option) }));
