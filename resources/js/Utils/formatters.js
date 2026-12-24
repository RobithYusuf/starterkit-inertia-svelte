/**
 * Format a number with locale-specific thousands separators
 * @param {number|string} value - The number to format
 * @param {string} locale - The locale to use for formatting (default: 'en-US')
 * @param {Object} options - Additional formatting options
 * @returns {string} - The formatted number
 */
export function formatNumber(value, locale = 'en-US', options = {}) {
    if (value === null || value === undefined || value === '') {
        return '0';
    }

    const num = typeof value === 'string' ? parseFloat(value) : value;

    if (isNaN(num)) {
        return '0';
    }

    return num.toLocaleString(locale, options);
}

/**
 * Format a number as currency
 * @param {number|string} value - The number to format
 * @param {string} currency - The currency code (default: 'USD')
 * @param {string} locale - The locale to use for formatting (default: 'en-US')
 * @returns {string} - The formatted currency
 */
export function formatCurrency(value, currency = 'USD', locale = 'en-US') {
    if (value === null || value === undefined || value === '') {
        return formatNumber(0, locale, {
            style: 'currency',
            currency: currency,
        });
    }

    const num = typeof value === 'string' ? parseFloat(value) : value;

    if (isNaN(num)) {
        return formatNumber(0, locale, {
            style: 'currency',
            currency: currency,
        });
    }

    return formatNumber(num, locale, {
        style: 'currency',
        currency: currency,
    });
}

/**
 * Format a number as a percentage
 * @param {number|string} value - The number to format (0-100)
 * @param {number} decimals - Number of decimal places (default: 0)
 * @param {string} locale - The locale to use for formatting (default: 'en-US')
 * @returns {string} - The formatted percentage
 */
export function formatPercentage(value, decimals = 0, locale = 'en-US') {
    if (value === null || value === undefined || value === '') {
        return '0%';
    }

    const num = typeof value === 'string' ? parseFloat(value) : value;

    if (isNaN(num)) {
        return '0%';
    }

    return formatNumber(num / 100, locale, {
        style: 'percent',
        minimumFractionDigits: decimals,
        maximumFractionDigits: decimals,
    });
}

/**
 * Format large numbers with abbreviations (K, M, B, T)
 * @param {number|string} value - The number to format
 * @param {number} decimals - Number of decimal places (default: 1)
 * @returns {string} - The formatted abbreviated number
 */
export function formatCompactNumber(value, decimals = 1) {
    if (value === null || value === undefined || value === '') {
        return '0';
    }

    const num = typeof value === 'string' ? parseFloat(value) : value;

    if (isNaN(num)) {
        return '0';
    }

    const absNum = Math.abs(num);
    const sign = num < 0 ? '-' : '';

    if (absNum >= 1e12) {
        return sign + (absNum / 1e12).toFixed(decimals) + 'T';
    } else if (absNum >= 1e9) {
        return sign + (absNum / 1e9).toFixed(decimals) + 'B';
    } else if (absNum >= 1e6) {
        return sign + (absNum / 1e6).toFixed(decimals) + 'M';
    } else if (absNum >= 1e3) {
        return sign + (absNum / 1e3).toFixed(decimals) + 'K';
    }

    return formatNumber(num);
}

/**
 * Format a date
 * @param {string|number|Date} value - The date to format
 * @param {Intl.DateTimeFormatOptions} options - Formatting options (default: 'Jan 1, 2026')
 * @param {string} locale - The locale to use for formatting (default: 'en-US')
 * @returns {string} - The formatted date, or '-' when there is none
 */
export function formatDate(value, options = { dateStyle: 'medium' }, locale = 'en-US') {
    if (!value) return '-';

    const date = new Date(value);

    return isNaN(date) ? '-' : new Intl.DateTimeFormat(locale, options).format(date);
}

/**
 * Format a file size
 * @param {number} bytes - The size in bytes
 * @returns {string} - The formatted size, for example '1.5 MB'
 */
export function formatFileSize(bytes) {
    const units = ['Bytes', 'KB', 'MB', 'GB'];
    const exponent = bytes > 0 ? Math.min(Math.floor(Math.log(bytes) / Math.log(1024)), units.length - 1) : 0;

    return `${parseFloat((bytes / 1024 ** exponent).toFixed(2))} ${units[exponent]}`;
}
