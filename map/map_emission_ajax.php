<?php

include_once(__DIR__ . "/postgis_geojson.php");
// utilisez cela pour debeugger:
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

?>
<!-- Swiper CSS et JS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

<!--Plugins pour la carte (dont leaflet.groupedlayercontrol dans index.php-->

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.3/dist/leaflet.css"
     integrity="sha256-kLaT2GOSpHechhsozzB+flnD+zUyjE2LlfWPgU04xyI="
     crossorigin=""/>
<script src="https://unpkg.com/leaflet@1.9.3/dist/leaflet.js"
     integrity="sha256-WBkoXOwTeyKclOHuWtc+i2uENFpDZ9YPdf5Hf+D7ewM="
     crossorigin=""></script>

<!--Plugins pour le menu-->
<script src='https://api.mapbox.com/mapbox.js/plugins/leaflet-fullscreen/v1.0.1/Leaflet.fullscreen.min.js'></script>
<link href='https://api.mapbox.com/mapbox.js/plugins/leaflet-fullscreen/v1.0.1/leaflet.fullscreen.css' rel='stylesheet' />


<!--Plugins pour la geolocalisation-->
<script src='https://api.mapbox.com/mapbox.js/plugins/leaflet-locatecontrol/v0.43.0/L.Control.Locate.min.js'></script>
<link href='https://api.mapbox.com/mapbox.js/plugins/leaflet-locatecontrol/v0.43.0/L.Control.Locate.mapbox.css' rel='stylesheet' />
<link href='https://api.mapbox.com/mapbox.js/plugins/leaflet-locatecontrol/v0.43.0/css/font-awesome.min.css' rel='stylesheet' />

<!-- Inclure le CSS du plugin Leaflet Search -->
<link rel="stylesheet" href="./map/searchtool/leaflet-search.css">
<script src="./map/searchtool/leaflet-search.src.js"></script>

<!-- CSS pour les fond de carte https://openfreemap.org/ -->
<script src="https://unpkg.com/maplibre-gl@5/dist/maplibre-gl.js"></script>
<link href="https://unpkg.com/maplibre-gl@5/dist/maplibre-gl.css" rel="stylesheet" />

<!-- Maplibre GL Leaflet  -->
<script src="https://unpkg.com/@maplibre/maplibre-gl-leaflet/leaflet-maplibre-gl.js"></script>

<style>
  html, body { 
      height: 100%; /* Important pour que les unit�s vh/svh fonctionnent bien */
      margin: 0;
      padding: 0;
      overflow: hidden; /* Emp�che le scroll de la page enti�re */
  }
  
  #emimapajax {
      width: 100%;
      /* Hauteur de la fen�tre visible (avec barres du navigateur) moins la hauteur de la navbar */
      height: calc(100svh - 91px); 
      /* Fallback pour les navigateurs qui ne supportent pas svh */
      height: calc(100vh - 91px); 
  }

  .leaflet-control-locate a {
      padding: 0 0 0 0;
  }
  .google-maps-icon {
      width: 28px;
      height: 28px;
      vertical-align: text-bottom;
      margin-left: 5px;
  }

  /* Styles modernes pour les popups */
  .leaflet-popup-content-wrapper {
      border-radius: 12px;
      box-shadow: 0 8px 24px rgba(0,0,0,0.12);
      backdrop-filter: blur(8px);
      background: rgba(255,255,255,0.95);
  }

  .leaflet-popup-content {
      margin: 16px;
  }

  .leaflet-popup-content h4 {
      font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
      margin: 0 0 8px 0;  
      font-size: 18px;
      font-weight: 600;
      display: flex;
      align-items: center;
      justify-content: space-between;
  }

  .leaflet-popup-content img:not(.google-maps-icon) {
      border-radius: 8px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
      transition: transform 0.2s ease;
      max-height: 200px;  
      object-fit: cover;  
      width: auto;        
  }

  .popup-images img {
      max-width: 100%;   
      height: auto;      
  }

  /* Boutons modernes */
  .btn {
      border-radius: 8px;
      border: none;
      padding: 8px 16px;  
      font-weight: 500;
      transition: all 0.2s ease;
      margin: 4px;
      cursor: pointer;
      display: inline-flex;  
      align-items: center;   
      justify-content: center; 
      line-height: 1.2;      
      min-height: 36px;      
  }

  .btn:active {
      transform: translateY(1px);
      box-shadow: none;
  }

  /* Contrôles de carte : un seul système */
  .leaflet-top.leaflet-right .leaflet-control {
      margin: 0 10px 6px 0 !important;
      background: #fff;
      border: 1px solid rgba(25,45,59,.12) !important;
      border-radius: 10px !important;
      box-shadow: 0 4px 12px rgba(0,0,0,.10) !important;
      color: #192d3b;
      box-sizing: border-box !important;
  }

  .leaflet-top.leaflet-right .leaflet-control:first-child {
      margin-top: 10px !important;
  }

  .leaflet-control-zoom.leaflet-bar {
      width: 36px !important;
  }

  .leaflet-control-zoom a,
  .leaflet-touch .leaflet-control-zoom a {
      width: 34px !important;
      height: 36px !important;
      line-height: 36px !important;
      padding: 0 !important;
      border: 0 !important;
      border-radius: 0 !important;
      background: #fff !important;
      color: #192d3b !important;
      font-size: 18px !important;
  }

  .leaflet-control-zoom-in {
      border-radius: 9px 9px 0 0 !important;
      border-bottom: 1px solid rgba(25,45,59,.10) !important;
  }

  .leaflet-control-zoom-out {
      border-radius: 0 0 9px 9px !important;
  }

  .leaflet-control-locate {
      width: 36px !important;
      height: 36px !important;
  }

  .leaflet-control-locate a,
  .leaflet-touch .leaflet-control-locate a {
      width: 34px !important;
      height: 34px !important;
      padding: 0 !important;
      border: 0 !important;
      border-radius: 10px !important;
      background: #fff !important;
      color: #192d3b !important;
      display: flex !important;
      align-items: center;
      justify-content: center;
  }

  .leaflet-control-locate a .fa-map-marker {
      font-size: 16px !important;
  }

  .leaflet-control-locate a .fa-map-marker::before {
      content: "\f05b";
  }

  .leaflet-control-layers {
      background: #fff !important;
  }

  .leaflet-control-layers:not(.leaflet-control-layers-expanded) {
      width: 36px !important;
      height: 36px !important;
  }

  .leaflet-control-layers-toggle,
  .leaflet-touch .leaflet-control-layers-toggle {
      width: 34px !important;
      height: 34px !important;
      padding: 0 !important;
      background-image: none !important;
      display: flex !important;
      align-items: center;
      justify-content: center;
      font-family: FontAwesome, sans-serif !important;
      font-size: 16px !important;
      color: #192d3b !important;
  }

  .leaflet-control-layers-toggle::before {
      content: "\f24d";
  }

  .leaflet-control-layers-expanded {
      width: auto !important;
      height: auto !important;
      padding: 8px 10px !important;
      color: #192d3b !important;
      font: 13px 'Nunito', Arial, sans-serif !important;
  }

  .leaflet-control-layers-expanded .leaflet-control-layers-toggle {
      display: none !important;
  }

  .leaflet-control-layers-expanded .leaflet-control-layers-list {
      margin: 0 !important;
  }

  .leaflet-control-layers-expanded label {
      display: block;
      margin: 4px 0 !important;
  }

  .leaflet-control-layers-expanded input {
      accent-color: #ffa518;
      margin-right: 6px;
  }

  .leaflet-control-zoom a:hover,
  .leaflet-control-locate a:hover,
  .leaflet-control-layers-toggle:hover,
  .leaflet-control-search .search-button:hover {
      background: #f2f5f7 !important;
  }

  .leaflet-control-zoom a:focus-visible,
  .leaflet-control-locate a:focus-visible,
  .leaflet-control-layers-toggle:focus-visible,
  .leaflet-control-search .search-button:focus-visible {
      outline: 2px solid #ffa518 !important;
      outline-offset: -2px;
  }

  /* Informations dans le popup */
  .info-line {
      display: flex;
      align-items: center;
      margin: 2px 0;  
      color: #666;
      font-size: 13px;  
      padding: 2px 0;   
  }

  .section-divider {
      height: 1px;
      background: linear-gradient(to right, transparent, #e0e0e0, transparent);
      margin: 8px 0;  
  }

  .button-group {
      display: flex;
      gap: 6px;      
      margin-top: 8px;  
  }

  .popup-images {
    position: relative;
    height: 200px;
    margin: 8px 0;
    border-radius: 12px;
    overflow: hidden;
    }

    .swiper {
        width: 100%;
        height: 100%;
    }

    .swiper-slide {
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative; /* Important ! */
    }

    .swiper-slide img {
        width: 100%;
        height: 200px;
        object-fit: cover;
        border-radius: 12px;
    }

    .swiper-pagination {
        position: absolute;
        bottom: 8px !important;
    }

    .swiper-pagination-bullet {
        background: white;
        opacity: 0.6;
    }

    .swiper-pagination-bullet-active {
        background: white;
        opacity: 1;
    }

    .swiper-button-next, .swiper-button-prev {
        color: white;
        background: rgba(0, 0, 0, 0.3);
        width: 32px;
        height: 32px;
        border-radius: 50%;
    }

    .swiper-button-next:hover, .swiper-button-prev:hover {
        background: rgba(0, 0, 0, 0.5);
    }

    .swiper-button-next::after, .swiper-button-prev::after {
        font-size: 16px;
    }

    .single-image .swiper-button-next,
    .single-image .swiper-button-prev,
    .single-image .swiper-pagination {
        display: none;
    }

  /* Recherche : même surface, même hauteur */
  .leaflet-control-search {
      clear: both;
      z-index: 1000;
      width: 36px !important;
      height: 36px !important;
      min-width: 0 !important;
      padding: 0 !important;
      background: #fff !important;
      border: 1px solid rgba(25,45,59,.12) !important;
      border-radius: 10px !important;
      box-shadow: 0 4px 12px rgba(0,0,0,.10) !important;
      overflow: visible !important;
  }

  .leaflet-control-search .search-button {
      width: 34px !important;
      height: 34px !important;
      margin: 0 !important;
      padding: 0 !important;
      border: 0 !important;
      border-radius: 10px !important;
      background: #fff !important;
      display: flex !important;
      align-items: center;
      justify-content: center;
      font-family: FontAwesome, sans-serif !important;
      font-size: 15px !important;
      color: #192d3b !important;
  }

  .leaflet-control-search .search-button::before {
      content: "\f002";
  }

  .leaflet-control-search.search-exp {
      width: auto !important;
      height: 36px !important;
      display: flex !important;
      align-items: center;
      background: #fff !important;
      border: 1px solid rgba(25,45,59,.12) !important;
      border-radius: 10px !important;
  }

  .leaflet-control-search.search-exp .search-button {
      order: -1;
      border-radius: 9px 0 0 9px !important;
      border-right: 1px solid rgba(25,45,59,.10) !important;
  }

  .leaflet-control-search .search-input {
      width: 140px !important;
      height: 34px !important;
      margin: 0 4px 0 0 !important;
      padding: 0 8px !important;
      border: 0 !important;
      border-radius: 0 9px 9px 0 !important;
      background: #fff !important;
      color: #192d3b !important;
      font: 13px 'Nunito', Arial, sans-serif !important;
  }

  .leaflet-control-search .search-tooltip {
      top: calc(100% + 6px) !important;
      left: 0 !important;
      width: 100% !important;
      min-width: 180px !important;
      max-height: 260px !important;
      margin: 0 !important;
      padding: 4px !important;
      background: #fff !important;
      border: 1px solid rgba(25,45,59,.12) !important;
      border-radius: 10px !important;
      box-shadow: 0 6px 18px rgba(0,0,0,.18) !important;
      color: #192d3b !important;
      font: 13px 'Nunito', Arial, sans-serif !important;
  }

  .leaflet-control-search .search-tip {
      padding: 7px 8px !important;
      border: 0 !important;
      border-radius: 6px !important;
      background: #fff !important;
      color: #192d3b !important;
      font: 13px 'Nunito', Arial, sans-serif !important;
      cursor: pointer;
  }

  .leaflet-control-search .search-tip:hover,
  .leaflet-control-search .search-tip-select {
      background: #f2f5f7 !important;
  }

  .leaflet-control-search .search-alert {
      position: absolute;
      top: calc(100% + 6px);
      left: 0;
      margin: 0;
      padding: 6px 8px;
      background: #fff;
      border: 1px solid rgba(226,98,14,.4);
      border-radius: 8px;
      color: #c94f0a;
      font: 12px 'Nunito', Arial, sans-serif;
      box-shadow: 0 4px 12px rgba(0,0,0,.12);
  }

  .leaflet-control-search .search-cancel {
      right: 6px !important;
      top: 50% !important;
      margin: 0 !important;
      transform: translateY(-50%);
      width: 22px !important;
      height: 22px !important;
      background: none !important;
      color: #192d3b !important;
      font-size: 16px !important;
      line-height: 22px !important;
      text-align: center;
      z-index: 1002;
  }

  .leaflet-control-search .search-cancel span {
      display: block !important;
      color: #192d3b !important;
      font-size: 16px;
      line-height: 22px;
  }

  .achievement-toast {
    position: fixed;
    bottom: 20px;
    right: -350px;
    width: 300px;
    background: rgba(211, 230, 233, 0.95);
    border-radius: 10px;
    padding: 15px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    transition: right 0.3s ease-in-out;
    z-index: 9999;
    color: #2c2c2c;
}

.achievement-toast.show {
    right: 20px;
}

.achievement-content {
    display: flex;
    align-items: flex-start;
    gap: 15px;
}

.achievement-icon {
    font-size: 2em;
}

.achievement-text h4 {
    margin: 0 0 5px 0;
    color: #2c2c2c;
}

.achievement-toast {
    cursor: pointer;
    transition: box-shadow 0.2s;
}
.achievement-toast:hover {
    box-shadow: 0 6px 20px rgba(0,0,0,0.25);
    background: #f8f8f8;
}


.upload-slide {
    background: #f5f5f5;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
}

.upload-container {
    text-align: center;
    padding: 20px;
}

.upload-container i {
    font-size: 40px;
    color: #666;
    margin-bottom: 10px;
}

.upload-container:hover {
    color: #007bff;
}

.image-caption {
    position: absolute;
    bottom: 0;
    left: 0;
    width: 100%;
    font-size: 0.8em;
    padding: 5px;
    background-color: rgba(0,0,0,0.5); /* Fond semi-transparent */
    color: white; /* Texte clair */
    text-align: right;
}

.image-date {
    color: #eee;
    display: block;
    padding-right: 10px;
}

.image-credit {
    color: #ddd;
    font-style: italic;
    display: block;
    padding-right: 10px;
}


/* Reviens � ce CSS pour l'�chelle */
.leaflet-control-scale {
    background: none !important;
    border: none !important;
    box-shadow: 0 1px 3px rgba(0,0,0,0.2) !important;
    padding: 0 !important;
    border-radius: 0 !important;
}

.leaflet-control-scale-line {
    background: none !important;
    border: 2px solid #333 !important;
    border-top: none !important;
    border-radius: 0 !important;
    color: #333 !important;
    font-size: 11px !important;
    font-weight: 500 !important;
    line-height: 1.1 !important;
    padding: 2px 4px 1px !important;
    margin-bottom: 2px !important;
}

/* --- Popup invader : identité du site (Tiny5, chrome sombre, orange) --- */
.leaflet-popup-content-wrapper {
    background: #192d3b;
    color: #e8eef3;
    border: 1px solid rgba(255,255,255,.08);
    border-radius: 12px;
    box-shadow: 0 12px 32px rgba(0,0,0,.35);
    backdrop-filter: none;
}

.leaflet-popup-content {
    margin: 0;
    line-height: 1.4;
}

.leaflet-popup-tip {
    background: #192d3b;
}

.invader-popup {
    padding: 14px;
    font-family: 'Nunito', Arial, sans-serif;
}

.invader-popup__head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    margin: 0 0 12px;
}

