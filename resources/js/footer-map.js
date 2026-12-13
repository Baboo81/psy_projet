// Importation de la bibliothèque Leaflet
import L from 'leaflet';

// Importation de la feuille de style de Leaflet
import 'leaflet/dist/leaflet.css';

// Récupération du conteneur HTML de la carte
const mapContainer = document.getElementById('footer-map');

// Vérification de la présence du conteneur
if (mapContainer) {

    // Coordonnées GPS provisoires de Schaerbeek
    const latitude = 50.8676;
    const longitude = 4.3737;

    // Initialisation de la carte
    const map = L.map(mapContainer).setView(
        [latitude, longitude],
        15
    );

    // Ajout du fond cartographique OpenStreetMap
    L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
    }).addTo(map);
}
