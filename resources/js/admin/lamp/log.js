import { currentTime, lampBus } from "./lamp";
import { timeFormat } from "../../app";

let root = null;

export function initLog(part) {
    if(!part) return;
    root = part;

    lampBus.listen('lamp:command', event => {
        if(event.detail.type === 'dial') return;
        const command = setLog(event);
        const statusEl = renderLog(command);
        sendCommand(statusEl, command);
    })
}

/**
 * 
 * @param {HTMLElement} statueEl
 * @param {object} data 
 */
async function sendCommand(statueEl, data) {
    if(!statueEl || !data) return;

    try{
        await new Promise(resolve => setTimeout(resolve, 3000));
        updateStatus(statueEl, 'confirmed');
    }catch (err) {
        updateStatus(statueEl, 'failed');
    }
}

/**
 * @param {object} command
 * @returns {HTMLElement||null}
 */
function renderLog(command) {
    if(!command) null;

    const wrapper = root.querySelector('[data-wrapper="lamp-log"]');
    const temp = root.querySelector('[data-template="lamp-log"]');
    if(!wrapper || !temp) null;

    const tempClone = temp.content.cloneNode(true);
    const tempCloneStatus = tempClone.querySelector('[data-dash="kpi-total"]');

    tempClone.querySelector('[data-reff="title"]').textContent = command.title;
    tempCloneStatus.dataset.tone = 'warning';
    tempCloneStatus.querySelector('[data-kpi-pill="label"]').textContent = 'pending';
    tempClone.querySelector('[data-ci="icon"]').classList.add(command.detail.icon);
    tempClone.querySelector('[data-ci="title"]').textContent = command.detail.content;

    wrapper.prepend(tempClone);
    return tempCloneStatus;
}

/**
 * 
 * @param {object} event 
 * @returns {object||null}
 */
function setLog(event) {
    if(!event) return null;

    let data = {id: null, title: null, detail: {icon: null, content: null, meta: null}};
    switch(event.detail.type) {
        case 'auto':
            data.id = event.detail.id;
            data.title = `Mode Kontrol`;
            data.detail.icon = 'fa-clock';
            data.detail.content = `${timeFormat.format(event.detail.timestamp)} - mengubah Mode Kontrol menjadi ${event.detail.values.auto ? 'Otomatis' : 'Manual'}`;
            break;

        case 'mode':
            data.id = event.detail.id;
            data.title = `Lampu -  ${event.detail.values.zone === 'in' ? 'Dalam' : 'Luar'}`;
            data.detail.icon = 'fa-clock';
            data.detail.content = `${timeFormat.format(event.detail.timestamp)} - Lampu ${event.detail.values.zone === 'in' ? 'dalam' : 'luar'} ${event.detail.values.mode === 'on' ? 'nyala semua' : (event.detail.values.mode === 'off' ? 'mati semua' : 'nyala sebagian')}`;
            break;

        case 'on':
        case 'pct':
            data.id = event.detail.id;
            data.title = `Lampu ${event.detail.values.lamp.toUpperCase()} - ${event.detail.values.zone === 'in' ? 'Dalam' : 'Luar'}`;
            data.detail.icon = 'fa-clock';
            data.detail.content = `${timeFormat.format(event.detail.timestamp)} - ${event.detail.values.data.on ? 'Menyala' : 'Mati'} ${event.detail.values.data.level}%`;
            break;
            
        default:
            throw new Error('[NOT FOUND] CustomEvent type not found');
    }

    return data;
}

/**
 * 
 * @param {HTMLElement} statusEl 
 * @param {string} status 
 * @returns
 */
function updateStatus(statusEl, status) {
    if(!statusEl || status.trim() === '')  return;

    statusEl.dataset.tone = status === 'confirmed' ? 'default' : (status === 'pending' ? 'warning' : 'danger');
    statusEl.querySelector('[data-kpi-pill="label"]').textContent = status;
}