.invader-popup__tools {
    flex: none;
    display: flex;
    align-items: center;
    gap: 6px;
}

.invader-popup .invader-popup__name {
    margin: 0;
    color: #fff;
    font-family: 'Tiny5', Arial, sans-serif;
    font-size: 24px;
    font-weight: 400;
    letter-spacing: .5px;
    min-width: 0;
    overflow-wrap: anywhere;
}

.invader-popup__tool {
    flex: none;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 36px;
    height: 36px;
    border: 1px solid transparent;
    border-radius: 8px;
    background: rgba(255,255,255,.08);
    color: #cfd8e0;
    cursor: pointer;
}

.invader-popup__tool:hover,
.invader-popup__tool:focus-visible {
    background: rgba(255,255,255,.16);
    color: #fff;
}

.invader-popup__tool:focus-visible {
    outline: 2px solid #ffa518;
    outline-offset: 2px;
}

.invader-popup__close:hover,
.invader-popup__close:focus-visible {
    background: rgba(226,98,14,.28);
    color: #fff;
}

.invader-popup__close i {
    font-size: 16px;
}

.invader-popup .google-maps-icon {
    width: 22px;
    height: 22px;
    margin: 0;
}

.invader-popup .popup-images {
    height: 190px;
    margin: 0 0 12px;
    border-radius: 8px;
    background: #0f1a22;
}

/* Photos en cours de chargement : même hauteur pour éviter le saut du popup. */
.invader-popup .popup-images--loading {
    display: flex;
    align-items: center;
    justify-content: center;
    color: #6d7f8c;
}
.invader-popup .popup-images--loading i { font-size: 22px; }

.invader-popup .swiper,
.invader-popup .swiper-slide {
    height: 100%;
}

.invader-popup .swiper-slide img {
    width: 100%;
    height: 190px;
    border-radius: 0;
    box-shadow: none;
    object-fit: cover;
}

/* Le gros plan officiel est une mosaïque 100x100 : on l'affiche entier et net. */
.invader-popup .swiper-slide img.is-grosplan {
    object-fit: contain;
    image-rendering: pixelated;
    background: #0f1a22;
}

.invader-popup .image-caption {
    position: absolute;
    left: 0;
    right: 0;
    bottom: 0;
    box-sizing: border-box;
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    gap: 8px;
    padding: 20px 10px 8px;
    background: linear-gradient(to top, rgba(8,15,20,.85), rgba(8,15,20,0));
    color: #e9eef2;
    font-size: 11px;
    text-align: left;
}

.invader-popup .image-date,
.invader-popup .image-credit {
    display: block;
    padding: 0;
    color: #dbe5eb;
    font-style: normal;
}

.invader-popup .image-date {
    flex: none;
    white-space: nowrap;
}

/* Les logins longs (emails) débordaient à droite de la photo. */
.invader-popup .image-credit {
    min-width: 0;
    overflow-wrap: anywhere;
    text-align: right;
}

