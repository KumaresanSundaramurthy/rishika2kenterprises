/* R2K ERP PWA worker.
 * Only public static files are cached. HTML, API responses, and authenticated
 * application data always go to the network and are never stored here.
 */
const STATIC_CACHE = 'r2k-pwa-static-v1';
const SHELL_CACHE = 'r2k-pwa-shell-v1';
const PRECACHE_URLS = [
  '/manifest.json',
  '/images/logo/favicon_io/android-chrome-192x192.png',
  '/images/logo/favicon_io/android-chrome-512x512.png',
  '/images/logo/favicon_io/apple-touch-icon.png'
];
const STATIC_ROOTS = ['/assets/', '/images/', '/css/', '/js/', '/fonts/'];
const STATIC_FILE_PATTERN = /\.(?:css|js|png|jpe?g|gif|webp|svg|ico|woff2?|ttf|eot)$/i;

self.addEventListener('install', (event) => {
  event.waitUntil(
    caches.open(SHELL_CACHE)
      .then((cache) => cache.addAll(PRECACHE_URLS))
      .then(() => self.skipWaiting())
  );
});

self.addEventListener('activate', (event) => {
  event.waitUntil(
    caches.keys()
      .then((keys) => Promise.all(keys
        .filter((key) => key.startsWith('r2k-pwa-') && key !== STATIC_CACHE && key !== SHELL_CACHE)
        .map((key) => caches.delete(key))))
      .then(() => self.clients.claim())
  );
});

self.addEventListener('fetch', (event) => {
  const request = event.request;
  if (request.method !== 'GET' || request.headers.has('authorization')) return;

  const url = new URL(request.url);
  if (url.origin !== self.location.origin) return;
  if (!STATIC_ROOTS.some((root) => url.pathname.startsWith(root))) return;
  if (!STATIC_FILE_PATTERN.test(url.pathname)) return;

  event.respondWith(
    fetch(request).then((response) => {
      const cacheControl = response.headers.get('Cache-Control') || '';
      const contentType = response.headers.get('Content-Type') || '';
      if (response.ok && response.type === 'basic' &&
          !/\b(?:private|no-store)\b/i.test(cacheControl) &&
          !/text\/html/i.test(contentType)) {
        return caches.open(STATIC_CACHE)
          .then((cache) => cache.put(request, response.clone()))
          .catch(() => undefined)
          .then(() => response);
      }
      return response;
    }).catch(async () => {
      const cached = await caches.match(request);
      return cached || Response.error();
    })
  );
});
