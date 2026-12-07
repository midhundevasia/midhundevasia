// Gallery slider for posts. Wrap figures in <div class="slider"> and this script adds
// arrows, dots, a counter and keyboard support. Without JS it stays a swipeable row.
(function () {
    function build(root) {
        var slides = Array.prototype.slice.call(root.children).filter(function (el) { return el.tagName === 'FIGURE'; });
        if (slides.length < 2) return;

        var track = document.createElement('div');
        track.className = 'slider-track';
        track.tabIndex = 0;
        track.setAttribute('aria-live', 'polite');
        slides.forEach(function (slide, i) {
            slide.className = (slide.className ? slide.className + ' ' : '') + 'slider-slide';
            slide.setAttribute('role', 'group');
            slide.setAttribute('aria-roledescription', 'slide');
            slide.setAttribute('aria-label', (i + 1) + ' of ' + slides.length);
            track.appendChild(slide);
        });

        function button(cls, label, icon) {
            var b = document.createElement('button');
            b.type = 'button';
            b.className = 'slider-btn ' + cls;
            b.setAttribute('aria-label', label);
            b.innerHTML = '<i class="bi ' + icon + '" aria-hidden="true"></i>';
            return b;
        }
        var prev = button('slider-prev', 'Previous photo', 'bi-chevron-left');
        var next = button('slider-next', 'Next photo', 'bi-chevron-right');

        var count = document.createElement('span');
        count.className = 'slider-count';
        var dots = document.createElement('div');
        dots.className = 'slider-dots';
        var dotEls = slides.map(function (_, i) {
            var d = document.createElement('button');
            d.type = 'button';
            d.setAttribute('aria-label', 'Go to photo ' + (i + 1));
            d.addEventListener('click', function () { go(i); });
            dots.appendChild(d);
            return d;
        });

        root.classList.add('is-ready');
        root.appendChild(track);
        root.appendChild(prev);
        root.appendChild(next);
        root.appendChild(count);
        root.appendChild(dots);

        var current = 0;
        function reduced() { return window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches; }
        function go(i) {
            i = Math.max(0, Math.min(slides.length - 1, i));
            track.scrollTo({ left: slides[i].offsetLeft - track.offsetLeft, behavior: reduced() ? 'auto' : 'smooth' });
        }
        function update() {
            var width = track.clientWidth || 1;
            current = Math.round(track.scrollLeft / width);
            current = Math.max(0, Math.min(slides.length - 1, current));
            prev.disabled = current === 0;
            next.disabled = current === slides.length - 1;
            count.textContent = (current + 1) + ' / ' + slides.length;
            dotEls.forEach(function (d, i) { d.setAttribute('aria-current', i === current ? 'true' : 'false'); });
        }

        prev.addEventListener('click', function () { go(current - 1); });
        next.addEventListener('click', function () { go(current + 1); });
        track.addEventListener('scroll', function () { window.requestAnimationFrame(update); }, { passive: true });
        track.addEventListener('keydown', function (e) {
            if (e.key === 'ArrowLeft') { e.preventDefault(); go(current - 1); }
            else if (e.key === 'ArrowRight') { e.preventDefault(); go(current + 1); }
            else if (e.key === 'Home') { e.preventDefault(); go(0); }
            else if (e.key === 'End') { e.preventDefault(); go(slides.length - 1); }
        });
        window.addEventListener('resize', function () { go(current); });
        update();
    }

    document.addEventListener('DOMContentLoaded', function () {
        Array.prototype.forEach.call(document.querySelectorAll('.slider'), build);
    });
})();