.invader-popup .swiper-pagination {
    top: auto !important;
    bottom: 26px !important;
}

.invader-popup .swiper-pagination-bullet {
    background: #fff;
    opacity: .55;
}

.invader-popup .swiper-pagination-bullet-active {
    opacity: 1;
}

.invader-popup .swiper-button-next,
.invader-popup .swiper-button-prev {
    width: 30px;
    height: 30px;
    border-radius: 50%;
    background: rgba(8,15,20,.45);
    color: #fff;
}

.invader-popup .swiper-button-next::after,
.invader-popup .swiper-button-prev::after {
    font-size: 14px;
}

.invader-popup .info-section {
    display: grid;
    gap: 6px;
    margin: 0 0 14px;
}

.invader-popup .info-line {
    display: flex;
    align-items: center;
    gap: 8px;
    margin: 0;
    padding: 0;
    color: #b9c6d0;
    font-size: 13px;
}

.invader-popup .info-line i {
    flex: none;
    width: 16px;
    color: #ffa518;
    text-align: center;
}

.invader-popup .info-value {
    margin-left: auto;
    color: #fff;
    font-weight: 700;
    text-align: right;
    overflow-wrap: anywhere;
}

.invader-popup .section-divider {
    height: 1px;
    margin: 0 0 12px;
    background: rgba(255,255,255,.10);
}

.invader-actions {
    display: flex;
    align-items: stretch;
    gap: 8px;
}

.invader-action {
    flex: 1 1 auto;
    min-height: 44px;
    padding: 10px 12px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    border: 1px solid transparent;
    border-radius: 8px;
    cursor: pointer;
    font-family: 'Nunito', Arial, sans-serif;
    font-size: 13px;
    font-weight: 700;
    transition: background-color .15s, border-color .15s, color .15s;
}

.invader-action:focus-visible {
    outline: 2px solid #ffa518;
    outline-offset: 2px;
}

.invader-action--primary {
    background: #1f9d55;
    color: #fff;
    font-size: 14px;
}

.invader-action--primary:hover {
    background: #25b562;
}

.invader-action--neutral {
    background: transparent;
    color: #dbe5eb;
    border-color: rgba(255,255,255,.25);
}

.invader-action--neutral:hover {
    border-color: #fff;
    color: #fff;
}

.invader-action--danger {
    flex: 0 0 auto;
    min-height: 44px;
    padding: 0 12px;
    background: transparent;
    color: #ff9a6b;
    border-color: rgba(255,154,107,.40);
    font-size: 13px;
    font-weight: 600;
}

.invader-action--danger:hover {
    background: rgba(226,98,14,.18);
    border-color: #ff9a6b;
}

.invader-popup .upload-slide {
    background: #12232e;
}

.invader-popup .upload-container {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 4px;
    width: 100%;
    height: 100%;
    padding: 16px;
    border: 1px dashed rgba(255,255,255,.25);
    border-radius: 8px;
    background: none;
    color: #dbe5eb;
    cursor: pointer;
    font-family: 'Nunito', Arial, sans-serif;
    font-size: 14px;
    font-weight: 700;
}

.invader-popup .upload-container i {
    color: #ffa518;
    font-size: 26px;
}

.invader-popup .upload-container small {
    color: #9fb0bd;
    font-size: 11px;
    font-weight: 400;
}

.invader-popup .upload-container:hover,
.invader-popup .upload-container:focus-visible {
    border-color: #ffa518;
    color: #fff;
}

.invader-popup .upload-container:focus-visible {
    outline: 2px solid #ffa518;
    outline-offset: 2px;
}

.toast-undo {
    margin-left: 8px;
    padding: 0;
    border: 0;
    background: none;
    color: #ffd28a;
    font: inherit;
    font-weight: 700;
    text-decoration: underline;
    cursor: pointer;
}

/* --- Visionneuse photo plein écran --- */
.photo-zoom-open {
    display: block;
    width: 100%;
    height: 100%;
    padding: 0;
    border: 0;
    background: none;
    cursor: zoom-in;
}

.photo-zoom-open:focus-visible {
    outline: 2px solid #ffa518;
    outline-offset: 2px;
}

.photo-zoom {
    width: 100vw;
    height: 100vh;
    height: 100dvh;
    max-width: none;
    max-height: none;
    margin: 0;
    padding: 0;
    border: 0;
    background: rgba(8,15,20,.36);
    color: #e8eef3;
    overflow: hidden;
}

.photo-zoom::backdrop {
    background: rgba(8,15,20,.80);
}

.photo-zoom__stage {
    position: absolute;
    inset: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    touch-action: none;
    cursor: grab;
}

.photo-zoom__stage:active {
    cursor: grabbing;
}

.photo-zoom__stage img {
    max-width: 94vw;
    max-height: 82vh;
    max-height: 82dvh;
    user-select: none;
    -webkit-user-drag: none;
    transform-origin: center center;
    will-change: transform;
}

.photo-zoom__stage img.photo-zoom__img--pixel {
    image-rendering: pixelated;
}

.photo-zoom__bar {
    position: absolute;
    left: 50%;
    bottom: calc(18px + env(safe-area-inset-bottom, 0px));
    transform: translateX(-50%);
    display: flex;
    gap: 8px;
    padding: 6px;
    border: 1px solid rgba(255,255,255,.12);
    border-radius: 12px;
    background: rgba(25,45,59,.92);
}

.photo-zoom__btn {
    width: 44px;
    height: 44px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border: 0;
    border-radius: 8px;
    background: rgba(255,255,255,.08);
    color: #fff;
    font: 700 18px/1 'Nunito', Arial, sans-serif;
    cursor: pointer;
}

.photo-zoom__btn:hover,
.photo-zoom__btn:focus-visible {
    background: rgba(255,255,255,.16);
}

.photo-zoom__btn:focus-visible {
    outline: 2px solid #ffa518;
    outline-offset: 2px;
}

.photo-zoom__btn--close {
    color: #ff9a6b;
}

.photo-zoom__btn--reset {
    font-size: 16px;
}

.photo-zoom__btn--nav {
    font-size: 24px;
}

.photo-zoom__count {
    align-self: center;
    padding: 0 4px;
    color: #b9c6d0;
    font: 700 12px/1 'Nunito', Arial, sans-serif;
}

.photo-zoom--single .photo-zoom__btn--nav,
.photo-zoom--single .photo-zoom__count {
    display: none;
}

@media (max-width: 480px) {
    .photo-zoom__bar {
        gap: 6px;
        padding: 5px;
    }
    .photo-zoom__btn {
        width: 40px;
        height: 40px;
    }
}

@media (max-width: 360px) {
    .photo-zoom__btn {
        width: 36px;
        height: 36px;
    }
    .photo-zoom__count {
        display: none;
    }
}

</style>

<dialog id="photoZoom" class="photo-zoom" aria-label="Photo de l'invader">
    <div class="photo-zoom__stage" id="photoZoomStage">
        <img id="photoZoomImg" alt="">
    </div>
    <div class="photo-zoom__bar">
        <button type="button" class="photo-zoom__btn photo-zoom__btn--nav" onclick="stepPhotoZoom(-1)" aria-label="Photo précédente">&#8249;</button>
        <button type="button" class="photo-zoom__btn" onclick="zoomPhoto(0.714)" aria-label="Zoom arrière">&minus;</button>
        <button type="button" class="photo-zoom__btn" onclick="zoomPhoto(1.4)" aria-label="Zoom avant">+</button>
        <button type="button" class="photo-zoom__btn photo-zoom__btn--reset" onclick="resetPhotoZoom()" aria-label="Ajuster l'image" title="Ajuster"><i class="fa fa-compress" aria-hidden="true"></i></button>
        <span class="photo-zoom__count" id="photoZoomCount"></span>
        <button type="button" class="photo-zoom__btn photo-zoom__btn--nav" onclick="stepPhotoZoom(1)" aria-label="Photo suivante">&#8250;</button>
        <button type="button" class="photo-zoom__btn photo-zoom__btn--close" onclick="closePhotoZoom()" aria-label="Fermer">&times;</button>
    </div>
</dialog>

