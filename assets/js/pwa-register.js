(function () {
    'use strict';

    if (!('serviceWorker' in navigator)) return;
    if (!window.isSecureContext && window.location.hostname !== 'localhost') return;

    window.addEventListener('load', function () {
        navigator.serviceWorker.register('/service-worker.js', { scope: '/' })
            .catch(function (error) {
                if (window.console && typeof window.console.warn === 'function') {
                    console.warn('R2K app service worker registration failed.', error);
                }
            });
    });
})();
