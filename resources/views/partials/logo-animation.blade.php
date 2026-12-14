<div class="hero-logo" aria-hidden="true">
    <img src="{{ asset('graphics/logo-transparent-poster.png') }}" alt="">
    <video class="hero-logo-video" muted loop playsinline preload="none"><source src="{{ asset('graphics/logo-transparent.webm') }}" type="video/webm"></video>
</div>
@once
<script>
    document.querySelectorAll('.hero-logo').forEach(logo => {
        const video = logo.querySelector('.hero-logo-video');
        const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
        video.playbackRate = 0.7;
        function showStill() { video.classList.remove('is-playing'); logo.classList.remove('is-playing'); }
        function updateMotion() {
            if (reducedMotion.matches) { video.pause(); showStill(); }
            else { video.play().catch(showStill); }
        }
        video.addEventListener('playing', () => { video.classList.add('is-playing'); logo.classList.add('is-playing'); });
        video.addEventListener('error', showStill);
        reducedMotion.addEventListener('change', updateMotion);
        updateMotion();
    });
</script>
@endonce