<script type="text/javascript">
    //    Récupération des variables PHP en Javascript

    // Déclaration de la carte avec le fond par défaut
    var map = new L.Map('emimapajax', {
        fullscreenControl: false,
        fullscreenControlOptions: {
            title: 'Plein Ecran',
            position: 'topright',
            forceSeparateButton: false
        },
        zoomControl: false,
        minZoom: 2,
        maxZoom: 20
    }).setView([<?php echo $center_lat;?>, <?php echo $center_lon;?>], 8);
    //	map.setMaxBounds([[41.6, 0], [45.83, 6.2]]);
    //map.addControl(layerControl);	//sinon (sans plugin) :
    
    //cibtrôle du zoom séparé de façon à pouvoir le placer où on veut
    L.control.zoom({
         position:'topright'
    }).addTo(map)

    //fond clair
    var carto_light_tile = L.maplibreGL({
        style: 'https://tiles.openfreemap.org/styles/positron',
    });
    
    //var carto_light_placeholder = L.tileLayer('https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}{r}.png', {
    //    subdomains: 'abcd',
    //    minZoom: 4,
    //    maxZoom: 20,
    //    zIndex: 0, // Cette couche est en dessous
    //    maxNativeZoom: 15,
    //    // Optionnel: tu peux appliquer un filtre CSS pour la flouter
    //    // className: 'blurred-tile'
    //});
    //map.addLayer(carto_light_placeholder);
    
    // fond sombre bleut�
    //var carto_dark_blue_tile = L.tileLayer('/map/tile_proxy.php?layer=carto_dark_blue&z={z}&x={x}&y={y}', {
    //    attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> &copy; <a href="https://carto.com/attributions">CARTODB</a>',
    //    subdomains: 'abcd',
    //    minZoom: 4,
    //    maxZoom: 20,
    //    zIndex: 0
    //});
    
    // fond "classique"
    var carto_classic_tile = L.maplibreGL({
        style: 'https://tiles.openfreemap.org/styles/bright',
    });

    // Fonction pour sauvegarder le choix dans un cookie
    function saveMapPreference(layerName) {
        document.cookie = "mapBackground=" + layerName + ";path=/;max-age=31536000"; // expire dans 1 an
    }

    // Fonction pour lire le cookie
    function getMapPreference() {
        var name = "mapBackground=";
        var decodedCookie = decodeURIComponent(document.cookie);
        var ca = decodedCookie.split(';');
        for(var i = 0; i < ca.length; i++) {
            var c = ca[i];
            while (c.charAt(0) == ' ') {
                c = c.substring(1);
            }
            if (c.indexOf(name) == 0) {
                return c.substring(name.length, c.length);
            }
        }
        return "White tiles"; // valeur par défaut
    }

    var background_tiles = {
        "White tiles": carto_light_tile,
        //"Black tiles": carto_dark_blue_tile,
        "OpenStreetMap": carto_classic_tile
    };

    // Appliquer le fond de carte sauvegardé
    var savedBackground = getMapPreference();
    var defaultLayer = background_tiles[savedBackground] || carto_light_tile;
    defaultLayer.addTo(map);

    // Écouter les changements de fond de carte
    map.on('baselayerchange', function(e) {
        saveMapPreference(e.name);
    });

    // Fonction pour sauvegarder la derniere position vue (centre + zoom) dans un cookie
    function saveMapPosition() {
        var center = map.getCenter();
        var positionData = {
            lat: center.lat,
            lon: center.lng,
            zoom: map.getZoom()
        };
        document.cookie = "mapPosition=" + encodeURIComponent(JSON.stringify(positionData)) + ";path=/;max-age=86400"; // expire dans 24h
    }

    // Fonction pour lire la derniere position vue depuis le cookie
    function getMapPosition() {
        var name = "mapPosition=";
        var decodedCookie = decodeURIComponent(document.cookie);
        var ca = decodedCookie.split(';');
        for (var i = 0; i < ca.length; i++) {
            var c = ca[i];
            while (c.charAt(0) == ' ') {
                c = c.substring(1);
            }
            if (c.indexOf(name) == 0) {
                try {
                    var positionData = JSON.parse(c.substring(name.length, c.length));
                    if (positionData &&
                        typeof positionData.lat === 'number' && isFinite(positionData.lat) &&
                        typeof positionData.lon === 'number' && isFinite(positionData.lon) &&
                        typeof positionData.zoom === 'number' && isFinite(positionData.zoom) &&
                        positionData.lat >= -90 && positionData.lat <= 90 &&
                        positionData.lon >= -180 && positionData.lon <= 180 &&
                        positionData.zoom >= map.options.minZoom && positionData.zoom <= map.options.maxZoom) {
                        return positionData;
                    }
                } catch (e) {
                    // cookie corrompu : on ignore
                }
                return null;
            }
        }
        return null; // pas de cookie
    }

    // Restaurer la derniere position vue (si le cookie est encore valide)
    var savedPosition = getMapPosition();
    if (savedPosition !== null) {
        map.setView([savedPosition.lat, savedPosition.lon], savedPosition.zoom);
    }

    // Pendant l'initialisation, on n'ecrit pas le cookie : sinon les mouvements
    // internes de Leaflet (autoPan des popups, ISS...) ecraseraient la position restauree.
    var mapPositionReady = false;
    setTimeout(function() {
        mapPositionReady = true;
    }, 1000);

    // Sauvegarde de la position apres un deplacement ou un zoom (avec temporisation
    // pour ne pas ecrire le cookie en continu pendant le glisser-deposer)
    var mapPositionTimer = null;
    map.on('moveend', function() {
        if (!mapPositionReady) {
            return;
        }
        if (mapPositionTimer !== null) {
            clearTimeout(mapPositionTimer);
        }
        mapPositionTimer = setTimeout(function() {
            saveMapPosition();
            mapPositionTimer = null;
        }, 1000);
    });





    // --- ISS / SPACE_2 ---
    var ISS_INVADER_NAME = 'SPACE_2';
    var ISS_DATA_URL = '/iss/iss_data.php';
    var issLatestData = null;
    var issForecastGroup = L.layerGroup().addTo(map);
    var issForecastLabelGroup = L.layerGroup().addTo(map);
    var issForecastVisible = false;
    var issCurrentPoint = null;
    var issNextPoint = null;
    var issCurrentTsMs = 0;
    var issNextTsMs = 0;
    var issAnimRaf = null;

    function findSpace2Layer(layerGroup) {
        var found = null;
        layerGroup.eachLayer(function (layer) {
            if (layer.feature && layer.feature.properties && layer.feature.properties.name === ISS_INVADER_NAME) {
                found = layer;
            }
        });
        return found;
    }

    function updateSpace2PositionFromPoint(point) {
        if (!point) return;
        var lat = Number(point.lat);
        var lon = Number(point.lon);
        if (!isFinite(lat) || !isFinite(lon)) return;

        var layer = findSpace2Layer(L_a_fla);
        if (!layer) return;

        layer.setLatLng([lat, lon]);
        if (layer.feature && layer.feature.geometry && Array.isArray(layer.feature.geometry.coordinates)) {
            layer.feature.geometry.coordinates = [lon, lat];
        }
    }

    function normalizeSegmentsForLeaflet(segments) {
        if (!Array.isArray(segments)) return [];

        // On veut un format: [ segment1Chunks, segment2Chunks, ... ]
        // avec segmentXChunks = [ [ [lat, lon], [lat, lon]... ], [chunk2...], ... ]
        return segments.map(function (segment) {
            if (!Array.isArray(segment)) return [];

            // Cas 1: segment = [{lat,lon...}, ...]
            if (segment.length > 0 && segment[0] && typeof segment[0].lat !== 'undefined') {
                return [segment.map(function (p) { return [Number(p.lat), Number(p.lon)]; })];
            }

            // Cas 2: segment = [ [{lat,lon...}, ...], [{...}] ] (chunks)
            return segment.map(function (chunk) {
                if (!Array.isArray(chunk)) return [];
                return chunk.map(function (p) { return [Number(p.lat), Number(p.lon)]; });
            });
        });
    }

    function drawIssForecastLines() {
        issForecastGroup.clearLayers();
        issForecastLabelGroup.clearLayers();
        if (!issLatestData || !issLatestData.segments) return;

        var normalized = normalizeSegmentsForLeaflet(issLatestData.segments);
        var colors = ['#00B0FF', '#FFB300', '#E53935']; // +30, +60, +90
        var labels = ['+30 min', '+60 min', '+90 min'];

        for (var i = 0; i < 3; i++) {
            if (!normalized[i]) continue;

            var lastPoint = null;

            normalized[i].forEach(function (chunk) {
                if (chunk.length >= 2) {
                    L.polyline(chunk, {
                        color: colors[i],
                        weight: 3,
                        opacity: 0.8,
                        dashArray: i === 0 ? null : '6 6'
                    }).addTo(issForecastGroup);
                }
                if (chunk.length > 0) {
                    lastPoint = chunk[chunk.length - 1];
                }
            });

            if (lastPoint) {
                L.marker(lastPoint, {
                    interactive: false,
                    keyboard: false,
                    icon: L.divIcon({
                        className: 'iss-forecast-label',
                        html: '<span style="display:inline-block;padding:1px 4px;font-size:10px;color:#2c3e50;background:rgba(255,255,255,0.65);border-radius:8px;">' + labels[i] + '</span>',
                        iconSize: [60, 16],
                        iconAnchor: [30, 8]
                    })
                }).addTo(issForecastLabelGroup);
            }
        }
    }

    function getCurrentPointFromIssData(data) {
        if (!data) return null;
        if (data.current && typeof data.current.lat !== 'undefined' && typeof data.current.lon !== 'undefined') {
            return data.current;
        }

        // Fallback: premier point du 1er segment
        if (Array.isArray(data.segments) && data.segments.length > 0) {
            var s0 = data.segments[0];
            if (Array.isArray(s0) && s0.length > 0) {
                if (s0[0] && typeof s0[0].lat !== 'undefined') {
                    return s0[0];
                }
                if (Array.isArray(s0[0]) && s0[0][0] && typeof s0[0][0].lat !== 'undefined') {
                    return s0[0][0];
                }
            }
        }

        return null;
    }

    function loadIssDataAndApply() {
        fetch(ISS_DATA_URL, { cache: 'no-store' })
            .then(function (response) {
                if (!response.ok) throw new Error('ISS data HTTP ' + response.status);
                return response.json();
            })
            .then(function (data) {
                issLatestData = data;
    
                var picked = pickCurrentAndNextPoints(data);
                if (!picked.current) return;
    
                var now = Date.now();
    
                // ancrage pour interpolation "live" sur ~60s
                issCurrentPoint = { lat: Number(picked.current.lat), lon: Number(picked.current.lon) };
                issNextPoint = { lat: Number(picked.next.lat), lon: Number(picked.next.lon) };
                issCurrentTsMs = now;
                issNextTsMs = now + 60000;
    
                // pose immédiate (évite latence visuelle au refresh)
                updateSpace2PositionFromPoint(issCurrentPoint);
    
                if (issForecastVisible) {
                    drawIssForecastLines();
                }
            })
            .catch(function (err) {
                console.error('Erreur chargement ISS:', err);
            });
    }


    function lerp(a, b, t) {
        return a + (b - a) * t;
    }
    
    // interpolation de longitude en passant par le chemin le plus court (antiméridien)
    function lerpLongitudeShortest(lon1, lon2, t) {
        var d = lon2 - lon1;
        if (d > 180) d -= 360;
        if (d < -180) d += 360;
        var lon = lon1 + d * t;
        if (lon > 180) lon -= 360;
        if (lon < -180) lon += 360;
        return lon;
    }
    
    function flattenSegmentPoints(segment) {
        // Retourne [{lat, lon}, ...] qu'importe le format reçu
        var out = [];
        if (!Array.isArray(segment)) return out;
    
        // format direct: [{lat,lon}, ...]
        if (segment.length && segment[0] && typeof segment[0].lat !== 'undefined') {
            return segment;
        }
    
        // format chunks: [ [{lat,lon},...], [{lat,lon},...] ]
        segment.forEach(function (chunk) {
            if (Array.isArray(chunk)) {
                chunk.forEach(function (p) {
                    if (p && typeof p.lat !== 'undefined' && typeof p.lon !== 'undefined') {
                        out.push(p);
                    }
                });
            }
        });
    
        return out;
    }
    
    function pickCurrentAndNextPoints(data) {
        var current = null;
        var next = null;
    
        if (data && data.current && typeof data.current.lat !== 'undefined' && typeof data.current.lon !== 'undefined') {
            current = data.current;
        }
    
        if (data && Array.isArray(data.segments) && data.segments.length > 0) {
            var s0 = flattenSegmentPoints(data.segments[0]); // 0 -> +30 min
            if (!current && s0.length > 0) current = s0[0];
            // next = 1er point suivant, sinon fallback
            if (s0.length > 1) next = s0[1];
        }
    
        if (!next && current) next = { lat: current.lat, lon: current.lon };
        return { current: current, next: next };
    }
    
    function animateIssPosition() {
        if (!issCurrentPoint || !issNextPoint || !issCurrentTsMs || !issNextTsMs) {
            issAnimRaf = requestAnimationFrame(animateIssPosition);
            return;
        }
    
        var now = Date.now();
        var duration = Math.max(1, issNextTsMs - issCurrentTsMs);
        var t = (now - issCurrentTsMs) / duration;
        if (t < 0) t = 0;
        if (t > 1) t = 1;
    
        var lat = lerp(Number(issCurrentPoint.lat), Number(issNextPoint.lat), t);
        var lon = lerpLongitudeShortest(Number(issCurrentPoint.lon), Number(issNextPoint.lon), t);
    
        updateSpace2PositionFromPoint({ lat: lat, lon: lon });
    
        issAnimRaf = requestAnimationFrame(animateIssPosition);
    }
    
    function startIssAnimationLoop() {
        if (issAnimRaf) cancelAnimationFrame(issAnimRaf);
        issAnimRaf = requestAnimationFrame(animateIssPosition);
    }



    function escHtml(value) {
        return String(value == null ? '' : value).replace(/[&<>"']/g, function (c) {
            return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
        });
    }

    function popupInfoLine(icon, label, value) {
        return '<div class="info-line"><i class="fa ' + icon + '" aria-hidden="true"></i>'
            + '<span>' + label + '</span>'
            + '<span class="info-value">' + escHtml(value) + '</span></div>';
    }

    // Vignette de la photo (le popup fait ~190 px de haut). 480 px suffit sur
    // un écran normal, 960 px pour les écrans haute densité : le navigateur
    // choisit via srcset. L'original n'est chargé qu'au zoom.
    function photoThumbUrl(src, w) {
        var match = String(src).match(/(?:^|\/)(img_invader\/photos\/.*|img\/user_img\/.*)$/);
        if (!match) return src;
        return '/img_thumb.php?w=' + w + '&f=' + encodeURIComponent(match[1]);
    }

    // Galerie construite quand les photos arrivent de invader_photos.php.
    function buildGalleryHtml(images, moreP, name) {
        var gallery = images.map(function (img, i) {
            var grosplan = /\/grosplan\//.test(img.src);
            var thumb480 = photoThumbUrl(img.src, 480);
            var thumb960 = photoThumbUrl(img.src, 960);
            var srcset = thumb960 !== thumb480
                ? ' srcset="' + escHtml(thumb480) + ' 480w, ' + escHtml(thumb960) + ' 960w" sizes="320px"'
                : '';
            return '<div class="swiper-slide">'
                + '<button type="button" class="photo-zoom-open"'
                + ' data-src="' + escHtml(img.src) + '"'
                + ' data-alt="Photo ' + (i + 1) + ' de ' + escHtml(name) + '"'
                + ' onclick="event.stopPropagation(); openPhotoZoom(this.dataset.src, this.dataset.alt, this)"'
                + ' title="Agrandir">'
                + '<img class="' + (grosplan ? 'is-grosplan' : '') + '"'
                + ' src="' + escHtml(thumb480) + '"'
                + srcset
                + ' alt="Photo ' + (i + 1) + ' de ' + escHtml(name) + '">'
                + '</button>'
                + '<div class="image-caption">'
                + (img.date ? '<span class="image-date">' + escHtml(img.date) + '</span>' : '')
                + (img.credit ? '<span class="image-credit">© ' + escHtml(img.credit) + '</span>' : '')
                + '</div></div>';
        }).join('');

        if (moreP) {
            gallery += '<div class="swiper-slide upload-slide">'
                + '<button type="button" class="upload-container" data-name="' + escHtml(name) + '"'
                + ' onclick="openUploadModal(this.dataset.name)">'
                + '<i class="fa fa-camera" aria-hidden="true"></i>'
                + '<span>Ajouter une photo</span><small>Partagez la vôtre</small>'
                + '</button></div>';
        }

        var slideCount = images.length + (moreP ? 1 : 0);
        if (slideCount === 0) return '';
        return '<div class="popup-images' + (slideCount <= 1 ? ' single-image' : '') + '">'
            + '<div class="swiper"><div class="swiper-wrapper">' + gallery + '</div>'
            + '<div class="swiper-pagination"></div>'
            + '<div class="swiper-button-prev"></div><div class="swiper-button-next"></div>'
            + '</div></div>';
    }

    function initPopupSwiper(container) {
        var swiperEl = container.querySelector('.swiper');
        if (!swiperEl) return;
        new Swiper(swiperEl, {
            loop: true,
            pagination: { el: '.swiper-pagination', clickable: true },
            navigation: { nextEl: '.swiper-button-next', prevEl: '.swiper-button-prev' }
        });
    }

    // Les photos ne sont plus dans le geojson : on les demande à l'ouverture.
    function loadPopupGallery(name, layer) {
        fetch('/invader_photos.php?name=' + encodeURIComponent(name))
            .then(function (response) {
                if (!response.ok) throw new Error('photos HTTP ' + response.status);
                return response.json();
            })
            .then(function (data) {
                if (!layer.isPopupOpen()) return;
                var popupEl = layer.getPopup().getElement();
                var slot = popupEl ? popupEl.querySelector('.popup-gallery-slot') : null;
                if (!slot) return;
                slot.innerHTML = buildGalleryHtml(data.images || [], data.more_p === true, name);
                initPopupSwiper(slot);
            })
            .catch(function () {
                var popupEl = layer.isPopupOpen() ? layer.getPopup().getElement() : null;
                var slot = popupEl ? popupEl.querySelector('.popup-gallery-slot') : null;
                if (slot) slot.innerHTML = '';
            });
    }

    // Un seul gabarit pour les trois états : mêmes infos, seules les actions changent.
    function buildInvaderPopup(feature, actionsHtml) {
        var p = feature.properties;
        var name = escHtml(p.name);

        return '<div class="invader-popup">'
            + '<div class="invader-popup__head">'
            + '<h4 class="invader-popup__name">' + name + '</h4>'
            + '<div class="invader-popup__tools">'
            + '<a class="invader-popup__tool" href="https://www.google.com/maps?q='
            + encodeURIComponent(feature.geometry.coordinates[1]) + ','
            + encodeURIComponent(feature.geometry.coordinates[0])
            + '" target="_blank" rel="noopener" title="Voir sur Google Maps"'
            + ' aria-label="Voir ' + name + ' sur Google Maps">'
            + '<img src="map/google-map.png" class="google-maps-icon" alt=""></a>'
            + '<button type="button" class="invader-popup__tool invader-popup__close"'
            + ' onclick="map.closePopup()" aria-label="Fermer" title="Fermer">'
            + '<i class="fa fa-times" aria-hidden="true"></i></button>'
            + '</div>'
            + '</div>'
            + '<div class="popup-gallery-slot"><div class="popup-images popup-images--loading">'
            + '<i class="fa fa-spinner fa-spin" aria-hidden="true"></i></div></div>'
            + '<div class="info-section">'
            + popupInfoLine('fa-star', 'Points', p.points)
            + popupInfoLine('fa-flag', 'État', p.etat)
            + popupInfoLine('fa-clock-o', 'Dernière maj', p.last_maj)
            + '</div>'
            + actionsHtml
            + '</div>';
    }

    function invaderActions(name, kind) {
        var n = escHtml(name);
        var danger = '<button type="button" class="invader-action invader-action--danger" data-name="' + n + '"'
            + ' onclick="click_to_detruit(this.dataset.name)">Déclarer détruit</button>';

        if (kind === 'deja_flasher') {
            return '<div class="invader-actions">'
                + '<button type="button" class="invader-action invader-action--neutral" data-name="' + n + '"'
                + ' onclick="click_to_NON_flash(this.dataset.name)">Je l\'ai pas</button>'
                + danger + '</div>';
        }
        if (kind === 'detruits') {
            return '<div class="invader-actions">'
                + '<button type="button" class="invader-action invader-action--neutral" data-name="' + n + '"'
                + ' onclick="click_to_reactive(this.dataset.name)">Déclarer non détruit</button></div>';
        }
        return '<div class="invader-actions">'
            + '<button type="button" class="invader-action invader-action--primary" data-name="' + n + '"'
            + ' onclick="click_to_flash(this.dataset.name)"><i class="fa fa-camera" aria-hidden="true"></i>Je l\'ai !</button>'
            + danger + '</div>';
    }

    function bindInvaderPopup(feature, layer, kind) {
        layer.bindPopup(buildInvaderPopup(feature, invaderActions(feature.properties.name, kind)), {
            closeButton: false,
            maxHeight: 480,
            minWidth: 300,
            maxWidth: 340,
            autoPanPaddingTopLeft: [16, 16],
            autoPanPaddingBottomRight: [48, 16]
        });

        layer.on('popupopen', function () {
            loadPopupGallery(feature.properties.name, layer);
        });

        if (feature.properties && feature.properties.name === ISS_INVADER_NAME) {
            layer.on('popupopen', function () {
                issForecastVisible = true;
                drawIssForecastLines();
            });

            layer.on('popupclose', function () {
                issForecastVisible = false;
                issForecastGroup.clearLayers();
                issForecastLabelGroup.clearLayers();
            });
        }
    }

    function onEachFeature_a_flasher(feature, layer) {
        bindInvaderPopup(feature, layer, 'a_flasher');
    }

    function onEachFeature_deja_flasher(feature, layer) {
        bindInvaderPopup(feature, layer, 'deja_flasher');
    }

    function onEachFeature_detruits(feature, layer) {
        bindInvaderPopup(feature, layer, 'detruits');
    }

