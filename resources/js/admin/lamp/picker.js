import { isLampActive, lampBus, state } from "./lamp";
import { updateLampConfig } from "../../lib/http";

let root = null;
/**
 *
 * @param {HTMLElement} root
 * @returns
 */
export function initPicker(part) {
    root = part;
    if (!root) return;

    render();
}

function render() {
    const wrappers = root.querySelectorAll("[data-part-wrapper]");
    wrappers.forEach((wrapper) => {
        let tsEl = wrapper.querySelector('[role="tri-switch"]');

        renderTs(tsEl, wrapper);
        renderLamps(wrapper);

        tsEl.addEventListener("click", () => {
            if (state.auto) return;
            hanTs(wrapper, tsEl.dataset.active);
        });

        lampBus.listen("lamp:command", (event) => {
            if (event.detail.type !== "on") return;
            renderTs(tsEl, wrapper);
        });

        lampBus.listen("lamp:command", (event) => {
            if (event.detail.type !== "auto") return;

            renderTs(tsEl, wrapper);
            renderLamps(wrapper);
        });

        lampBus.listen("lamp:command", (event) => {
            if (event.detail.type !== "mode") return;
            renderLamps(wrapper);
        });
    });
}

/**
 *
 * @param {HTMLElement} wrapper
 * @returns
 */
function renderLamps(wrapper) {
    if (!wrapper) return;

    const lamps = wrapper.querySelectorAll("[data-lamp]");

    lamps.forEach((lamp) => {
        renderLamp(lamp);

        if (lamp.dataset.eventsBound === "true") return;

        lamp.dataset.eventsBound === "true";

        lamp.addEventListener("click", async () => {
            const config = {
                zone: lamp.dataset.zone,
                lamp: lamp.dataset.lamp,
            };

            try {
                await updateLampConfig(config);

                state.zone = config.zone;
                state.lamp = config.lamp;

                lampBus.emit("lamp:command", {
                    id: crypto.randomUUID(),
                    type: "dial",
                    values: {
                        zone: lamp.dataset.zone,
                        lamp: lamp.dataset.lamp,
                    },
                    timestamp: Date.now(),
                });

                console.log("Pilihan lampu berhasil disimpan:", config);
            } catch (error) {
                console.error("Gagal menyimpan pilihan lampu:", error);
            }
        });

        lampBus.listen("lamp:command", (event) => {
            if (event.detail.type !== "pct") return;
            const zone = lamp.dataset.zone;
            const name = lamp.dataset.lamp;
            if (
                event.detail.values.zone !== zone ||
                event.detail.values.lamp !== name
            )
                return;

            const data = state.lamps[zone].lamps[name];
            renderPct(lamp, data);
        });

        lampBus.listen("lamp:command", (event) => {
            if (event.detail.type !== "on") return;
            const zone = lamp.dataset.zone;
            const name = lamp.dataset.lamp;
            if (
                event.detail.values.zone !== zone ||
                event.detail.values.lamp !== name
            )
                return;

            const data = state.lamps[zone].lamps[name];
            renderOn(lamp, data);
        });
    });
}

/**
 *
 * @param {HTMLElement} lamp
 * @returns
 */
function renderLamp(lamp) {
    if (!lamp) return;

    const zone = lamp.dataset.zone;
    const name = lamp.dataset.lamp;
    const data = state.lamps[zone].lamps[name];

    renderOnline(lamp, data);
    renderOn(lamp, data);
    renderPct(lamp, data);
}

/**
 *
 * @param {HTMLElement} lamp
 * @param {object} data
 * @param {CustomEvent} event
 * @returns
 */
function renderOnline(lamp, data, event = null) {
    if (!lamp || !data || typeof data !== "object") return;
    const onlineEl = lamp.querySelector('[data-online="lamp"]');

    // if(event && event.type !== 'on') return;
    const zone = lamp.dataset.zone;
    const name = lamp.dataset.lamp;
    if (
        event &&
        (event.detail.values.zone !== zone || event.detail.values.lamp !== name)
    )
        return;

    onlineEl.textContent = data.online ? "● online" : "● offline";
    onlineEl.dataset.tone = data.online ? "default" : "danger";
}

/**
 *
 * @param {HTMLElement} lamp
 * @param {object} data
 * @returns
 */
function renderOn(lamp, data) {
    if (!lamp || !data || typeof data !== "object") return;
    const ciTitle = lamp.querySelector('[data-ci="title"]');

    ciTitle.textContent = data.on ? "Menyala" : "Mati";
}

/**
 *
 * @param {HTMLElement} lamp
 * @param {object} data
 */
function renderPct(lamp, data) {
    if (!lamp || !data || typeof data !== "object") return;
    const pctEl = lamp.querySelector('[data-pct="lamp"]');

    pctEl.textContent = `${data.level}%`;
}

/**
 *
 * @param {HTMLElement} component
 * @param {HTMLElement} wrapper
 * @returns
 */
function renderTs(component, wrapper) {
    if (!component) return;
    component.setAttribute("aria-disabled", state.auto);
    let active = "neutral";

    !isLampsOn(wrapper.dataset.partWrapper) || (active = "on");
    !isLampsOff(wrapper.dataset.partWrapper) || (active = "off");

    component.dataset.active = active;
}

/**
 * @param {HTMLElement} wrapper
 * @param {string} active
 * @returns
 */
function hanTs(wrapper, active) {
    if (!wrapper || active.trim() === "") return;
    const zone = wrapper.dataset.partWrapper;

    switch (active) {
        case "on":
            lampsOn(zone);
            lampBus.emit("lamp:command", {
                id: crypto.randomUUID(),
                type: "mode",
                values: { zone: zone, mode: "on" },
                timestamp: Date.now(),
            });
            break;
        case "off":
            lampsOff(zone);
            lampBus.emit("lamp:command", {
                id: crypto.randomUUID(),
                type: "mode",
                values: { zone: zone, mode: "off" },
                timestamp: Date.now(),
            });
            break;
        default:
            lampsAuto(zone);
            lampBus.emit("lamp:command", {
                id: crypto.randomUUID(),
                type: "mode",
                values: { zone: zone, mode: "auto" },
                timestamp: Date.now(),
            });
    }
}

/**
 *
 * @param {string} zone
 */
function lampsAuto(zone) {
    if (zone.trim() === "") return;

    for (let [name, data] of Object.entries(state.lamps[zone].lamps)) {
        let timeOn = state.schedule[zone][name].on;
        let timeOff = state.schedule[zone][name].off;
        data.on = isLampActive(timeOn, timeOff);
    }
}

/**
 * @param {string} zone
 * @returns
 */
function lampsOn(zone) {
    if (zone.trim() === "") return;

    for (let data of Object.values(state.lamps[zone].lamps)) {
        data.on = true;
    }
}

/**
 *
 * @param {string} zone
 * @returns
 */
function lampsOff(zone) {
    if (zone.trim() === "") return;

    for (let data of Object.values(state.lamps[zone].lamps)) {
        data.on = false;
    }
}

/**
 *
 * @param {string} zone
 * @returns {boolean}
 */
function isLampsOff(zone) {
    if (zone.trim() === "") return false;

    const lamps = state.lamps[zone].lamps;
    if (!lamps) return false;

    return Object.values(lamps).every((lamp) => !lamp.on);
}

/**
 *
 * @param {string} zone
 * @returns {boolean}
 */
function isLampsOn(zone) {
    if (zone.trim() === "") return false;
    console.log(zone);

    const lamps = state.lamps[zone].lamps;
    if (!lamps) return false;

    return Object.values(lamps).every((lamp) => lamp.on);
}
