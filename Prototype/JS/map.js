const map = L.map('map').setView([35.3418675, 25.1334446], 17);

/* Add the map tiles */
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
}).addTo(map);

/* Create the red marker */
const redIcon = L.icon({
    iconUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/images/marker-icon.png',
    shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/images/marker-shadow.png',
    iconSize: [25, 41],
    iconAnchor: [12, 41],
    popupAnchor: [1, -34],
    shadowSize: [41, 41]
});

/* Add a marker */
const marker = L.marker([35.3418675, 25.1334446], {
    icon: redIcon
}).addTo(map);

/* Add a popup to the marker */
marker.bindPopup("<b>Bookworm Library</b><br>Thalita 15, Heraklion").openPopup();