// --- Visionneuse photo : zoom molette / pincement, glisser pour déplacer ---
var photoZoom = { level: 1, base: 1, minLevel: 1, maxLevel: 4, x: 0, y: 0, pointers: new Map(), startDist: 0, startLevel: 1, dragMoved: false, downX: 0, downY: 0, multi: false, list: [], index: 0 };

function applyPhotoZoom() {
    var img = document.getElementById('photoZoomImg');
    var stage = document.getElementById('photoZoomStage');
    if (!img || !stage) return;
    var scale = photoZoom.base * photoZoom.level;
    var maxX = Math.max(0, (img.clientWidth * scale - stage.clientWidth) / 2);
    var maxY = Math.max(0, (img.clientHeight * scale - stage.clientHeight) / 2);
    photoZoom.x = Math.min(maxX, Math.max(-maxX, photoZoom.x));
    photoZoom.y = Math.min(maxY, Math.max(-maxY, photoZoom.y));
    img.style.transform = 'translate(' + photoZoom.x + 'px,' + photoZoom.y + 'px) scale(' + scale + ')';
}

function preparePhotoZoom() {
    var img = document.getElementById('photoZoomImg');
    var stage = document.getElementById('photoZoomStage');
    if (!img || !stage || !img.naturalWidth || !img.naturalHeight) return;
    var fit = Math.min(
        stage.clientWidth * 0.94 / img.naturalWidth,
        stage.clientHeight * 0.82 / img.naturalHeight
    );
    photoZoom.base = Math.max(1, Math.min(8, fit));
    photoZoom.minLevel = Math.min(0.5, 1 / photoZoom.base);
    photoZoom.maxLevel = Math.max(1, Math.min(4, 16 / photoZoom.base));
    photoZoom.level = 1;
    photoZoom.x = 0;
    photoZoom.y = 0;
    applyPhotoZoom();
}

