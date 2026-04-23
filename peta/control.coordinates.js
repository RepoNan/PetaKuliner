function initCoordinates(mapInstance) {
    var latLngLabel = L.control({position: "bottomright"});
    latLngLabel.onAdd = function() {
        var div = L.DomUtil.create('div', 'lat-lng-display');
        div.innerHTML = "Lat: 0 | Long: 0";
        return div;
    };
    latLngLabel.addTo(mapInstance);

    mapInstance.on('mousemove', function(e) {
        document.querySelector('.lat-lng-display').innerHTML = 
            "Lat: " + e.latlng.lat.toFixed(4) + " | Long: " + e.latlng.lng.toFixed(4);
    });
}