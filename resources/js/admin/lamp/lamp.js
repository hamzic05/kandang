import { EventBus } from '../../lib/event-bus';
import './control'
import { initControl } from './control';
import { initPicker } from './picker';
import { initDial } from './dial';

export let container = null;
export let lampBus = null;
export const state = {
    auto: false,
    allOn: false,
    lamps: {
        dalam: {on: false, level: 70, label: 'Lampu dalam'}, 
        luar: {on: true, level: 100, label: 'Lampu luar'}
    }
}

const parts = {
    // 'lamp-scene': initLampScene,
    // 'stats': initStatsCard,
    'controls': initControl,
    'picker': initPicker,
    'dial': initDial
}

document.addEventListener('DOMContentLoaded', function () {
    container = document.querySelector('[data-page="lamp"]');
    if(!container) return;
    lampBus = new EventBus(container);
    container.querySelectorAll('[data-part]').forEach(part => {
        parts[part.dataset.part]?.(part);
    });
})