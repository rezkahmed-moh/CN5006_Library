// δημιουργια χαρτη με κεντρο και επιπεδο ζουμ
const map = L.map('map').setView([31.2089, 29.9092], 15);

// φορτωση των πλακιδιων του χαρτη (openstreetmap)
L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
    maxZoom: 19,
    attribution: '&copy; OpenStreetMap contributors'
}).addTo(map);

//σημαδι για τη βιβλιοθηκη
L.marker([31.2089, 29.9092])
    .addTo(map)
    .bindPopup('Alexandria Public Library')
    .openPopup();