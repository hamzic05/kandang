import { EventBus } from "../../lib/event-bus";

let root = null
let eventBus = null;

document.addEventListener('DOMContentLoaded', function() {
    root = document.querySelector('[data-widgets="arc-control"]');
    if(!root) return;
    eventBus = EventBus.getInstance();

    root.addEventListener('click', event => {
        let brightnesEl = event.target.closest('[data-brightness]');
        if(brightnesEl) setPct(brightnesEl.dataset.brightness);
    })
})

/**
 * 
 * @param {string} pct
 * @returns 
 */
function setPct(pct) {
    if(pct.trim() === '') return;
    eventBus.emit('arc-con:command', {id: crypto.randomUUID(), type: 'pct', values: {pct: parseInt(pct, 10)}});
}