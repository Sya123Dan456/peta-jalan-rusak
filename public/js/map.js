// =======================
// GLOBAL STATE
// =======================
let map;
let markers = [];
window.mapReady = false;
window.mapReadyCallbacks = [];

// status login dikirim dari PHP nanti
// default false biar aman
window.isLoggedIn = window.isLoggedIn || false;

function onMapReady(callback) {
    if (window.mapReady) {
        callback();
        return;
    }

    window.mapReadyCallbacks.push(callback);
}


// =======================
// INIT MAP
// =======================
function initMap() {
    map = L.map('map').setView([-6.2, 106.8], 13);

    L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap'
    }).addTo(map);

    window.mapReady = true;
    window.mapReadyCallbacks.forEach(fn => fn());
    window.mapReadyCallbacks = [];
}


// =======================
// FOCUS MAP (klik card)
// =======================
function focusMap(lat, lng, cardElement = null) {

    // zoom tinggi (~200 kaki)
    map.setView([lat, lng], 18, {
        animate: true,
        duration: 1
    });

    // highlight card aktif
    document.querySelectorAll('.card').forEach(c => {
        c.classList.remove('active');
    });

    if (cardElement) {
        cardElement.classList.add('active');
    }
}


// =======================
// ADD REPORT BUTTON
// =======================
function addReport() {
    if (!window.isLoggedIn) {
        window.location.href = "/login";
    } else {
        window.location.href = "/report/form";
    }
}


// =======================
// RENDER MARKERS (dari backend nanti)
// =======================
function renderMarkers(data) {

    if (!map) {
        console.error("Map belum siap");
        return;
    }

    markers.forEach(m => map.removeLayer(m));
    markers = [];

    data.forEach(item => {

        if (!item.latitude || !item.longitude) {
            return;
        }

        let marker = L.marker([
            parseFloat(item.latitude),
            parseFloat(item.longitude)
        ])
        .addTo(map)
        .bindPopup(`
            <b>${item.title || 'Jalan Rusak'}</b><br>
            ${item.address}
        `);

        markers.push(marker);
    });
}


// =======================
// AUTO INIT
// =======================
document.addEventListener("DOMContentLoaded", function () {

    // pastikan map ada (biar ga error di halaman login)
    if (document.getElementById("map")) {
        initMap();
    }

});