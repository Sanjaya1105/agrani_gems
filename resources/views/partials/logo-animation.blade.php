<div class="hero-logo" aria-hidden="true">
    <img src="{{ asset('graphics/logo-transparent-poster.png') }}" alt="">
    <video class="hero-logo-video" muted @if (! ($shineAfterReveal ?? false)) loop @endif playsinline preload="none"><source src="{{ asset('graphics/logo-transparent.webm') }}" type="video/webm"></video>
    @if ($shineAfterReveal ?? false)<span class="hero-logo-shine"></span>@endif
</div>
@once
<script>
    document.querySelectorAll('.hero-logo').forEach(logo => {
        const video = logo.querySelector('.hero-logo-video');
        const shine = logo.querySelector('.hero-logo-shine');
        const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
        let revealFinished = false;
        video.playbackRate = 0.7;
        function showStill() { video.classList.remove('is-playing'); logo.classList.remove('is-playing'); }
        function updateMotion() {
            if (reducedMotion.matches) { video.pause(); showStill(); }
            else if (!revealFinished) { video.play().catch(showStill); }
        }
        video.addEventListener('playing', () => { video.classList.add('is-playing'); logo.classList.add('is-playing'); });
        video.addEventListener('error', showStill);
        if (shine) {
            video.addEventListener('ended', () => {
                revealFinished = true;
                showStill();
                logo.classList.add('has-shine');
            });
        }
        reducedMotion.addEventListener('change', updateMotion);
        updateMotion();
    });
</script>
@endonce
