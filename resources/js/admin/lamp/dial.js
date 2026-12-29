import { lampBus, state } from "./lamp";
import { toggleLamp } from "../../lib/http";

let root = null;
const current = {
    zone: null,
    lamp: null,
};

/**
 *
 * @param {HTMLElement} root
 */
export function initDial(part) {
    if (!part) return;

    root = part;
    current.zone = state.zone || "in";
    current.lamp = state.lamp || "a";

    const switchEl = root.querySelector('[role="switch"]');

    render();

    switchEl.addEventListener("click", async () => {
        if (state.auto) return;
        // setOn();

        const data = state.lamps[current.zone].lamps[current.lamp];

        const previousStatus = data.on;
        const nextStatus = !previousStatus;

        switchEl.setAttribute("aria-disabled", "true");

        try {
            const response = await toggleLamp(nextStatus ? "on" : "off");

            if (response.success === false) {
                throw new Error(response.message || "Gagal mengontrol lampu");
            }

            data.on = nextStatus;

            renderSwitch(data);
            renderOn(data);

            lampBus.emit("lamp:command", {
                id: crypto.randomUUID(),
                type: "on",
                values: { zone: current.zone, lamp: current.lamp, data: data },
                timestamp: Date.now(),
            });

            console.log(
                `Lampu ${current.lamp.toUpperCase()} berhasil ${nextStatus ? "dinyalakan" : "dimatikan"}`,
            );
        } catch (error) {
            console.error("Gagal mengontrol lampu:", error);
        } finally {
            switchEl.setAttribute("aria-disabled", String(state.auto));
        }
    });

    lampBus.listen("lamp:command", (event) => {
        if (event.detail.type !== "dial") return;
        render(
            (current.zone = event.detail.values.zone),
            (current.lamp = event.detail.values.lamp),
        );
    });

    lampBus.listen("lamp:command", (event) => {
        if (event.detail.type !== "mode") return;
        if (event.detail.values.zone !== current.zone) return;

        const data = state.lamps[current.zone].lamps[current.lamp];

        renderSwitch(data);
        renderOn(data);
    });

    lampBus.listen("progresarc:command", (event) => {
        if (event.detail.type !== "pct") return;

        console.log("progresarc command");
        const values = event.detail.values;

        setPct(current.zone, current.lamp, values);

        lampBus.emit("lamp:command", {
            id: crypto.randomUUID(),
            type: "pct",
            values: {
                zone: current.zone,
                lamp: current.lamp,
                data: state.lamps[current.zone].lamps[current.lamp],
            },
            timestamp: Date.now(),
        });
    });

    lampBus.listen("arc-con:command", (event) => {
        if (event.detail.type !== "pct") return;

        const values = event.detail.values;
        const data = state.lamps[current.zone].lamps[current.lamp];

        setPct(current.zone, current.lamp, values);
        renderPct(data);

        lampBus.emit("lamp:command", {
            id: crypto.randomUUID(),
            type: "pct",
            values: {
                zone: current.zone,
                lamp: current.lamp,
                data: state.lamps[current.zone].lamps[current.lamp],
            },
            timestamp: Date.now(),
        });
    });

    lampBus.listen("lamp:command", (event) => {
        if (event.detail.type !== "auto") return;
        render();
    });
}

function render() {
    if (!current.zone || !current.lamp) return;

    const data = state.lamps?.[current.zone]?.lamps?.[current.lamp];

    if (!data) {
        console.warn("Data lampu tidak ditemukan:", current);
        return;
    }

    renderHeader(data);
    renderCi(data);
    renderProgArc(data);
}

function renderHeader(data) {
    const hTitle = root.querySelector('[data-cardv2="title"]');

    hTitle.textContent = data.label;
    renderSwitch(data);
}

/**
 * @param {object} data
 * @returns
 */
function renderCi(data) {
    const ciTitle = root.querySelector('[data-ci="title"]');

    if (!data || !ciTitle) return;
    ciTitle.textContent = state.lamps[current.zone].title;
    renderOnline(data);
}

/**
 *
 * @param {object} data
 * @returns
 */
function renderProgArc(data) {
    if (!data) return;
    renderPct(data);
    renderOn(data);
}

/**
 *
 * @param {object} data
 * @returns
 */
function renderSwitch(data) {
    const switchEl = root.querySelector('[role="switch"]');
    if (!data || !switchEl) return;

    switchEl.setAttribute("aria-disabled", state.auto);
    switchEl.setAttribute("aria-checked", data.on);
}

/**
 *
 * @param {object} data
 * @returns
 */
function renderOnline(data) {
    const onlineEl = root.querySelector('[data-online="lamp"]');

    if (!data || !onlineEl) return;
    onlineEl.textContent = data.online ? "● online" : "● offline";
    onlineEl.dataset.tone = data.online ? "default" : "danger";
}

function renderPct(data) {
    const progresArcEl = root.querySelector('[role="progresarc"]');
    const pctEl = root.querySelector('[data-stat="value"]');

    if (!data || !progresArcEl || !pctEl) return;
    progresArcEl.style.setProperty("--pct", data.level);
    pctEl.textContent = `${data.level}%`;
}

/**
 *
 * @param {object} data
 * @returns
 */
function renderOn(data) {
    const activeEl = root.querySelector('[data-stat="label"]');

    if (!data || !activeEl) return;
    activeEl.textContent = data.on ? "Menyala" : "Mati";
}

function setOnline() {}

function setOn() {
    if (!current.zone || !current.lamp) return;
    state.lamps[current.zone].lamps[current.lamp].on =
        !state.lamps[current.zone].lamps[current.lamp].on;
}

/**
 *
 * @param {string} zone
 * @param {string} lamp
 * @param {object} values
 * @returns
 */
function setPct(zone, lamp, values) {
    if (
        zone.trim() === "" ||
        lamp.trim() === "" ||
        !values ||
        typeof values !== "object"
    )
        return;

    state.lamps[zone].lamps[lamp].level = Math.round(values.pct);
}
