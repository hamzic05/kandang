import { EventBus } from '../../lib/event-bus';
import './control'
import { initControl } from './control';
import { initPicker } from './picker';
import { initDial } from './dial';
import { initLog } from './log';
import { timeFormat } from '../../app';

export let container = null;
export let state = null;
export let lampBus = null;
export let currentTime = null;

const parts = {
    // 'lamp-scene': initLampScene,
    'log': initLog,
    'controls': initControl,
    'picker': initPicker,
    'dial': initDial
}

document.addEventListener('DOMContentLoaded', function () {
    container = document.querySelector('[data-page="lamp"]');
    if(!container) return;
    state = JSON.parse(container.querySelector('[data-dash="state"]').textContent);
    lampBus = EventBus.getInstance();
    currentTime = timeFormat.format(new Date());
    initLamp();
    // console.log(state.lamps['out'].lamps['a'])
    container.querySelectorAll('[data-part]').forEach(part => {
        parts[part.dataset.part]?.(part);
    });
})

export function initLamp() {
    for(let [lampKeys, data] of Object.entries(state.lamps)) {
        for(let [lampKey, lamp] of Object.entries(data.lamps)) {
            let on = state.schedule[lampKeys][lampKey].on;
            let off = state.schedule[lampKeys][lampKey].off;
            lamp.on = isLampActive(on, off);
        }
    }
}

/**
 * 
 * @param {string} start 
 * @param {string} end 
 * @param {string} current 
 * @returns {boolean}
 */
export function isLampActive(start, end) {
    if(start.trim() === '' || end.trim() === '') return;
    const sm = toMinutes(start);
    const em = toMinutes(end);
    const ctm = toMinutes(currentTime);

    return ctm >= sm && ctm <= em;
}

/**
 * 
 * @param {string} time 
 * @returns {Number}
 */
function toMinutes(time) {
    if(time.trim() === '') return 0;

    const [hour, minute] = time.split('.').map(time => Number(time));
    return (hour *  60) + minute;
}