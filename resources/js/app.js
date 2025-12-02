import * as THREE from 'three';
import { Viewer } from 'photo-sphere-viewer';
import 'photo-sphere-viewer/dist/photo-sphere-viewer.css';

window.init360Viewer = function(containerId, panoramaUrl) {
    new Viewer({
        container: document.getElementById(containerId),
        panorama: panoramaUrl,
        navbar: ['zoom', 'fullscreen'],
        defaultLong: 0,
        defaultLat: 0,
        mousewheel: true,
        autorotateDelay: 1000,
        autorotateSpeed: '0.5rpm'
    });
};
