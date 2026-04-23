function initMiniMap(mapInstance) {
    var osmUrl = 'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png';
    var osm2 = new L.TileLayer(osmUrl, {minZoom: 0, maxZoom: 13});
    new L.Control.MiniMap(osm2, { 
        toggleDisplay: true, 
        position: "bottomright" 
    }).addTo(mapInstance);
}