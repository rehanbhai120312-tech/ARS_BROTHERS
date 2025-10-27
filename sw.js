// sw.js - A simple service worker for PWA installation
self.addEventListener('fetch', event => {
  // This simple service worker is enough to make the app installable.
  // It doesn't do any caching, just fulfills the PWA requirement.
});