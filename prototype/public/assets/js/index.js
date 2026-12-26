// Library position: [latitude, longitude]
const libraryPosition = [35.33896, 25.13335];

// Create the map inside the #library-map element (17 = zoom level)
const map = L.map('library-map').setView(libraryPosition, 17);

// OpenStreetMap tiles. The attribution is required.
L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
  maxZoom: 19,
  attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
}).addTo(map);

// Marker with a popup that opens on click
L.marker(libraryPosition).addTo(map).bindPopup('Βικελαία Δημοτική Βιβλιοθήκη');