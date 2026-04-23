// ==========================================
// 1. Inisialisasi Layer Group & Variabel Global
// ==========================================
var areaCipayung = new L.LayerGroup();
var jalanCipayung = new L.LayerGroup();
var kulinerCipayung = new L.LayerGroup();

// Objek Global untuk Katalog Kuliner (Integrasi dengan index.php)
var katalogKuliner = {
    coffee: [],
    traditional: []
};

// Koordinat Awal (Cipayung)
var initialView = [-6.4025, 106.7946];
var initialZoom = 13;

// ==========================================
// 2. Fungsi Helper: Menentukan Warna Per Wilayah
// ==========================================
function getWarnaKelurahan(nama) {
    // Mencocokkan nama dari properti 'namobj' di GeoJSON
    switch (nama) {
        case 'Cipayung':        return '#E74C3C'; // Merah
        case 'Cipayungjaya':    return '#2ECC71'; // Hijau
        case 'Pondokjaya':      return '#3498DB'; // Biru
        case 'Pondokterong':    return '#9B59B6'; // Ungu
        case 'Ratujaya':        return '#F1C40F'; // Kuning/Oranye
        case 'Rawapanjang':     return '#1ABC9C'; // Tosca
        default:                return '#95A5A6'; // Abu-abu (Default)
    }
}

// ==========================================
// 3. Memuat Data Poligon (Wilayah Cipayung)
// ==========================================
$.getJSON("assets/geojson/cipayung_polygon.geojson", function(data) {
    var geojsonLayer = L.geoJson(data, {
        // Style Dinamis Berdasarkan Nama Kelurahan
        style: function(feature) {
            return {
                fillColor: getWarnaKelurahan(feature.properties.namobj),
                weight: 2,              // Tebal garis tepi
                opacity: 1,             // Transparansi garis tepi
                color: 'white',         // Warna garis tepi (putih biar rapi)
                dashArray: '3',         // Garis putus-putus
                fillOpacity: 0.6        // Transparansi warna area
            };
        },
        onEachFeature: function(feature, layer) {
            // Popup Nama Wilayah
            var namaWilayah = feature.properties.namobj || "Area Cipayung";
            layer.bindPopup("<b>Kelurahan: </b>" + namaWilayah);

            // Interaksi Mouse (Highlight saat ditunjuk)
            layer.on({
                mouseover: function(e) {
                    var layer = e.target;
                    layer.setStyle({
                        weight: 3,
                        color: '#666',
                        dashArray: '',
                        fillOpacity: 0.8
                    });
                },
                mouseout: function(e) {
                    geojsonLayer.resetStyle(e.target);
                },
                click: function(e) {
                    map.fitBounds(e.target.getBounds());
                }
            });
        }
    });
    
    // Masukkan ke LayerGroup
    geojsonLayer.addTo(areaCipayung);
    
    // Fit View Peta agar pas dengan seluruh area
    if (typeof map !== 'undefined') {
        map.fitBounds(geojsonLayer.getBounds());
    }
});

// ==========================================
// 4. Memuat Data Jalan
// ==========================================
$.getJSON("assets/geojson/jalan_cipayung.geojson", function(data) {
    L.geoJson(data, {
        style: { color: "red", weight: 3 },
        onEachFeature: function(feature, layer) {
            layer.bindPopup("<b>Jalan: </b>" + (feature.properties.remark || "Jalan Cipayung"));
        }
    }).addTo(jalanCipayung);
});

// ==========================================
// 5. Memuat Data Titik Kuliner
// ==========================================
$.getJSON("assets/geojson/koordinat_kuliner.geojson", function(data) {
    // Reset katalog agar tidak duplikat
    katalogKuliner.coffee = [];
    katalogKuliner.traditional = [];
   
    // Pisahkan data ke array katalog untuk fitur pencarian di index.php
    data.features.forEach(function(item) {
        if (item.properties.kategori === 'coffee') {
            katalogKuliner.coffee.push(item);
        } else if (item.properties.kategori === 'traditional') {
            katalogKuliner.traditional.push(item);
        }
    });

    // Custom Icon Lokasi
    var lokasiIcon = L.icon({
        iconUrl: 'assets/icon_lokasi.png', // Pastikan file ini ada
        iconSize: [32, 32],
        iconAnchor: [16, 32],
        popupAnchor: [0, -30]
    });

    L.geoJson(data, {
        pointToLayer: function(feature, latlng) {
            return L.marker(latlng, {icon: lokasiIcon});
        },
        onEachFeature: function(feature, layer) {
            var props = feature.properties;
            // Popup dengan Gambar
            var content = `
                <div style="width: 200px; text-align:center;">
                    <h4 style="margin-bottom:8px;">${props.nama}</h4>
                    <img src="assets/${props.foto}" style="width:100%; border-radius:8px; margin-bottom:8px; display:block; object-fit: cover; height: 120px;">
                    <p style="font-size:12px; color:#666;">${props.alamat}</p>
                    <span style="font-size:10px; font-weight:bold; color:${props.halal === 'Ya' ? 'green' : 'red'}">
                        Halal: ${props.halal}
                    </span>
                </div>`;
            layer.bindPopup(content);
        }
    }).addTo(kulinerCipayung);
});

// ==========================================
// 6. Fungsi Tombol Reset View
// ==========================================
function addResetViewControl(mapInstance) {
    var resetControl = L.control({position: 'topleft'});
    resetControl.onAdd = function() {
        var btn = L.DomUtil.create('button', 'leaflet-bar leaflet-control leaflet-control-custom');
        btn.innerHTML = '🏠'; // Ikon Home
        btn.title = 'Kembalikan Peta ke Awal';
        btn.style.backgroundColor = 'white';
        btn.style.width = '30px';
        btn.style.height = '30px';
        btn.style.cursor = 'pointer';
        btn.style.fontSize = '18px';
        btn.style.border = '2px solid rgba(0,0,0,0.2)';
        
        btn.onclick = function() {
            // Kembali ke view default
            mapInstance.flyTo(initialView, initialZoom);
        };
        return btn;
    };
    resetControl.addTo(mapInstance);
}