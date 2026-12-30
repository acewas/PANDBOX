document.addEventListener('DOMContentLoaded', function () {
    const toggle = document.querySelector('.menu-toggle');
    const navigation = document.getElementById('primary-links');

    if (toggle && navigation) {
        toggle.addEventListener('click', function () {
            const expanded = toggle.getAttribute('aria-expanded') === 'true';
            toggle.setAttribute('aria-expanded', String(!expanded));
            navigation.classList.toggle('is-open', !expanded);
        });
    }

    const heroReel = document.querySelector('.hero-reel');
    const heroReelToggle = document.querySelector('.hero-reel-toggle');

    if (heroReel && heroReelToggle) {
        heroReelToggle.addEventListener('click', function () {
            if (heroReel.paused) {
                heroReel.play();
                heroReelToggle.setAttribute('aria-pressed', 'false');
                heroReelToggle.setAttribute('aria-label', 'Pause background video');
                heroReelToggle.innerHTML = '<i class="bi bi-pause-fill"></i><span>Pause</span>';
            } else {
                heroReel.pause();
                heroReelToggle.setAttribute('aria-pressed', 'true');
                heroReelToggle.setAttribute('aria-label', 'Play background video');
                heroReelToggle.innerHTML = '<i class="bi bi-play-fill"></i><span>Play</span>';
            }
        });
    }
});
