<?php include "layout/header.php"; ?>
<?php include "layout/navbar.php"; ?>

<ul class="nav-links" style="display:none;">
    <li><a href="#home">Home</a></li>
    <li><a href="#categories">Categories</a></li>
    <li><a href="#map-section">Map</a></li>
    <li><a href="#team">Our Team</a></li>
    <li><a href="#keter">Keterangan</a></li>
</ul>

<header class="hero" id="home">
    <div class="hero-slider">
        <div class="slide active" style="background-image: url('assets/kuliner1.jpg');"></div>
        <div class="slide" style="background-image: url('assets/kuliner2.jpg');"></div>
        <div class="slide" style="background-image: url('assets/makan1.jpg');"></div>
    </div>
    <div class="hero-overlay"></div>

    <div class="hero-container">
        <div class="hero-text">
            <span class="pre-title">Selamat Datang</span>
            <h1>Eksplorasi Kuliner Halal <br><span class="highlight">Cipayung</span></h1>
            <p>Temukan keramahan dalam rasa yang otentik di setiap sudut Cipayung.</p>
        </div>
        
        <div class="hero-action-area">
            <a href="#categories" class="btn-hero-large">Mulai Jelajahi</a>
            <a href="#map-section" class="btn-hero-large outline">Lihat Peta</a>
        </div>
    </div>
</header>

<section id="categories" class="section-container">
    <div class="section-header">
        <span class="pre-title">Pilihan Rasa</span>
        <h2>Kategori Kuliner</h2>
        <div class="divider"></div>
    </div>

    <div class="category-grid">
        <div class="category-card" onclick="showKuliner('coffee')" style="cursor: pointer;">
            <div class="category-icon">☕</div>
            <h3>Coffee Shop</h3>
            <p>Klik untuk melihat daftar kedai kopi.</p>
        </div>

        <div class="category-card" onclick="showKuliner('traditional')" style="cursor: pointer;">
            <div class="category-icon">🍲</div>
            <h3>Traditional Food</h3>
            <p>Klik untuk melihat daftar makanan berat.</p>
        </div>
    </div>

    <div id="kuliner-display" class="kuliner-result-grid"></div>
</section>

<section id="map-section">
    <?php include "peta/peta_leaflet.php"; ?>
</section>


