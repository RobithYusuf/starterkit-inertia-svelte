// Dates are handled as 'YYYY-MM-DD' strings. They sort correctly, and unlike
// new Date('2026-01-31') they do not shift a day in timezones behind UTC.

export const monthNames = [
    'January',
    'February',
    'March',
    'April',
    'May',
    'June',
    'July',
    'August',
    'September',
    'October',
    'November',
    'December',
];

export const dayNames = ['Su', 'Mo', 'Tu', 'We', 'Th', 'Fr', 'Sa'];

const pad = (number) => String(number).padStart(2, '0');

/** @param {Date} date */
export const toDateString = (date) => `${date.getFullYear()}-${pad(date.getMonth() + 1)}-${pad(date.getDate())}`;

/** @param {string} value */
export function parseDate(value) {
    const [year, month, day] = value.split('-').map(Number);

    return new Date(year, month - 1, day);
}

/** Format a 'YYYY-MM-DD' string, for example with 'DD/MM/YYYY'. */
export function formatPattern(value, pattern) {
    const [year, month, day] = value.split('-');

    return pattern.replace('YYYY', year).replace('MM', month).replace('DD', day);
}

/** Move a 'YYYY-MM-DD' string by a number of days. */
export function shiftDays(value, offset) {
    const [year, month, day] = value.split('-').map(Number);

    return toDateString(new Date(year, month - 1, day + offset));
}

/** The month before or after the given one. */
export function shiftMonth({ year, month }, offset) {
    const date = new Date(year, month + offset, 1);

    return { year: date.getFullYear(), month: date.getMonth() };
}

export const monthOf = (value) => {
    const date = value ? parseDate(value) : new Date();

    return { year: date.getFullYear(), month: date.getMonth() };
};

/** Six weeks of days, including those of the previous and next month. */
export function calendarDays({ year, month }) {
    const firstWeekday = new Date(year, month, 1).getDay();

    return Array.from({ length: 42 }, (_, index) => {
        const date = new Date(year, month, index - firstWeekday + 1);

        return { date: toDateString(date), day: date.getDate(), isCurrentMonth: date.getMonth() === month };
    });
}

export const isOutside = (date, min, max) => Boolean((min && date < min) || (max && date > max));
