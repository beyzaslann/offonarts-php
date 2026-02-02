document.addEventListener("DOMContentLoaded", function () {
    const form = document.querySelector("form");

    form.addEventListener("submit", function (e) {
        e.preventDefault();

        const overlay = document.createElement("div");
        overlay.className = "rabbit-overlay";
        overlay.innerHTML = `
            <div class="rabbit-wrapper">
                <div class="rabbit rabbit1">🐰</div>
                <div class="rabbit rabbit2">🐇<div class="bubble">Admin Paneli Açılıyor...</div></div>
                <div class="rabbit rabbit3">
                    🐰
                    
                </div>
            </div>
        `;
        document.body.appendChild(overlay);

        setTimeout(() => {
            form.submit(); 
        }, 3000);
    });
});