<section id="keter" style="max-width:1100px;margin:48px auto;padding:32px 16px;background:linear-gradient(180deg,#86EFAC 0%, #BBF7D0 55%, #ECFCCB 100%);font-family:system-ui,-apple-system,Segoe UI,Roboto,Arial,sans-serif;color:#0f172a;border-radius:18px;border:1px solid #0f172a;">
  <!-- About Us -->
  <div style="display:grid;grid-template-columns:1.2fr 1fr;gap:24px;align-items:stretch;">
    <!-- Left: Content -->
    <div style="background:#ffffff;border:1px solid #e5e7eb;border-radius:16px;padding:24px;box-shadow:0 6px 18px rgba(15,23,42,0.06);">
      <span style="display:inline-block;font-size:12px;letter-spacing:.12em;text-transform:uppercase;color:#475569;background:#f1f5f9;border:1px solid #e2e8f0;padding:6px 10px;border-radius:999px;">
        About Us
      </span>

      <h2 style="margin:14px 0 10px;font-size:32px;line-height:1.15;">
        Membantu Warga Ciputat menemukan layanan yang tepat, lebih cepat dan jelas.
      </h2>

      <p style="margin:0 0 14px;font-size:15px;line-height:1.7;color:#334155;">
        Kami adalah tim yang fokus pada pengalaman pengguna: informasi yang rapi, proses yang mudah, dan hasil yang bisa diandalkan.
        Dari tampilan hingga alur layanan, kami merancang semuanya agar pengguna tidak perlu “menebak-nebak”.
      </p>

      <div style="display:flex;flex-wrap:wrap;gap:10px;margin:18px 0 6px;">
        <div style="flex:1;min-width:180px;border:1px solid #e5e7eb;border-radius:12px;padding:12px 14px;background:#f8fafc;">
          <div style="font-size:13px;color:#64748b;margin-bottom:6px;">Nilai utama</div>
          <div style="font-weight:650;">Transparan & Ramah</div>
          <div style="font-size:13px;color:#475569;margin-top:4px;line-height:1.5;">
            Informasi jelas, bahasa mudah, dan dukungan yang responsif.
          </div>
        </div>

        <div style="flex:1;min-width:180px;border:1px solid #e5e7eb;border-radius:12px;padding:12px 14px;background:#f8fafc;">
          <div style="font-size:13px;color:#64748b;margin-bottom:6px;">Fokus kerja</div>
          <div style="font-weight:650;">Cepat & Tepat</div>
          <div style="font-size:13px;color:#475569;margin-top:4px;line-height:1.5;">
            Alur dibuat singkat tanpa mengorbankan akurasi.
          </div>
        </div>

        <div style="flex:1;min-width:180px;border:1px solid #e5e7eb;border-radius:12px;padding:12px 14px;background:#f8fafc;">
          <div style="font-size:13px;color:#64748b;margin-bottom:6px;">Standar layanan</div>
          <div style="font-weight:650;">Konsisten</div>
          <div style="font-size:13px;color:#475569;margin-top:4px;line-height:1.5;">
            Proses dan kualitas dijaga dengan standar yang sama.
          </div>
        </div>
      </div>

      <div style="display:flex;gap:12px;flex-wrap:wrap;margin-top:18px;">
  <a href="https://wa.me/6282121439399?text=Halo%20Admin%2C%20saya%20ingin%20bertanya."
     target="_blank" rel="noopener noreferrer"
     style="display:inline-flex;align-items:center;justify-content:center;gap:8px;padding:10px 14px;border-radius:12px;background:#0f172a;color:#fff;text-decoration:none;font-weight:600;border:1px solid #0f172a;">
    Hubungi Kami
    <span aria-hidden="true" style="font-size:16px;line-height:1;">→</span>
  </a>

  <a href="https://www.instagram.com/p/DOnmZ8cEs6I/?utm_source=ig_web_copy_link&igsh=MzRlODBiNWFlZA=="
     target="_blank" rel="noopener noreferrer"
     style="display:inline-flex;align-items:center;justify-content:center;padding:10px 14px;border-radius:12px;background:#ffffff;color:#0f172a;text-decoration:none;font-weight:600;border:1px solid #e5e7eb;">
    Lihat Layanan
  </a>