function resetPhotoZoom() {
    photoZoom.level = 1;
    photoZoom.x = 0;
    photoZoom.y = 0;
    applyPhotoZoom();
}

function zoomPhoto(factor) {
    photoZoom.level = Math.min(photoZoom.maxLevel, Math.max(photoZoom.minLevel, photoZoom.level * factor));
    if (photoZoom.level <= 1) {
        photoZoom.x = 0;
        photoZoom.y = 0;
    }
    applyPhotoZoom();
}

function openPhotoZoom(src, alt, el) {
    var dialog = document.getElementById('photoZoom');
    var img = document.getElementById('photoZoomImg');
    if (!dialog || !img) return;

    // Toutes les photos de la même galerie, pour passer de l'une à l'autre.
    var list = [];
    var index = 0;
    if (el) {
        var wrapper = el.closest('.swiper-wrapper') || el.closest('.popup-images');
        if (wrapper) {
            var buttons = wrapper.querySelectorAll('.photo-zoom-open');
            for (var i = 0; i < buttons.length; i++) {
                list.push({ src: buttons[i].dataset.src, alt: buttons[i].dataset.alt });
                if (buttons[i] === el) index = i;
            }
        }
    }
    if (!list.length) list = [{ src: src, alt: alt || '' }];

    photoZoom.list = list;
    photoZoom.index = index;
    if (!dialog.open) dialog.showModal();
    showPhotoZoom();
}

