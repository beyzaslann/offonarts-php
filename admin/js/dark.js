// js/dark.js

document.addEventListener("DOMContentLoaded", function () {
    const toggle = document.getElementById("darkToggle");
    const root = document.documentElement;

    // Durumu yükle
    if (localStorage.getItem("darkMode") === "enabled") {
        root.classList.add("dark-mode");
        if (toggle) toggle.checked = true;
    }

    if (toggle) {
        toggle.addEventListener("change", function () {
            if (this.checked) {
                root.classList.add("dark-mode");
                localStorage.setItem("darkMode", "enabled");
            } else {
                root.classList.remove("dark-mode");
                localStorage.setItem("darkMode", "disabled");
            }
        });
    }
});
