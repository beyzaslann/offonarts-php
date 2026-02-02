document.addEventListener("DOMContentLoaded", () => {
    fetch('stats.php')
        .then(res => res.json())
        .then(data => {
            document.getElementById('stat-yazi').textContent = data.yazi;
            document.getElementById('stat-resim').textContent = data.resim;
            document.getElementById('stat-uye').textContent = data.uye;
        })
        .catch(err => console.error('İstatistik verisi alınamadı:', err));
});
document.getElementById('darkToggle').addEventListener('change', function () {
    document.body.classList.toggle('dark-mode');
});