const CACHE_NAME = "pju-cache-v1";

const ASSETS_TO_CACHE = [
  "/",
  "/manifest.json",
  "/css/app.css",
  "/js/app.js",
  "/images/logo.png"
];

// Install → cache aset inti
self.addEventListener("install", event => {
  event.waitUntil(
    caches.open(CACHE_NAME).then(cache => {
      return cache.addAll(ASSETS_TO_CACHE);
    })
  );
  self.skipWaiting();
});

// Activate
self.addEventListener("activate", event => {
  event.waitUntil(self.clients.claim());
});

// Fetch handler
self.addEventListener("fetch", event => {
  const url = new URL(event.request.url);

  // Cache Leaflet map tiles
  if (url.hostname.includes("tile.openstreetmap.org")) {
    event.respondWith(
      caches.match(event.request).then(cached => {
        return cached || fetch(event.request).then(response => {
          return caches.open("map-cache").then(cache => {
            cache.put(event.request, response.clone());
            return response;
          });
        });
      })
    );
    return;
  }

  // Cache-first strategy
  event.respondWith(
    caches.match(event.request).then(response => {
      return response || fetch(event.request);
    })
  );
});