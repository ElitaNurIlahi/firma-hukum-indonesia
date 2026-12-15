import './bootstrap';

import Alpine from 'alpinejs';
import collapse from '@alpinejs/collapse';
import focus from '@alpinejs/focus';

import { registerUi } from './ui';
import { registerComponents } from './components';
import { initMotion } from './motion';

Alpine.plugin(collapse);
Alpine.plugin(focus);

registerUi(Alpine);
registerComponents(Alpine);

window.Alpine = Alpine;
Alpine.start();

initMotion();
