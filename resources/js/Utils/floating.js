const GAP = 4;
const MARGIN = 8;

/**
 * Attachment for a panel (dropdown, calendar) that belongs to a trigger element.
 * It moves the panel out of its container so it is never clipped, keeps it next
 * to the trigger, and calls "onclose" after a click outside of both. The element
 * with "data-autofocus" gets the focus, or else the panel itself.
 *
 * Inside a modal the panel stays in the <dialog>, because everything outside of
 * an open dialog is inert.
 *
 * @param {HTMLElement} trigger
 * @param {() => void} onclose
 * @param {{ matchWidth?: boolean }} options
 */
export function floating(trigger, onclose, { matchWidth = false } = {}) {
    return (panel) => {
        (trigger.closest('dialog') ?? document.body).appendChild(panel);

        function place() {
            const anchor = trigger.getBoundingClientRect();

            if (matchWidth) panel.style.width = `${anchor.width}px`;

            const spaceBelow = window.innerHeight - anchor.bottom;
            const above = panel.offsetHeight + GAP > spaceBelow && anchor.top > spaceBelow;
            const top = above ? anchor.top - GAP - panel.offsetHeight : anchor.bottom + GAP;
            const maxLeft = window.innerWidth - panel.offsetWidth - MARGIN;

            panel.style.top = `${Math.max(MARGIN, top)}px`;
            panel.style.left = `${Math.max(MARGIN, Math.min(anchor.left, maxLeft))}px`;
        }

        function handlePointerDown({ target }) {
            if (!trigger.contains(target) && !panel.contains(target)) onclose();
        }

        const observer = new ResizeObserver(place);
        const focusTarget = panel.querySelector('[data-autofocus]:not(:disabled)') ?? panel;

        place();
        focusTarget.focus({ preventScroll: true });
        observer.observe(panel);
        document.addEventListener('pointerdown', handlePointerDown);
        window.addEventListener('scroll', place, true);
        window.addEventListener('resize', place);

        return () => {
            observer.disconnect();
            document.removeEventListener('pointerdown', handlePointerDown);
            window.removeEventListener('scroll', place, true);
            window.removeEventListener('resize', place);
            panel.remove();
        };
    };
}
