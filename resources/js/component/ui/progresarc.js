import { EventBus } from "../../lib/event-bus";

let root = null;
let area = null;
let statv = null;
let dragging = false;
let progArcBus = null; 

document.addEventListener('DOMContentLoaded', function () {
    root = document.querySelector('[role="progresarc"]');
    if(!root) return;

    progArcBus = EventBus.getInstance();
    area = root.querySelector('[data-arc="area"]');
    statv = root.querySelector('[data-stat="value"]');
    const thumb = root.querySelector('[data-arc="thumb"]');
    const brightnesEls = root.querySelectorAll('[data-brightness]');

    thumb.addEventListener('pointerdown', () => dragging = true);
    area.addEventListener('pointermove', e => {
        if(!dragging) return;
        updateSlider(e);
    });
    area.addEventListener('pointerup', () => dragging = false);
})

/**
 * 
 * @param {MouseEvent} e 
 */
function updateSlider(e) {
    let crcl = area.getBoundingClientRect();
    
    let mouseX = ((e.clientX - crcl.left) / crcl.width) * 2 - 1;
    let mouseY = -((e.clientY - crcl.top) / crcl.height) * 2 + 1;

    const startArc = 225 * Math.PI / 180; 
    const endArc = 495 * Math.PI / 180; 

    let angel = Math.atan2(mouseX, mouseY);
    angel > startArc || (angel += Math.PI * 2);

    let percentage = Math.max(0, Math.min(100, ((angel - startArc) / (endArc-startArc) * 100)));
    console.log(percentage);
    root.style.setProperty('--pct', percentage);
    statv.textContent = `${Math.round(percentage)} %`;
    progArcBus.emit('progresarc:command', {id: crypto.randomUUID(), type: 'pct', values: {pct: percentage}});
}