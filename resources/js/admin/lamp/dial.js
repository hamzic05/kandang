import { lampBus, state } from "./lamp";

let root = null;
/**
 * 
 * @param {HTMLElement} root 
 */
export function initDial(part) {
    if(!part) return;
    root = part;

    const swtch = root.querySelector('[role="switch"]');
    let currentLamp = 'dalam';

    render(currentLamp);

    swtch.addEventListener('click', () => handleActive(currentLamp, swtch));
    lampBus.listen('lamp:change', event => render(currentLamp = event.detail.lamp));
}

/**
 * 
 * @param {string} lamp
 * @param {HTMLElement} root
 * @returns
 */
function render(lamp) {
    if(lamp.trim() === '') return;
    let data = state.lamps[lamp];

    root.querySelector('[role="progresarc"]').style.setProperty('--pct', data.level);
    root.querySelector('[data-stat="value"]').textContent = `${Math.round(data.level)} %`
    root.querySelector('[role="switch"]').setAttribute('aria-checked', data.on);

    root.querySelector('[data-cardv2="title"]').textContent = data.label;
    root.querySelector('[data-stat="label"]').textContent = data.on ? 'Menyala' : 'Mati';
}

/**
 * 
 * @param {string} lamp 
 * @param {HTMLElement} swtch 
 * @returns 
 */
function handleActive(lamp, swtch) {
    if(lamp.trim() === '' || !swtch) return;
    
    state.lamps[lamp].on = !state.lamps[lamp].on;
    render(lamp);
}