</div>

    </div>

    <!-- Right: Highlights -->
    <div style="background:linear-gradient(180deg,#0f172a 0%,#111827 100%);border-radius:16px;padding:24px;position:relative;overflow:hidden;box-shadow:0 10px 24px rgba(15,23,42,0.22);">
      <div style="position:absolute;inset:auto -60px -60px auto;width:220px;height:220px;border-radius:50%;background:rgba(255,255,255,0.08);filter:blur(0px);"></div>
      <div style="position:absolute;inset:-70px auto auto -70px;width:240px;height:240px;border-radius:50%;background:rgba(56,189,248,0.10);"></div>

      <h3 style="margin:0 0 10px;color:#ffffff;font-size:18px;letter-spacing:.02em;">
        Ringkas, namun lengkap
      </h3>
      <p style="margin:0 0 18px;color:rgba(255,255,255,0.82);line-height:1.65;font-size:14px;">
        Kami mengutamakan detail yang benar-benar penting: tujuan yang jelas, langkah yang terarah, dan hasil yang bisa diukur.
      </p>

      <ul style="list-style:none;padding:0;margin:0;display:grid;gap:10px;">
        <li style="display:flex;gap:10px;align-items:flex-start;background:rgba(255,255,255,0.06);border:1px solid rgba(255,255,255,0.10);padding:12px 12px;border-radius:12px;">
          <span style="width:28px;height:28px;display:inline-flex;align-items:center;justify-content:center;border-radius:10px;background:rgba(34,197,94,0.18);color:#bbf7d0;font-weight:800;">✓</span>
          <div>
            <div style="color:#fff;font-weight:650;">Informasi mudah dipahami</div>
            <div style="color:rgba(255,255,255,0.78);font-size:13px;line-height:1.5;margin-top:2px;">
              Bahasa sederhana, struktur rapi, tidak membingungkan.
            </div>
          </div>
        </li>

        <li style="display:flex;gap:10px;align-items:flex-start;background:rgba(255,255,255,0.06);border:1px solid rgba(255,255,255,0.10);padding:12px 12px;border-radius:12px;">
          <span style="width:28px;height:28px;display:inline-flex;align-items:center;justify-content:center;border-radius:10px;background:rgba(59,130,246,0.18);color:#bfdbfe;font-weight:800;">✓</span>
          <div>
            <div style="color:#fff;font-weight:650;">Alur yang manusiawi</div>
            <div style="color:rgba(255,255,255,0.78);font-size:13px;line-height:1.5;margin-top:2px;">
              Tidak memaksa, tetap membantu pengguna sampai selesai.
            </div>
          </div>
        </li>

        <li style="display:flex;gap:10px;align-items:flex-start;background:rgba(255,255,255,0.06);border:1px solid rgba(255,255,255,0.10);padding:12px 12px;border-radius:12px;">
          <span style="width:28px;height:28px;display:inline-flex;align-items:center;justify-content:center;border-radius:10px;background:rgba(245,158,11,0.20);color:#fde68a;font-weight:800;">✓</span>
          <div>
            <div style="color:#fff;font-weight:650;">Lebih rapi & konsisten</div>
            <div style="color:rgba(255,255,255,0.78);font-size:13px;line-height:1.5;margin-top:2px;">
              Tampilan seragam dan mudah dikembangkan.
            </div>
          </div>
        </li>
      </ul>

      <div style="margin-top:18px;display:flex;gap:10px;flex-wrap:wrap;">
        <div style="flex:1;min-width:120px;background:rgba(255,255,255,0.06);border:1px solid rgba(255,255,255,0.10);border-radius:14px;padding:12px 14px;">
          <div style="color:rgba(255,255,255,0.75);font-size:12px;">Respon</div>
          <div style="color:#fff;font-size:18px;font-weight:800;margin-top:2px;">Cepat</div>
        </div>
        <div style="flex:1;min-width:120px;background:rgba(255,255,255,0.06);border:1px solid rgba(255,255,255,0.10);border-radius:14px;padding:12px 14px;">
          <div style="color:rgba(255,255,255,0.75);font-size:12px;">Proses</div>
          <div style="color:#fff;font-size:18px;font-weight:800;margin-top:2px;">Rapi</div>
        </div>
        <div style="flex:1;min-width:120px;background:rgba(255,255,255,0.06);border:1px solid rgba(255,255,255,0.10);border-radius:14px;padding:12px 14px;">
          <div style="color:rgba(255,255,255,0.75);font-size:12px;">Fokus</div>
          <div style="color:#fff;font-size:18px;font-weight:800;margin-top:2px;">User</div>
        </div>
      </div>
    </div>
  </div>

  <!-- Mobile fallback (optional, but harmless) -->
  <style>
    @media (max-width: 860px){
      section[style*="max-width:1100px"] > div { grid-template-columns:1fr !important; }
    }
  </style>
</section>


   <section id="team" class="section-container bg-soft no-bottom-padding">
    <div class="section-header">
        <span class="pre-title">Dibalik Layar</span>
        <h2>Our Team</h2>
        <div class="divider"></div>
    </div>

    <div class="team-grid">
        
        <div class="team-card">
            <div class="member-img">
                <img src="assets/foto_anggota1.jpg" alt="Nama 1">
            </div>
            <h3>Teuku Al Hakim</h3>
            <span class="nim-badge">1122093000105</span>
            <div class="team-divider"></div>
            <div class="team-social"><div class="social-dot"></div><div class="social-dot"></div><div class="social-dot"></div></div>
        </div>

        <div class="team-card">
            <div class="member-img">
                <img src="assets/foto_anggota2.jpg" alt="Nama 2">
            </div>
            <h3>Rayhan fayad</h3>
            <span class="nim-badge">11220930000107</span>
            <div class="team-divider"></div>
            <div class="team-social"><div class="social-dot"></div><div class="social-dot"></div><div class="social-dot"></div></div>
        </div>

        <div class="team-card">
            <div class="member-img">
                <img src="assets/foto_anggota3.jpg" alt="Nama 3">
            </div>
            <h3>Duhan Abdul Hannan</h3>
            <span class="nim-badge">11220930000080</span>
            <div class="team-divider"></div>
            <div class="team-social"><div class="social-dot"></div><div class="social-dot"></div><div class="social-dot"></div></div>
        </div>

        <div class="team-card">
            <div class="member-img">
                <img src="assets/foto_anggota4.jpg" alt="Nama 4">
            </div>
            <h3>Sultan tedja permana</h3>
            <span class="nim-badge">11220930000022</span>
            <div class="team-divider"></div>
            <div class="team-social"><div class="social-dot"></div><div class="social-dot"></div><div class="social-dot"></div></div>
        </div>

        <div class="team-card">
            <div class="member-img">
                <img src="assets/foto_anggota5.jpg" alt="Nama 5">
            </div>
            <h3>Muhammad Mahendra </h3>
            <span class="nim-badge">11220930000014</span>
            <div class="team-divider"></div>
            <div class="team-social"><div class="social-dot"></div><div class="social-dot"></div><div class="social-dot"></div></div>
        </div>

    </div>
