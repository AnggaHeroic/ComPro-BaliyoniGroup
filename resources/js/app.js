import Alpine from 'alpinejs';
import navbar from './navbar';
import reveal from './reveal';

Alpine.data('navbar', navbar);

window.Alpine = Alpine;
Alpine.start();
reveal();
