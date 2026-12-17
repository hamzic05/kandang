document.addEventListener("DOMContentLoaded", async function () {
    const zone = document.querySelector("[data-dropzone]");
    if (!zone) return;
    console.log(zone);

    const name = zone.dataset.dropzone;
    const inputImg = zone.querySelector(`#${name}`);
    const image_prevw = zone.querySelector(`[data-prevw="${name}"]`);
    const xmark = zone.querySelector("#xmark");

    if (!inputImg || !image_prevw || !xmark) return;
    if (isImgFilled(image_prevw)) changeDropZone(name, zone);
    // if(image_prevw && isImgFilled(image_prevw)) {
    //     const dataTransfer = await createDataTransferStorage(image_prevw.dataset.origin);
    //     if(!dataTransfer) return;
    //     inputImg.files = dataTransfer.files;
    //     changeDropZone(name, zone);
    // }

    inputImg.addEventListener("change", () =>
        show(inputImg.files[0], name, zone),
    );
    ["dragenter", "dragover"].forEach((ev) =>
        zone.addEventListener(ev, (e) => {
            e.preventDefault();
            zone.classList.add("border-hijau", "bg-hijau/5");
        }),
    );

    ["dragleave", "drop"].forEach((ev) =>
        zone.addEventListener(ev, (e) => {
            e.preventDefault();
            zone.classList.remove("border-hijau", "bg-hijau");
        }),
    );

    zone.addEventListener("drop", (e) => {
        inputImg.files = e.dataTransfer.files;
        show(inputImg.files[0], name, zone);
        checkCreateFields();
        console.log(inputImg.value);
    });

    zone.addEventListener("dropzone:clear", (e) =>
        dropImage(image_prevw, name, zone, xmark, e),
    );
    zone.addEventListener("dropzone:to-origin-img", (e) =>
        backOriginImage(image_prevw, name, zone, xmark, e),
    );
});

/**
 *
 * @param {URL} urlObj
 * @returns {String}
 */
const getImageNameFormUrl = (urlObj) =>
    urlObj instanceof URL ? urlObj.pathname.split("/").pop() : "";

/**
 *
 * @param {HTMLImageElement} image
 * @returns {boolean}
 */
const isImgDatasetOrigin = (image) =>
    image.dataset.origin !== "" &&
    image.dataset.origin !== null &&
    image.dataset.origin !== undefined;

/**
 * @param {HTMLImageElement} img
 * @returns {boolean}
 */
function isImgFilled(img) {
    if (
        !img ||
        !img.src ||
        img.src.trim() === "" ||
        img.src === window.location.href
    )
        return false;
    if (
        !img.src.startsWith("http://") &&
        !img.src.startsWith("https://") &&
        !img.src.startsWith("blob:")
    )
        return false;
    return true;
}

/**
 *
 * @param {String} url
 * @returns {boolean}
 */
function isValidUrl(url) {
    let isTrue = false;
    try {
        new URL(url);
        isTrue = true;
    } catch (err) {
        isTrue = false;
    }

    return isTrue;
}

/**
 *
 * @param {string} path
 * @returns {boolean}
 */
async function storageExist(path) {
    console.log(path);
    if (
        (typeof path !== "string" || path.trim() === "") &&
        !(path instanceof URL)
    )
        throw new TypeError("[INVALID] Path not meeting requirements!");

    try {
        const ress = await fetch(path, { method: "HEAD" });
        return ress.ok && ress.headers.get("content-type").startsWith("image/");
    } catch (err) {
        console.log(err);
    }
}

/**
 *
 * @param {string} value
 * @returns {boolean}
 */
function hasBaseUrl(value) {
    if (typeof value !== "string" || value.trim() === "") return false;
    return URL.canParse(value.trim());
}

/**
 *
 * @param {HTMLDivElement} parent
 * @param {String} icon
 */
function switchIcon(parent, icon) {
    if (!parent || icon.trim() === "") return;
    const iconEl = parent.querySelector(`.fa-${parent.id}`);

    if (!iconEl) return;
    iconEl.classList.remove(`fa-${parent.id}`);
    iconEl.classList.add(icon);
}

function checkCreateFields() {
    const form = document.querySelector("[data-create]");
    if (!form) return;
    form.dispatchEvent(new CustomEvent("create:fields-check"));
}

function eventImgToOrigin() {
    const form = document.querySelector("[data-edit]");
    // console.log(form);
    if (!form) return;
    form.dispatchEvent(new CustomEvent("edit:img-to-origin"));
}

/**
 * @param {File} file
 * @param {String} zonename
 * @param {HTMLElement} zone
 * @param {HTMLInputElement} inputfile
 */
