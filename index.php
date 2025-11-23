<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <!-- Leaflet CSS -->
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.7.1/dist/leaflet.css">

  <title>Peta Kabupaten Sleman</title>

  <style>
    html, body {
      height: 100%;
      margin: 0;
      padding: 0;
    }
    #map {
      width: 100%;
      height: 100%;
    }

    /* ================================
       LEGEND STYLE (Seperti contoh UGM)
       ================================ */
    .legend-box {
      background: white;
      padding: 10px;
      border-radius: 5px;
      border: 1px solid #aaa;
      font-size: 13px;
      line-height: 16px;
      box-shadow: 0 0 6px rgba(0,0,0,0.25);
      max-height: 320px;
      overflow-y: auto;
    }
    .legend-title {
      font-weight: bold;
      margin-bottom: 6px;
      font-size: 14px;
    }
    .legend-item {
      display: flex;
      align-items: center;
      margin-bottom: 4px;
    }
    .legend-color {
      width: 14px;
      height: 14px;
      margin-right: 6px;
      border: 1px solid #333;
    }

    /* Agar tidak nutup zoom control */
    .leaflet-bottom.leaflet-left {
      margin-left: 12px;
      margin-bottom: 12px;
    }
  </style>
</head>

<body>

<div id="map"></div>

<!-- Leaflet JS -->
<script src="https://unpkg.com/leaflet@1.7.1/dist/leaflet.js"></script>

<script>
  // ===============================
  // MAP
  // ===============================
  var map = L.map("map").setView([-7.732521, 110.402376], 11);

  var osm = L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", {
    maxZoom: 19
  }).addTo(map);

  // ===============================
  // GeoServer WMS URL
  // ===============================
  var urlWMS = "http://localhost:8080/geoserver/wms";

  // ===============================
  // WMS Layers
  // ===============================
  var wmsAdminDesa = L.tileLayer.wms(urlWMS, {
    layers: "pgw10:ADMINISTRASIDESA_AR_25K_1",
    format: "image/png",
    transparent: true
  }).addTo(map);

  var wmsJalan = L.tileLayer.wms(urlWMS, {
    layers: "pgw10:JALAN_LN_25K",
    format: "image/png",
    transparent: true
  }).addTo(map);

  var wmsPenduduk = L.tileLayer.wms(urlWMS, {
    layers: "pgw10:SQL_BL",
    format: "image/png",
    transparent: true
  }).addTo(map);

  // ===============================
  // LAYER CONTROL
  // ===============================
  L.control.layers(
    { "OpenStreetMap": osm },
    {
      "Batas Administrasi Desa": wmsAdminDesa,
      "Jalan": wmsJalan,
      "Penduduk": wmsPenduduk
    }
  ).addTo(map);

  // ===============================
  // CUSTOM LEGEND (SEPERTI UGM)
  // ===============================
  var legend = L.control({ position: "bottomleft" });

  legend.onAdd = function () {
    var div = L.DomUtil.create("div", "legend-box");
    div.innerHTML = "<div class='legend-title'>Kecamatan</div>";

    var items = [
      { name: "Berbah", color: "#a52a2a" },
      { name: "Cangkringan", color: "#ff6666" },
      { name: "Depok", color: "#0066cc" },
      { name: "Gamping", color: "#33ccff" },
      { name: "Godean", color: "#669900" },
      { name: "Kalasan", color: "#ffcc66" },
      { name: "Minggir", color: "#99cc33" },
      { name: "Mlati", color: "#339933" },
      { name: "Moyudan", color: "#cc0099" },
      { name: "Ngaglik", color: "#ff5050" },
      { name: "Ngemplak", color: "#3366ff" },
      { name: "Pakem", color: "#00cc99" },
      { name: "Prambanan", color: "#ff9933" },
      { name: "Seyegan", color: "#9933cc" },
      { name: "Sleman", color: "#009933" },
      { name: "Tempel", color: "#996600" },
      { name: "Turi", color: "#66cc00" }
    ];

    items.forEach(function (item) {
      div.innerHTML +=
        "<div class='legend-item'>" +
        "<div class='legend-color' style='background:" + item.color + ";'></div>" +
        item.name +
        "</div>";
    });

    return div;
  };

  legend.addTo(map);
</script>

</body>
</html>