function showPhotoZoom() {
    var dialog = document.getElementById('photoZoom');
    var img = document.getElementById('photoZoomImg');
    if (!dialog || !img) return;
    var item = photoZoom.list[photoZoom.index] || { src: '', alt: '' };

    img.onload = preparePhotoZoom;
    img.src = item.src;
    img.alt = item.alt || '';
    img.classList.toggle('photo-zoom__img--pixel', /\/grosplan\//.test(item.src));
    photoZoom.base = 1;
    photoZoom.maxLevel = 4;
    resetPhotoZoom();

    var single = photoZoom.list.length < 2;
    dialog.classList.toggle('photo-zoom--single', single);
    var count = document.getElementById('photoZoomCount');
    if (count) count.textContent = single ? '' : (photoZoom.index + 1) + ' / ' + photoZoom.list.length;
    if (img.complete) preparePhotoZoom();
}

function stepPhotoZoom(dir) {
    if (photoZoom.list.length < 2) return;
    photoZoom.index = (photoZoom.index + dir + photoZoom.list.length) % photoZoom.list.length;
    showPhotoZoom();
}

function closePhotoZoom() {
    var dialog = document.getElementById('photoZoom');
    if (dialog && dialog.open) dialog.close();
}

function initPhotoZoom() {
    var stage = document.getElementById('photoZoomStage');
    var dialog = document.getElementById('photoZoom');
    if (!stage || !dialog) return;

    stage.addEventListener('wheel', function (e) {
        e.preventDefault();
        zoomPhoto(e.deltaY < 0 ? 1.3 : 0.77);
    }, { passive: false });

    stage.addEventListener('dblclick', function () {
        if (photoZoom.level !== 1) resetPhotoZoom(); else zoomPhoto(2);
    });

    stage.addEventListener('click', function (e) {
        if (e.target !== stage) return;
        if (photoZoom.dragMoved) return;
        closePhotoZoom();
    });

    stage.addEventListener('pointerdown', function (e) {
        if (e.button !== undefined && e.button !== 0) return;
        try { stage.setPointerCapture(e.pointerId); } catch (err) { /* pointeur synthétique */ }
        photoZoom.pointers.set(e.pointerId, { x: e.clientX, y: e.clientY });
        if (photoZoom.pointers.size === 1) {
            photoZoom.dragMoved = false;
            photoZoom.downX = e.clientX;
            photoZoom.downY = e.clientY;
        }
        if (photoZoom.pointers.size === 2) {
            photoZoom.multi = true;
            photoZoom.dragMoved = true;
            var pts = Array.from(photoZoom.pointers.values());
            photoZoom.startDist = Math.hypot(pts[0].x - pts[1].x, pts[0].y - pts[1].y);
            photoZoom.startLevel = photoZoom.level;
        }
    });

    stage.addEventListener('pointermove', function (e) {
        var prev = photoZoom.pointers.get(e.pointerId);
        if (!prev) return;
        photoZoom.pointers.set(e.pointerId, { x: e.clientX, y: e.clientY });

        if (photoZoom.pointers.size === 1
            && Math.abs(e.clientX - photoZoom.downX) + Math.abs(e.clientY - photoZoom.downY) > 6) {
            photoZoom.dragMoved = true;
        }

        if (photoZoom.pointers.size === 1 && photoZoom.level > 1) {
            photoZoom.x += e.clientX - prev.x;
            photoZoom.y += e.clientY - prev.y;
            applyPhotoZoom();
        } else if (photoZoom.pointers.size === 2) {
            var pts = Array.from(photoZoom.pointers.values());
            var dist = Math.hypot(pts[0].x - pts[1].x, pts[0].y - pts[1].y);
            if (photoZoom.startDist > 0) {
                photoZoom.level = Math.min(photoZoom.maxLevel, Math.max(1, photoZoom.startLevel * dist / photoZoom.startDist));
                applyPhotoZoom();
            }
        }
    });

    function endPointer(e) {
        // Glissement horizontal sur une photo non zoomée : photo précédente /
        // suivante. Au-delà du seuil, le clic de fermeture est déjà neutralisé
        // par dragMoved.
        if (photoZoom.pointers.size === 1 && photoZoom.level <= 1 && !photoZoom.multi) {
            var dx = e.clientX - photoZoom.downX;
            var dy = e.clientY - photoZoom.downY;
            if (Math.abs(dx) > 40 && Math.abs(dx) > Math.abs(dy)) {
                stepPhotoZoom(dx < 0 ? 1 : -1);
            }
        }
        photoZoom.pointers.delete(e.pointerId);
        if (photoZoom.pointers.size === 0) {
            photoZoom.startDist = 0;
            photoZoom.multi = false;
        }
    }
    stage.addEventListener('pointerup', endPointer);
    stage.addEventListener('pointercancel', endPointer);

    dialog.addEventListener('click', function (e) {
        if (e.target === dialog) closePhotoZoom();
    });

    dialog.addEventListener('keydown', function (e) {
        if (e.key === 'ArrowLeft') { e.preventDefault(); stepPhotoZoom(-1); }
        if (e.key === 'ArrowRight') { e.preventDefault(); stepPhotoZoom(1); }
    });

    dialog.addEventListener('close', function () {
        document.getElementById('photoZoomImg').removeAttribute('src');
        photoZoom.base = 1;
        photoZoom.level = 1;
        photoZoom.x = 0;
        photoZoom.y = 0;
        photoZoom.pointers.clear();
        photoZoom.startDist = 0;
        photoZoom.multi = false;
        photoZoom.list = [];
        photoZoom.index = 0;
    });
}

initPhotoZoom();

// Ouverture du modal
function openUploadModal(invaderName) {
    const modal = document.getElementById('uploadModal');
    modal.setAttribute('data-invader', invaderName);
    modal.querySelector('.invader-name').textContent = invaderName;
    
    // Reset du formulaire
    document.getElementById('uploadForm').reset();
    document.getElementById('imagePreview').style.display = 'none';
    document.getElementById('submitBtn').textContent = 'Envoyer';
    document.getElementById('submitBtn').setAttribute('disabled', '');
    
    var instance = M.Modal.getInstance(modal);
    instance.open();
}

// Mise à jour du bouton Submit
function updateSubmitButton() {
    const hasImage = document.getElementById('photoInput').files.length > 0;
    const termsAccepted = document.getElementById('termsCheck').checked;
    const submitBtn = document.getElementById('submitBtn');
    
    if (hasImage && termsAccepted) {
        submitBtn.classList.remove('disabled');
        submitBtn.removeAttribute('disabled');
    } else {
        submitBtn.classList.add('disabled');
        submitBtn.setAttribute('disabled', '');
    }
}

// Suppression de l'image
function removeImage() {
    document.getElementById('photoInput').value = '';
    document.querySelector('.file-path').value = '';
    document.getElementById('imagePreview').style.display = 'none';
    updateSubmitButton();
}



// Redimensionne et compresse l'image avant l'envoi : ~500-700 Ko au lieu de
// plusieurs Mo, en gardant 2500 px de côté pour le zoom. Retourne un JPEG
// (lisible partout) ; si le navigateur n'y arrive pas, on renvoie l'original.
async function compressImage(file, maxSide = 2500, quality = 0.85) {
    const isHeic = /heic|heif/i.test(file.type || '') || /\.(heic|heif)$/i.test(file.name || '');
    if (!isHeic && file.size <= 300 * 1024) {
        return file;
    }

    return new Promise(function (resolve) {
        var url = URL.createObjectURL(file);
        var img = new Image();
        var settled = false;

        function finish(result) {
            if (settled) return;
            settled = true;
            URL.revokeObjectURL(url);
            resolve(result);
        }

        // Fichier que le navigateur ne sait pas décoder : on envoie l'original.
        var timer = setTimeout(function () { finish(file); }, 15000);

        img.onload = function () {
            clearTimeout(timer);
            try {
                var width = img.naturalWidth || img.width;
                var height = img.naturalHeight || img.height;
                if (width > height && width > maxSide) {
                    height = Math.round(height * maxSide / width);
                    width = maxSide;
                } else if (height >= width && height > maxSide) {
                    width = Math.round(width * maxSide / height);
                    height = maxSide;
                }

                var canvas = document.createElement('canvas');
                canvas.width = width;
                canvas.height = height;
                canvas.getContext('2d').drawImage(img, 0, 0, width, height);

                canvas.toBlob(function (blob) {
                    if (!blob) { finish(file); return; }
                    var name = (file.name || 'photo').replace(/\.[^.]+$/, '') + '.jpg';
                    finish(new File([blob], name, { type: 'image/jpeg', lastModified: Date.now() }));
                }, 'image/jpeg', quality);
            } catch (e) {
                finish(file);
            }
        };
        img.onerror = function () {
            clearTimeout(timer);
            finish(file);
        };
        img.src = url;
    });
}

// Met à jour le bouton du modal pendant la préparation puis l'envoi.
function setUploadStatus(text, disabled) {
    var btn = document.getElementById('submitBtn');
    if (!btn) return;
    btn.textContent = text;
    if (disabled) {
        btn.classList.add('disabled');
        btn.setAttribute('disabled', '');
    } else {
        btn.classList.remove('disabled');
        btn.removeAttribute('disabled');
    }
}

// Soumission du formulaire
async function submitPhoto() {
    var original = document.getElementById('photoInput').files[0];
    if (!original) return;
    var invaderName = document.getElementById('uploadModal').getAttribute('data-invader');

    setUploadStatus('Préparation…', true);
    M.toast({html: 'Préparation de la photo…', classes: 'blue'});

    var file = original;
    try {
        file = await compressImage(original);
    } catch (e) {
        console.error('Compression impossible, envoi de l\'original', e);
    }

    var formData = new FormData();
    formData.append('invader', invaderName);
    formData.append('photo', file);
    formData.append('showCredit', document.getElementById('creditCheck').checked ? 1 : 0);
    formData.append('csrf_token', CSRF_TOKEN);

    setUploadStatus('Envoi 0 %', true);

    // XHR (et pas fetch) pour afficher la progression sur une connexion lente.
    var xhr = new XMLHttpRequest();
    xhr.open('POST', '/modules/user_images/ajax_save_user_image.php');
    xhr.timeout = 120000;

    xhr.upload.onprogress = function (e) {
        if (!e.lengthComputable) return;
        setUploadStatus('Envoi ' + Math.round(e.loaded / e.total * 100) + ' %', true);
    };
    xhr.upload.onload = function () {
        setUploadStatus('Traitement…', true);
    };

    xhr.onload = function () {
        var data = null;
        try { data = JSON.parse(xhr.responseText); } catch (e) { /* réponse non JSON */ }
        if (xhr.status >= 200 && xhr.status < 300 && data && data.success) {
            M.toast({html: 'Photo envoyée avec succès !', classes: 'green'});
            var instance = M.Modal.getInstance(document.getElementById('uploadModal'));
            if (instance) instance.close();
            setUploadStatus('Envoyer', true);
        } else {
            var msg = (data && data.message) ? data.message : 'Erreur serveur (HTTP ' + xhr.status + ')';
            M.toast({html: 'Erreur : ' + msg, classes: 'red', displayLength: 8000});
            setUploadStatus('Envoyer', false);
        }
    };

    xhr.onerror = function () {
        M.toast({html: 'Connexion perdue pendant l\'envoi. Réessaie.', classes: 'red', displayLength: 8000});
        setUploadStatus('Envoyer', false);
    };

    xhr.ontimeout = function () {
        M.toast({html: 'Délai dépassé. Vérifie ta connexion et réessaie.', classes: 'red', displayLength: 8000});
        setUploadStatus('Envoyer', false);
    };

    xhr.send(formData);
}



    // Retrouve la couche Leaflet d'un invader par son nom, dans les trois couches.
    function findInvaderLayer(inv_name) {
        var groups = [L_a_fla, L_deja_fla, L_detruits];
        for (var i = 0; i < groups.length; i++) {
            var found = null;
            groups[i].eachLayer(function (layer) {
                if (!found && layer.feature && layer.feature.properties
                    && layer.feature.properties.name === inv_name) {
                    found = layer;
                }
            });
            if (found) return { group: groups[i], layer: found };
        }
        return null;
    }

    // Deplace l'invader vers une autre couche (ou met a jour son etat) sans
    // retelecharger le geojson : la reponse de l'action serveur suffit.
    // shortcut: l'etat affiche reste celui du marqueur local ; un rechargement
    // complet peut afficher l'etat officiel a la place.
    function moveInvader(inv_name, target, props) {
        var found = findInvaderLayer(inv_name);
        if (!found) return;
        if (props) {
            for (var k in props) found.layer.feature.properties[k] = props[k];
        }
        if (found.group === target) return;
        found.group.removeLayer(found.layer);
        target.addData(found.layer.feature);
    }

    function etatDejaFlashe(etat) {
        return ['Un peu dégradé', 'Inconnu', 'Dégradé', 'OK'].indexOf(etat) !== -1;
    }

    // Echec reseau ou refus serveur : le marqueur n'a pas bouge, on le dit.
    function action_error() {
        var message = 'Action non enregistrée. Vérifie ta connexion et réessaie.';
        if (window.M && typeof M.toast === 'function') {
            M.toast({ html: message, displayLength: 5000 });
        } else {
            alert(message);
        }
    }

    function click_to_detruit(inv_name) {
        $.ajax({
            type: "POST",
            url: "maj_click/maj_status.php",
            data: 'inv_name=' + encodeURIComponent(inv_name) + '&statusout=detruit',
            cache: false,
            success: function () {
                var found = findInvaderLayer(inv_name);
                // Un invader deja flashe reste dans "Deja flashes" (comme cote serveur).
                if (!found || found.group !== L_deja_fla) {
                    moveInvader(inv_name, L_detruits);
                }

                if (window.M && typeof M.toast === 'function') {
                    M.toast({
                        html: 'Déclaré détruit. <button type="button" class="toast-undo" data-name="'
                            + escHtml(inv_name) + '" onclick="click_to_reactive(this.dataset.name); this.parentElement.remove();">Annuler</button>',
                        displayLength: 6000
                    });
                }
            },
            error: action_error
        });
    }

    function click_to_reactive(inv_name) {
        $.ajax({
            type: "POST",
            url: "maj_click/maj_status.php",
            data: 'inv_name=' + encodeURIComponent(inv_name) + '&statusout=OK',
            cache: false,
            success: function () {
                moveInvader(inv_name, L_a_fla, { etat: 'OK' });
            },
            error: action_error
        });
    }


    function click_to_flash(inv_name) {
        $.ajax({
            type: "POST",
            url: "maj_click/maj_flash.php",
            data: 'inv_name=' + encodeURIComponent(inv_name) + '&flash=vrai',
            cache: false,
            success: function () {
                moveInvader(inv_name, L_deja_fla);
            },
            error: action_error
        });

        // Vérification des badges
        $.ajax({
            type: "GET",
            url: "/modules/badges/ajax_check_badges.php",
            dataType: 'json', // On précise que c'est du JSON
            success: function(badgeData) {
                // Plus besoin de JSON.parse ici
                if (badgeData.badges && badgeData.badges.length > 0) {
                    badgeData.badges.forEach(function(badge, index) {
                        setTimeout(function() {
                            showToast(badge);
                        }, index * 3000);
                    });
                }
            },
            error: function(xhr, status, error) {
                console.log("Erreur lors de la vérification des badges:", error);
            }
        });
    }

    function click_to_NON_flash(inv_name) {
        $.ajax({
            type: "POST",
            url: "maj_click/maj_flash.php",
            data: 'inv_name=' + encodeURIComponent(inv_name) + '&flash=faux',
            cache: false,
            success: function () {
                var found = findInvaderLayer(inv_name);
                // Retour dans "A flasher" si l'etat officiel reste OK, sinon "Detruits".
                var target = (found && etatDejaFlashe(found.layer.feature.properties.etat))
                    ? L_a_fla : L_detruits;
                moveInvader(inv_name, target);
            },
            error: action_error
        });
    }

    function showToast(badge) {
        const toast = document.createElement('div');
        toast.className = 'achievement-toast';
        toast.innerHTML = `
            <h5>Badge débloqué !</h5>
            <div class="achievement-content">
                <div class="achievement-icon">${badge.icone}</div>
                <div class="achievement-text">
                    <h4>${badge.nom_badge}</h4>
                    ${badge.description}
                </div>
            </div>`;
        document.body.appendChild(toast);

        // Quand on clique sur le toast, on ouvre la page des badges
        toast.addEventListener('click', function() {
            window.location.href = '/modules/badges/badges.php';
        });

        // Animation d'entrée
        setTimeout(() => toast.classList.add('show'), 100);

        // Suppression après 5 secondes
        setTimeout(() => {
            toast.classList.remove('show');
            setTimeout(() => toast.remove(), 300);
        }, 5000);
    }

    //icones dispo pour carte :
    var LeafIcon = L.Icon.extend({
        options: {
          //iconUrl: "img/icon-active_green_64.png",
          //shadowUrl: "https://unpkg.com/leaflet@1.7.1/dist/images/marker-shadow.png",
          iconSize:     [40, 40], // size of the icon
          shadowSize:   [40, 60], // size of the shadow
          iconAnchor:   [20, 40], // point of the icon which will correspond to marker's location
          shadowAnchor: [10, 60],  // the same for the shadow
          popupAnchor:  [0, -25] // point from which the popup should open relative to the iconAnchor
        }
    });

    var greenIcon = new LeafIcon({iconUrl: 'img/icon-active_green_64.png'}),
        redIcon = new LeafIcon({iconUrl: 'img/icon-active_red_64.png'}),
        orangeIcon = new LeafIcon({iconUrl: 'img/icon-active_orange_64.png'}),
        blueIcon = new LeafIcon({iconUrl: 'img/icon-active_blue_64.png'}),
        greyIcon = new LeafIcon({iconUrl: 'img/icon-active_grey_64.png'});

    //les a_flasher avec des images venant d'utilisateurs
    var geojsonMarkerOptions_flash = {
	    radius: 5,
	    fillColor: "#01be01",
	    color: "#000",
	    weight: 0.5,
	    opacity: 0.6,
	    fillOpacity: 0.8
	};
    
    //les a_flasher avec des images venant de invader spotter
    var geojsonMarkerOptions_flash_officiel = {
	    radius: 5,
	    fillColor: "#00ff00",
	    color: "#000",
	    weight: 0.4,
	    opacity: 0.4,
	    fillOpacity: 0.8
    };
    
    var geojsonMarkerOptions_destr = {
	    radius: 4,
	    fillColor: "#ff7800",
	    color: "#000",
	    weight: 0.5,
	    opacity: 0.6,
	    fillOpacity: 0.8
	};


    var a_flasher =  <?php echo get_geojson_a_flasher();?> ;  //JSON.parse();
    var L_a_fla = L.geoJSON(a_flasher, {onEachFeature: onEachFeature_a_flasher, pointToLayer: function (feature, latlng) {
        return L.marker(latlng, {icon : blueIcon }) ;
    }});


    var deja_flashé = <?php echo get_geojson_deja_flashe();?> ;
    var L_deja_fla = L.geoJSON(deja_flashé, {
        onEachFeature: onEachFeature_deja_flasher,
        pointToLayer: function (feature, latlng) {
            var isOfficiel = feature.properties.officiel === true;
            return L.circleMarker(latlng, isOfficiel ? geojsonMarkerOptions_flash_officiel : geojsonMarkerOptions_flash);
        }
    });

    var detruits = <?php echo get_geojson_detruits();?> ;
    var L_detruits = L.geoJSON(detruits, {onEachFeature: onEachFeature_detruits, pointToLayer: function (feature, latlng) {
        return L.circleMarker(latlng, geojsonMarkerOptions_destr);
    }});

    /*var baseMaps = {
        "OpenStreetMap": regular_tile,
        "White tiles": white_tile
    };
    */
    
    var baseMaps = {
        "White tiles": carto_light_tile,
        //"Black tiles": carto_dark_blue_tile,
        "OpenStreetMap": carto_classic_tile
    };

    var overlayMaps = {
        "À flasher": L_a_fla,
        "Déjà flashés": L_deja_fla,
        "Détruits": L_detruits
    };

    var Lcontrol = L.control.layers(baseMaps, overlayMaps, {
        collapsed: true
    }).addTo(map);

    var couches = L.layerGroup([L_a_fla, L_deja_fla, L_detruits]);
    var controlSearch = new L.Control.Search({
        position: 'topright',        
        layer: couches,
        propertyName: 'name',
        initial: false,
        zoom: 19,
        marker: false,
        textPlaceholder: 'Rechercher',
        textErr: 'Aucun résultat',
        minLength: 3,
        autoCollapse: true,
        autoType: false,
        delayType: 1,
        sortResults: function(results) {
            return results.sort(function(a, b) {
                return a.layer.feature.properties.name.localeCompare(b.layer.feature.properties.name);
            });
        }
    });

    // Gestion des événements de recherche
    controlSearch.on('search:locationfound', function(e) {
        var isISS = e.layer.feature && e.layer.feature.properties && e.layer.feature.properties.name === 'SPACE_2';
    
        // Zoom adapté selon l'invader
        if (isISS) {
            map.setView(e.latlng, 4);
        } else {
            map.setView(e.latlng, 19);
        }
    
        // Tentative d'ouverture du popup (logique existante)
        e.layer.openPopup();
        if (!e.layer.isPopupOpen()) {
            for (var layerName in baseMaps) {
                var layer = baseMaps[layerName];
                if (map.hasLayer(layer)) {
                    // rien
                } else {
                    map.addLayer(layer);
                    e.layer.openPopup();
                    if (e.layer.isPopupOpen()) {
                        break;
                    } else {
                        map.removeLayer(layer);
                    }
                }
            }
        }
    });

    // Ajout du contrôle à la carte
    map.addControl(controlSearch);

    //je veux juste enlever les couches inutiles au début
    map.removeLayer(L_deja_fla);
    map.removeLayer(L_detruits);


    /*geolocalisation*/
    /*Attention : necessite une connexion https pour que les navigateurs acceptent le partage*/
    var geoloc = L.control.locate({position: 'topright',
      flyTo:'true',
      showCompass : 'true',
       locateOptions: {
               enableHighAccuracy: true
      }}).addTo(map);



    var attrib = map.attributionControl.addAttribution('Carte d\'invasion; v0.5.1 2026');
    
    map.on('popupclose', function(e) {
        e.popup.options.autoPan = true;
    });
    
    L.control.scale({
        position: 'bottomright',
        metric: true,
        imperial: false,
        maxWidth: 150
    }).addTo(map);
    
    
    //ISS
    // Chargement initial de la position ISS (SPACE_2), puis rafraichissement regulier
    loadIssDataAndApply();
    setInterval(loadIssDataAndApply, 60000);
    startIssAnimationLoop();
    

</script>
