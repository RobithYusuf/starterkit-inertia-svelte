const POSITION_KEY = 'alertPosition';

let nextId = 1;
let alerts = $state([]);
let position = $state(localStorage.getItem(POSITION_KEY) ?? 'top-center');

function add(message, type = 'info', duration = 5000) {
    const id = nextId++;

    alerts.push({ id, message, type });

    if (duration > 0) setTimeout(() => remove(id), duration);

    return id;
}

function remove(id) {
    const index = alerts.findIndex((alert) => alert.id === id);

    if (index > -1) alerts.splice(index, 1);
}

export const alertStore = {
    get alerts() {
        return alerts;
    },
    get position() {
        return position;
    },
    setPosition(value) {
        position = value;
        localStorage.setItem(POSITION_KEY, value);
    },
    clear() {
        alerts.length = 0;
    },
    add,
    remove,
    success: (message, duration) => add(message, 'success', duration),
    error: (message, duration) => add(message, 'error', duration),
    warning: (message, duration) => add(message, 'warning', duration),
    info: (message, duration) => add(message, 'info', duration),
};
