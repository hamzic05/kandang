import './lamp'
import { initLamp, lampBus, state } from './lamp';

/**
 * 
 * @param {HTMLElement} root 
 */
export function initControl(root) {
    if(!root) return;
    const modeBtn = root.querySelector('[data-auto]');

    renderMode(modeBtn);
    lampBus.emit('lamp:command', {id: crypto.randomUUID(), type: 'auto', values: {auto: state.auto}, timestamp: Date.now()});

    modeBtn.addEventListener('click', () => {
        setMode(modeBtn);
        renderMode(modeBtn);
        if(state.auto) initLamp();
        lampBus.emit('lamp:command', {id: crypto.randomUUID(), type: 'auto', values: {auto: state.auto}, timestamp: Date.now()});
    });
}

/**
 * 
 * @param {HTMLElement} modeBtn 
 * @returns
 */
function renderMode(modeBtn) {
    if(!modeBtn) return;
    
    modeBtn.setAttribute('data-auto', String(state.auto));
    modeBtn.querySelector('#text').textContent = state.auto ? 'Otomatis' : 'Manual';
}

/**
 * 
 * @param {HTMLElement} modeBtn
 * @returns
 */
function setMode(modeBtn) {
    if(!modeBtn) return;
    state.auto = !state.auto;
}
