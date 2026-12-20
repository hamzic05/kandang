import './lamp'
import { lampBus, state } from './lamp';

/**
 * 
 * @param {HTMLElement} root 
 */
export function initControl(root) {
    if(!root) return;
    const mode = root.querySelector('[data-auto]');
    const allChecked = root.querySelector('[aria-checked]');
    const allCheckedTitle = root.querySelector('[data-reff="title"]');

    state.auto = mode.dataset.auto === 'true';
    state.allOn = allChecked.getAttribute('aria-checked') === 'true';

    initMode(mode);
    initAllChecked(allChecked, allCheckedTitle);

    lampBus.listen('mode:change', () => initAllChecked(allChecked, allCheckedTitle));
    allChecked.addEventListener('click', () => handleallChecked(allChecked, allCheckedTitle));
    mode.addEventListener('click', () => handleMode(mode));
}

/**
 * 
 * @param {HTMLElement} mode 
 */
function initMode(mode) {
    if(!mode) return;

    mode.setAttribute('data-auto', String(state.auto));
    mode.querySelector('#text').textContent = state.auto ? 'Otomatis' : 'Manual';
}

/**
 * 
 * @param {HTMLElement} swtch 
 * @param {HTMLElement} title 
 */
function initAllChecked(swtch, title) {
    if(!swtch || !title) return;
    
    swtch.setAttribute('aria-disabled', String(state.auto));
    swtch.setAttribute('aria-checked', String(state.allOn));
    title.textContent = state.allOn ? 'Matikan semua lampu' : 'Nyalakan semua lampu';
}

/**
 * 
 * @param {HTMLElement} mode 
 */
function handleMode(mode) {
    if(!mode) return;

    state.auto = !state.auto;
    lampBus.emit('mode:change', {mode: state.auto});
    initMode(mode);
}

/**
 * 
 * @param {HTMLElement} swtch 
 * @param {HTMLElement} title 
 * @returns 
 */
function handleallChecked(swtch, title) {
    if(!swtch) return;
    if(state.auto) return;
    state.allOn = !state.allOn;
    initAllChecked(swtch, title)
}