import { lampBus } from "./lamp";

/**
 * 
 * @param {HTMLElement} root 
 * @returns 
 */
export function initPicker(root) {
    if(!root) return;
    const lamps = root.querySelectorAll('[data-lamp]');
    if(!(lamps instanceof NodeList)) return;

    lamps.forEach(lamp => lamp.addEventListener('click', () => lampBus.emit('lamp:change', {lamp: lamp.dataset.lamp})));
}