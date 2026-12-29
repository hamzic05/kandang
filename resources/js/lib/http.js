const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;

async function request(url, options = {}) {
    if (!url) {
        throw new Error("URL endpoint belum dikonfigurasi");
    }

    const response = await fetch(url, {
        ...options,
        headers: {
            Accept: "application/json",
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": csrfToken,
            ...options.headers,
        },
    });

    const result = await response.json();

    if (!response.ok) {
        throw new Error(result.message || "Request Gagal");
    }

    return result;
}

export function updateLampConfig(config) {
    return request(window.lampConfigUrl, {
        method: "PUT",
        body: JSON.stringify(config),
    });
}

export function getlampStatus() {
    return request(window.lampStatusUrl, {
        method: "GET",
    });
}

export function toggleLamp(state) {
    return request(window.lampToggleUrl, {
        method: "POST",
        body: JSON.stringify({ state }),
    });
}
