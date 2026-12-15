// CSS yahan import NAHI karna - wo app.css me @import se aa raha hai
// aur layout me @vite(['resources/css/app.css', 'resources/js/app.js']) se load hota hai.

import $ from 'jquery';
window.$ = window.jQuery = $;

import 'bootstrap/dist/js/bootstrap.bundle.min.js';

import './shared/footer';
import './shared/logo-slider';
import './pages/home-video';
import './pages/home-select';