function show(file, zonename, zone) {
    if (!file || file.type.startsWith("image/*")) return;
    console.log(file);
    const image = zone.querySelector(`[data-prevw="${zonename}"]`);
    const placeholder = zone.querySelector(`[data-placeholder="${zonename}"]`);
    const xmark = zone.querySelector("#xmark");

    if (!image || !placeholder || !xmark) return;
    image.src = URL.createObjectURL(file);
    image.classList.remove("hidden");
    placeholder.classList.add("hidden");

    if (isImgDatasetOrigin(image)) {
        console.log(image.dataset.origin);
        switchIcon(xmark, "fa-rotate-left");
        xmark.addEventListener(
            "click",
            async (e) => {
                await backOriginImage(image, zonename, zone, xmark, e);
                eventImgToOrigin();
            },
            { once: true },
        );
    } else {
        changeDropZone(zonename, zone);
        xmark.addEventListener(
            "click",
            (e) => {
                dropImage(image, zonename, zone, xmark, e);
                checkCreateFields();
            },
            { once: true },
        );
    }

    xmark.classList.remove("hidden");
}

/**
 * @param {HTMLImageElement} image
 * @param {String} zonename
 * @param {HTMLElement} zone
 * @param {HTMLElement} xmark
 * @param {Event} event
 */
async function backOriginImage(image, zonename, zone, xmark, event) {
    if (!image || zonename.trim() === "" || !zone || !xmark || !event) return;
    event.preventDefault();

    if (!isImgDatasetOrigin(image)) return;
    const inputImg = zone.querySelector(`#${zonename}`);
    const dataTransfer = await createDataTransferStorage(image.dataset.origin);
    inputImg.files = dataTransfer.files;
    inputImg.defaultValue = inputImg.value;
    // console.log(inputImg.files);

    image.src = image.dataset.origin;
    xmark.classList.add("hidden");
}

/**
 * @param {HTMLImageElement} image
 * @param {String} zonename
 * @param {HTMLElement} zone
 * @param {HTMLElement} xmark
 * @param {Event} event
 */
function dropImage(image, zonename, zone, xmark, event) {
    if (!image || zonename.trim() === "" || !zone || !xmark || !event) return;
    event.preventDefault();

    if (!isImgFilled(image)) return;
    console.log("test");
    URL.revokeObjectURL(image.src);
    image.src = "";
    image.classList.add("hidden");

    zone.querySelector(`#${zonename}`).value = "";
    zone.querySelector(`[data-placeholder="${zonename}"]`)?.classList.remove(
        "hidden",
    );
    zone.querySelector(`[data-placeholder="${zonename}"]`)?.classList.add(
        "flex",
    );
    xmark.classList.add("hidden");
    resetDropZone(zonename, zone);
}

/**
 * @param {String} zonename
 * @param {HTMLElement} zone
 */
function resetDropZone(zonename, zone) {
    if (!zone) return;
    const changeBtn = zone.querySelector(`[data-change-btn="${zonename}"]`);
    const wrapper = zone.querySelector(`[data-wrapper="${zonename}"]`);
    if (!changeBtn || !wrapper) return;

    changeBtn.classList.add("hidden");
    wrapper.setAttribute("for", zonename);
    wrapper.classList.add("cursor-pointer");
}

/**
 * @param {String} zonename
 * @param {HTMLElement} zone
 */
function changeDropZone(zonename, zone) {
    if (!zonename || !zone) return;
    const changeBtn = zone.querySelector(`[data-change-btn="${zonename}"]`);
    const wrapper = zone.querySelector(`[data-wrapper="${zonename}"]`);
    if (!changeBtn || !wrapper) return;

    changeBtn.classList.remove("hidden");
    wrapper.removeAttribute("for");
    wrapper.classList.remove("cursor-pointer");
}

/**
 * @param {string} path
 * @returns {Promise<DataTransfer|null>}
 */
async function createDataTransferStorage(
    path,
    baseUrl = window.location.origin,
) {
    if (typeof path !== "string" || path.trim() === "") return;
    let dataTransfer = null;
    path = hasBaseUrl(path) ? path : new URL(path, baseUrl);
    console.log(path);

    try {
        if (!(await storageExist(path)))
            throw new Error("[NOT FOUND] Image not found in storage!");
        const response = await fetch(path);
        if (!response.ok)
            throw new Error(
                `[Failed] Failed to take image\n${response.status}`,
            );

        const blob = await response.blob();
        const file = new File([blob], getImageNameFormUrl(new URL(path)), {
            type: (await blob).type,
        });

        dataTransfer = new DataTransfer();
        dataTransfer.items.add(file);
    } catch (err) {
        console.log(err);
    }

    return dataTransfer;
}
