/**
 * R2K public website visitor tracker.
 * Include with:
 *   <script defer src="/js/core/visitor_tracker.js" data-track-url="https://api.../api/launch/track-visit"></script>
 * Sends one page-view record per page load; never blocks or changes page behaviour.
 */
(function () {
    'use strict';

    if (window.__r2kVisitorTrackerLoaded) return;
    window.__r2kVisitorTrackerLoaded = true;

    var script = document.currentScript;
    var endpoint = (window.R2K_VISITOR_TRACK_URL || (script && script.getAttribute('data-track-url')) || '').trim();
    if (!endpoint) return;

    function storageGet(storage, key) {
        try { return storage.getItem(key); } catch (e) { return null; }
    }

    function storageSet(storage, key, value) {
        try { storage.setItem(key, value); } catch (e) { /* private mode */ }
    }

    function uuid() {
        try {
            if (window.crypto && typeof window.crypto.randomUUID === 'function') {
                return window.crypto.randomUUID();
            }
        } catch (e) { /* fall through */ }
        var bytes = new Uint8Array(16);
        try {
            if (window.crypto && window.crypto.getRandomValues) window.crypto.getRandomValues(bytes);
            else throw new Error('no crypto');
        } catch (e2) {
            for (var i = 0; i < bytes.length; i++) bytes[i] = Math.floor(Math.random() * 256);
        }
        bytes[6] = (bytes[6] & 0x0f) | 0x40;
        bytes[8] = (bytes[8] & 0x3f) | 0x80;
        var hex = [];
        for (var j = 0; j < bytes.length; j++) hex.push(('0' + bytes[j].toString(16)).slice(-2));
        return hex.slice(0, 4).join('') + '-' + hex.slice(4, 6).join('') + '-' +
            hex.slice(6, 8).join('') + '-' + hex.slice(8, 10).join('') + '-' +
            hex.slice(10, 16).join('');
    }

    function param(params, name) {
        if (!params) return '';
        try { return params.get(name) || ''; } catch (e) { return ''; }
    }

    var visitorKey = 'r2k_visitor_id';
    var sessionKey = 'r2k_visit_session_id';
    var existingVisitorId = storageGet(window.localStorage, visitorKey);
    var visitorId = existingVisitorId || uuid();
    var isNewVisitor = existingVisitorId ? 0 : 1;
    if (!existingVisitorId) storageSet(window.localStorage, visitorKey, visitorId);

    var sessionId = storageGet(window.sessionStorage, sessionKey);
    if (!sessionId) {
        sessionId = uuid();
        storageSet(window.sessionStorage, sessionKey, sessionId);
    }

    var params = null;
    try { params = new URLSearchParams(window.location.search || ''); } catch (e) { params = null; }

    var nav = window.navigator || {};
    var conn = nav.connection || nav.mozConnection || nav.webkitConnection || null;
    var uaData = nav.userAgentData || null;
    var orientation = window.screen && window.screen.orientation;
    var doNotTrack = nav.doNotTrack || window.doNotTrack || navigator.msDoNotTrack || '';

    var payload = {
        visitorId: visitorId,
        sessionId: sessionId,
        isNewVisitor: isNewVisitor,
        pageUrl: String(window.location.href || '').slice(0, 2048),
        pagePath: String(window.location.pathname || '').slice(0, 512),
        pageTitle: String(document.title || '').slice(0, 255),
        referrer: String(document.referrer || '').slice(0, 2048),
        utmSource: param(params, 'utm_source'),
        utmMedium: param(params, 'utm_medium'),
        utmCampaign: param(params, 'utm_campaign'),
        utmTerm: param(params, 'utm_term'),
        utmContent: param(params, 'utm_content'),
        gclid: param(params, 'gclid'),
        fbclid: param(params, 'fbclid'),
        language: nav.language || '',
        languages: Array.isArray(nav.languages) ? nav.languages.join(', ') : '',
        timezone: '',
        timezoneOffset: new Date().getTimezoneOffset(),
        screenWidth: window.screen ? window.screen.width : null,
        screenHeight: window.screen ? window.screen.height : null,
        viewportWidth: window.innerWidth || document.documentElement.clientWidth || null,
        viewportHeight: window.innerHeight || document.documentElement.clientHeight || null,
        pixelRatio: window.devicePixelRatio || 1,
        colorScheme: window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light',
        platform: nav.platform || '',
        hardwareConcurrency: nav.hardwareConcurrency || null,
        deviceMemory: nav.deviceMemory || null,
        connectionType: conn ? (conn.effectiveType || conn.type || '') : '',
        touchSupport: ('ontouchstart' in window || (nav.maxTouchPoints || 0) > 0) ? 1 : 0,
        clientTimestamp: new Date().toISOString(),
        extra: {
            cookieEnabled: nav.cookieEnabled !== false,
            doNotTrack: String(doNotTrack || ''),
            online: nav.onLine !== false,
            orientationType: orientation && orientation.type ? orientation.type : '',
            orientationAngle: orientation && typeof orientation.angle === 'number' ? orientation.angle : null,
            screenAvailWidth: window.screen ? window.screen.availWidth : null,
            screenAvailHeight: window.screen ? window.screen.availHeight : null,
            colorDepth: window.screen ? window.screen.colorDepth : null,
            userAgentDataPlatform: uaData && uaData.platform ? uaData.platform : '',
            userAgentDataMobile: uaData && typeof uaData.mobile === 'boolean' ? uaData.mobile : null
        }
    };

    try {
        payload.timezone = Intl.DateTimeFormat().resolvedOptions().timeZone || '';
    } catch (e) {
        payload.timezone = '';
    }

    function send() {
        try {
            var body = JSON.stringify(payload);
            if (typeof window.fetch === 'function') {
                window.fetch(endpoint, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: body,
                    credentials: 'omit',
                    keepalive: true
                }).catch(function () { });
                return;
            }
            var xhr = new XMLHttpRequest();
            xhr.open('POST', endpoint, true);
            xhr.setRequestHeader('Content-Type', 'application/json');
            xhr.send(body);
        } catch (e) { /* tracking must never break the page */ }
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', send, { once: true });
    } else {
        send();
    }
})();
