const CACHE_NAME = "pju-cache-v18";

const MAP_CACHE = "map-cache-v1";
const MARKER_CACHE = "marker-cache-v1";

const PAGES_TO_CACHE = [
  "/",
  "/offline",

  "/kategori",
  "/peta",
  "/laporan",

  "/images/icon-512.png"
];



/* ================= INSTALL ================= */

self.addEventListener("install", event => {

  event.waitUntil(

    caches.open(CACHE_NAME).then(cache => {

      console.log("Caching pages...");

      return Promise.all(

        PAGES_TO_CACHE.map(url =>
          cache.add(url).catch(() => {
            console.log("Skip:", url);
          })
        )

      );

    })

  );

  self.skipWaiting();

});



/* ================= ACTIVATE ================= */

const VALID_CACHES = [
  CACHE_NAME,
  MAP_CACHE,
  MARKER_CACHE
];

self.addEventListener("activate", event => {

  event.waitUntil(

    caches.keys().then(keys => {

      return Promise.all(

        keys.map(key => {

          if (!VALID_CACHES.includes(key)) {
            console.log("Deleting old cache:", key);
            return caches.delete(key);
          }

        })

      );

    })

  );

  self.clients.claim();

});



/* ================= FETCH ================= */

self.addEventListener("fetch", event => {

  const request = event.request;

  if (request.method !== "GET") return;

  const url = new URL(request.url);



  /* ================= JANGAN CACHE AUTH ================= */

  if (
    url.pathname.startsWith("/login") ||
    url.pathname.startsWith("/register") ||
    url.pathname.startsWith("/logout")
  ) {

    event.respondWith(fetch(request));

    return;

  }



  /* ================= CACHE MARKER (Network-first) ================= */

  if (url.pathname.includes("/map/data")) {

    console.log("Intercept marker request");

    event.respondWith(

      fetch(request)

        .then(response => {

          if (!response || response.status !== 200) {
            return response;
          }

          const clone = response.clone();

          caches.open(MARKER_CACHE)
            .then(cache => {
              cache.put(request, clone);
              console.log("Marker cached");
            });

          return response;

        })

        .catch(() => {

          console.log("Offline: load marker from cache");

          return caches.match(request);

        })

    );

    return;

  }



  /* ================= CACHE MAP TILE ================= */

  if (url.hostname.includes("tile.openstreetmap.org")) {

    event.respondWith(

      caches.match(request).then(cached => {

        if (cached) return cached;

        return fetch(request).then(response => {

          const clone = response.clone();

          caches.open(MAP_CACHE)
            .then(cache => cache.put(request, clone));

          return response;

        });

      })

    );

    return;

  }



  /* ================= NAVIGATION REQUEST ================= */

  if (request.mode === "navigate") {

    event.respondWith(

      fetch(request)

        .then(response => {

          const clone = response.clone();

          caches.open(CACHE_NAME)
            .then(cache => cache.put(request, clone));

          return response;

        })

        .catch(() => {

          return caches.match(request)
            .then(cached => {

              if (cached) return cached;

              return caches.match("/offline");

            });

        })

    );

    return;

  }



  /* ================= STATIC ASSET CACHE ================= */

  if (
    request.destination === "style" ||
    request.destination === "script" ||
    request.destination === "image" ||
    request.destination === "font"
  ) {

    event.respondWith(

      caches.match(request).then(response => {

        if (response) return response;

        return fetch(request).then(networkResponse => {

          const clone = networkResponse.clone();

          caches.open(CACHE_NAME)
            .then(cache => cache.put(request, clone));

          return networkResponse;

        });

      })

    );

  }

});