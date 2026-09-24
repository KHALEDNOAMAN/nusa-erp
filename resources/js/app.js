import Alpine from 'alpinejs';
import persist from '@alpinejs/persist';
import focus from '@alpinejs/focus';

// Alpine.js plugins
Alpine.plugin(persist);
Alpine.plugin(focus);

window.Alpine = Alpine;

Alpine.start();

/**
 * NusaERP Global JavaScript
 *
 * This file bootstraps Alpine.js and provides shared utilities
 * used across the application.
 */

// -------------------------------------------------------
// Flash Message Auto-dismiss
// -------------------------------------------------------
document.addEventListener('DOMContentLoaded', () => {
    const flashMessages = document.querySelectorAll('[data-flash-auto-dismiss]');
    flashMessages.forEach((el) => {
        const duration = parseInt(el.dataset.flashAutoDismiss) || 4000;
        setTimeout(() => {
            el.style.transition = 'opacity 0.4s ease, transform 0.4s ease';
            el.style.opacity = '0';
            el.style.transform = 'translateY(-8px)';
            setTimeout(() => el.remove(), 400);
        }, duration);
    });
});

// -------------------------------------------------------
// Confirm Dialog (used via data-confirm attribute)
// -------------------------------------------------------
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[data-confirm]').forEach((el) => {
        el.addEventListener('click', (e) => {
            const message = el.dataset.confirm || 'Apakah Anda yakin?';
            if (!confirm(message)) {
                e.preventDefault();
                e.stopPropagation();
            }
        });
    });
});

// -------------------------------------------------------
// Currency Formatter (usable in Alpine components)
// -------------------------------------------------------
window.formatRupiah = (amount) => {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        minimumFractionDigits: 0,
        maximumFractionDigits: 0,
    }).format(amount);
};

// -------------------------------------------------------
// Number formatter without currency symbol
// -------------------------------------------------------
window.formatNumber = (number) => {
    return new Intl.NumberFormat('id-ID').format(number);
};

// -------------------------------------------------------
// Debounce utility
// -------------------------------------------------------
window.debounce = (fn, delay = 300) => {
    let timeout;
    return (...args) => {
        clearTimeout(timeout);
        timeout = setTimeout(() => fn.apply(this, args), delay);
    };
};

// -------------------------------------------------------
// Copy to clipboard helper
// -------------------------------------------------------
window.copyToClipboard = async (text) => {
    try {
        await navigator.clipboard.writeText(text);
        return true;
    } catch {
        return false;
    }
};
