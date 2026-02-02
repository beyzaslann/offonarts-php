document.addEventListener("DOMContentLoaded", function () {
    const adminLink = document.getElementById("adminLink");

    if (adminLink) {
        adminLink.addEventListener("click", function (e) {
            // Sadece Ctrl tuşu basılıysa çalıştır
            if (e.ctrlKey) {
                window.location.href = adminLink.href; // AYNI sekmede aç
            }
            e.preventDefault(); // Ctrl basılı değilse hiçbir şey olmasın
        });
    }
});
