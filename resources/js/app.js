import '../css/app.css';
import Alpine from 'alpinejs';
import tippy from 'tippy.js';
import 'tippy.js/dist/tippy.css';

tippy('[data-tippy-content]');
window.tippy = tippy;

window.Alpine = Alpine;
Alpine.start();
