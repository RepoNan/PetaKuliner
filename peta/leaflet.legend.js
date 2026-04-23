function initLegend(mapInstance) {
    var north = L.control({position: "bottomleft"});
    north.onAdd = function() {
        var div = L.DomUtil.create("div", "info-legend");
        // Gunakan jalur yang benar mengarah ke folder assets
        div.innerHTML = '<img src="assets/arah-mata-angin.png" style="width:70px; background: rgba(255,255,255,0.7); padding: 5px; border-radius: 5px;">';
        return div; 
    };
    north.addTo(mapInstance);
}