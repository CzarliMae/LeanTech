/* ╭─[ LEANTECH : SOUND LAB PREVIEW ]──────────────────────╮ */
/* ╰───────────────────────────────────────────────────────╯ */

const previewKeys = document.querySelectorAll("[data-preview-key]");

/* └─ Find Preview Key */

const getPreviewKey = (code) => {
    return document.querySelector(`[data-preview-key="${code}"]`);
};

/* └─ Activate Key */

const activatePreviewKey = (key) => {
    if (!key) {
        return;
    }

    key.classList.add("is-active");
};

/* └─ Release Key */

const releasePreviewKey = (key) => {
    if (!key) {
        return;
    }

    key.classList.remove("is-active");
};

/* └─ Physical Keyboard Input */

document.addEventListener("keydown", (event) => {
    const key = getPreviewKey(event.code);

    activatePreviewKey(key);
});

document.addEventListener("keyup", (event) => {
    const key = getPreviewKey(event.code);

    releasePreviewKey(key);
});

/* └─ Mouse / Touch Input */

previewKeys.forEach((key) => {
    key.addEventListener("pointerdown", () => {
        activatePreviewKey(key);
    });

    key.addEventListener("pointerup", () => {
        releasePreviewKey(key);
    });

    key.addEventListener("pointerleave", () => {
        releasePreviewKey(key);
    });
});
