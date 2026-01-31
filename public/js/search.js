const searchIcon = document.getElementById('searchIcon');
const searchEngine = document.getElementById('searchEngine');
const rightSection = document.querySelector('.topbar .right');

searchIcon.addEventListener('click', () => {
    searchEngine.classList.toggle('active');
    if (searchEngine.classList.contains('active')) {
        rightSection.style.gap = '10px'; // Arama çubuğu açıkken
    } else {
        rightSection.style.gap = '20px'; // Arama çubuğu kapalıyken
    }
});