// Membuat peta
const map = L.map('map').setView([-7.8, 110.37], 10);

// Basemap OpenStreetMap
const osm = L.tileLayer(
    'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',
    {
        attribution: '&copy; OpenStreetMap contributors'
    }
).addTo(map);

// Layer WMS GeoServer (opsional, tidak dicentang otomatis agar marker tidak dobel)
const layerWMS = L.tileLayer.wms(
    'http://localhost:8080/geoserver/evcharge_diy/wms',
    {
        layers: 'evcharge_diy:vw_spklu_diy',
        format: 'image/png',
        transparent: true,
        version: '1.1.1'
    }
);

// Grup marker interaktif
const layerSPKLU = L.layerGroup().addTo(map);

// Kontrol layer
const baseMaps = {
    "OpenStreetMap": osm
};

const overlayMaps = {
    "SPKLU Interaktif": layerSPKLU,
    "SPKLU WMS GeoServer": layerWMS
};

L.control.layers(baseMaps, overlayMaps).addTo(map);

// Kontrol fullscreen
map.addControl(new L.Control.FullScreen());

// Menentukan warna berdasarkan daya maksimum
function warnaMarker(daya) {
    if (daya <= 22) {
        return '#4A90E2';
    } else if (daya <= 60) {
        return '#27AE60';
    } else if (daya <= 120) {
        return '#F2C94C';
    } else {
        return '#E65353';
    }
}

// Mengamankan teks popup
function escapeHTML(teks) {
    return String(teks ?? '-').replace(/[&<>"']/g, function (karakter) {
        return {
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        }[karakter];
    });
}

// Membuat isi popup sesuai class di style.css
function buatPopup(props) {
    return `
        <div class="spklu-popup">
            <h6>${escapeHTML(props.nama_spklu)}</h6>
            <p><b>Alamat:</b> ${escapeHTML(props.alamat)}</p>
            <p><b>Kabupaten/Kota:</b> ${escapeHTML(props.kabupaten_kota)}</p>
            <p><b>Operator:</b> ${escapeHTML(props.operator)}</p>
            <p><b>Daya Maksimum:</b> ${escapeHTML(props.daya_maks_kw)} kW</p>
            <p><b>Jenis Arus:</b> ${escapeHTML(props.jenis_arus)}</p>
            <p><b>Konektor:</b> ${escapeHTML(props.konektor)}</p>
            <p><b>Akses:</b> ${escapeHTML(props.akses)}</p>
        </div>
    `;
}

// Menggambar satu marker interaktif
function tambahMarker(lat, lng, props) {
    const daya = Number(props.daya_maks_kw);

    const marker = L.circleMarker([lat, lng], {
        radius: 7,
        color: '#ffffff',
        weight: 1.5,
        fillColor: warnaMarker(daya),
        fillOpacity: 0.95
    });

    // Efek hover
    marker.on('mouseover', function () {
        this.setStyle({
            radius: 10,
            weight: 2.5
        });
    });

    marker.on('mouseout', function () {
        this.setStyle({
            radius: 7,
            weight: 1.5
        });
    });

    marker.bindPopup(buatPopup(props));
    marker.addTo(layerSPKLU);

    return [lat, lng];
}

// 1. Ambil data utama dari GeoServer WFS (GeoJSON)
const wfsUrl = 'http://localhost:8080/geoserver/evcharge_diy/ows'
    + '?service=WFS&version=1.0.0&request=GetFeature'
    + '&typeName=evcharge_diy:vw_spklu_diy'
    + '&outputFormat=application/json';

fetch(wfsUrl)
    .then(response => {
        if (!response.ok) {
            throw new Error('Gagal mengambil WFS GeoServer');
        }
        return response.json();
    })
    .then(geojson => {
        const posisi = [];

        L.geoJSON(geojson, {
            pointToLayer: function (feature, latlng) {
                const props = feature.properties || {};
                posisi.push(tambahMarker(latlng.lat, latlng.lng, props));
            }
        });

        if (posisi.length > 0) {
            map.fitBounds(posisi, { padding: [30, 30] });
        }
    })
    .catch(() => {
        // Fallback otomatis ke data MySQL jika WFS GeoServer mati / terkena CORS
        const posisi = [];

        dataSPKLU.forEach(function (spklu) {
            const lat = Number(spklu.latitude);
            const lng = Number(spklu.longitude);

            if (!Number.isFinite(lat) || !Number.isFinite(lng)) return;
            posisi.push(tambahMarker(lat, lng, spklu));
        });

        if (posisi.length > 0) {
            map.fitBounds(posisi, { padding: [30, 30] });
        }
    });

// Legenda daya maksimum pengisian
const legend = L.control({ position: 'bottomright' });

legend.onAdd = function () {
    const div = L.DomUtil.create('div', 'map-legend');

    div.innerHTML = `
        <strong>Daya Maksimum Pengisian</strong>
        <div><span class="legend-dot" style="background:#4A90E2;"></span>≤22 kW</div>
        <div><span class="legend-dot" style="background:#27AE60;"></span>&gt;22–60 kW</div>
        <div><span class="legend-dot" style="background:#F2C94C;"></span>&gt;60–120 kW</div>
        <div><span class="legend-dot" style="background:#E65353;"></span>&gt;120 kW</div>
    `;

    return div;
};

legend.addTo(map);