</section>

<script src="peta/control.layers.js"></script>
<script>
    var map;

    function initHeroSlider() {
        const slides = document.querySelectorAll('.slide');
        let current = 0;
        if(slides.length > 0) {
            setInterval(() => {
                slides[current].classList.remove('active');
                current = (current + 1) % slides.length;
                slides[current].classList.add('active');
            }, 5000); 
        }
    }

    document.addEventListener("DOMContentLoaded", function() {
        initHeroSlider();

        if (history.scrollRestoration) {
            history.scrollRestoration = 'manual';
        }
        window.scrollTo(0, 0);
        
        // 1. Inisialisasi Peta
        map = L.map('map').setView([-6.4025, 106.7946], 13);

        // 2. Definisi Basemaps
        var osm = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        var googleSatellite = L.tileLayer('https://mt1.google.com/vt/lyrs=y&x={x}&y={y}&z={z}');
        var googleStreets = L.tileLayer('https://mt1.google.com/vt/lyrs=m&x={x}&y={y}&z={z}');
        var esriWorldImagery = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}');

        var baseMaps = {
            "OpenStreetMap": osm,
            "Google Satellite": googleSatellite,
            "Google Streets": googleStreets,
            "Esri World Imagery": esriWorldImagery
        };

        var overlayMaps = {
            "Wilayah Cipayung": areaCipayung,
            "Jaringan Jalan": jalanCipayung,
            "Titik Kuliner": kulinerCipayung
        };
        
        L.control.layers(baseMaps, overlayMaps, {collapsed: true}).addTo(map);

        areaCipayung.addTo(map);
        kulinerCipayung.addTo(map);

        if (typeof initMiniMap === "function") initMiniMap(map);
        if (typeof initCoordinates === "function") initCoordinates(map);
        if (typeof initLegend === "function") initLegend(map);
        if (typeof addResetViewControl === "function") addResetViewControl(map);

        setTimeout(function(){ map.invalidateSize(); }, 500);
    });

    function showKuliner(categoryType) {
        const display = document.getElementById('kuliner-display');
        display.innerHTML = '<div style="grid-column: 1/-1; text-align:center;">Memproses data...</div>';

        const listData = katalogKuliner[categoryType];

        if (listData && listData.length > 0) {
            let content = '';
            listData.forEach(function(item) {
                const props = item.properties;
                const geom = item.geometry.coordinates;

                content += `
                    <div class="item-card">
                        <img src="assets/${props.foto}" 
                             alt="${props.nama}"
                             onclick="focusMap(${geom[1]}, ${geom[0]}, '${props.nama}')" 
                             style="cursor:pointer; width:100%; height:200px; object-fit:cover;">
                        <div class="item-info">
                            <h4>${props.nama}</h4>
                            <p>${props.alamat}</p>
                            <span style="font-size: 11px; color: #a8bfa1; font-weight: bold;">
                                Status Halal: ${props.halal}
                            </span>
                        </div>
                    </div>`;
            });
            display.innerHTML = content;
        } else {
            display.innerHTML = `<div style="grid-column: 1/-1; text-align:center;">Data tidak ditemukan untuk kategori: ${categoryType}</div>`;
        }
        display.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }

    function focusMap(lat, lng, name) {
        map.flyTo([lat, lng], 18, { animate: true, duration: 1.5 });
        document.getElementById('map-section').scrollIntoView({ behavior: 'smooth' });
        kulinerCipayung.eachLayer(function(layer) {
            if (layer.getLatLng().lat === lat && layer.getLatLng().lng === lng) {
                layer.openPopup();
            }
        });
    }
</script>

<?php include "layout/footer.php"; ?>