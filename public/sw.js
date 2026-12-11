const CACHE_NAME = "komunikas-v2"; // Naikkan versi cache
const ASSETS_TO_CACHE = [
  "/assets/css/theme.css",
  "https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css",
  "https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css",
];

// Install Service Worker (Hanya cache aset statis, BUKAN halaman HTML)
self.addEventListener("install", (event) => {
  event.waitUntil(
    caches.open(CACHE_NAME).then((cache) => cache.addAll(ASSETS_TO_CACHE)),
  );
  self.skipWaiting();
});

// Aktivasi & Hapus Cache Lama
self.addEventListener("activate", (event) => {
  event.waitUntil(
    caches.keys().then((cacheNames) => {
      return Promise.all(
        cacheNames.map((cacheName) => {
          if (cacheName !== CACHE_NAME) {
            return caches.delete(cacheName);
          }
        }),
      );
    }),
  );
  self.clients.claim();
});

// Strategi Fetch
self.addEventListener("fetch", (event) => {
  // Abaikan request selain GET (misal: form POST)
  if (event.request.method !== "GET") return;

  // JIKA request adalah perpindahan halaman (navigasi), gunakan Network First
  // JANGAN kembalikan response redirect dari cache!
  if (event.request.mode === "navigate") {
    event.respondWith(
      fetch(event.request).catch(() => {
        // Jika offline, baru coba ambil dari cache (jika ada)
        return caches.match(event.request);
      }),
    );
    return;
  }

  // Untuk aset statis (CSS, JS, Gambar), gunakan Cache First
  event.respondWith(
    caches.match(event.request).then((response) => {
      if (response) return response;

      return fetch(event.request).then((networkResponse) => {
        // HANYA simpan ke cache jika response sukses (status 200) dan bukan redirect
        if (
          !networkResponse ||
          networkResponse.status !== 200 ||
          networkResponse.type !== "basic"
        ) {
          return networkResponse;
        }

        const responseToCache = networkResponse.clone();
        caches.open(CACHE_NAME).then((cache) => {
          cache.put(event.request, responseToCache);
        });

        return networkResponse;
      });
    }),
  );
});
