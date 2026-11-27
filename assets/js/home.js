// Panah glass di slider proof: geser satu gambar, kembali ke awal di ujung.
document.querySelectorAll('.proof-slider').forEach(function (slider) {
    var track = slider.querySelector('.proof-track');
    var prev = slider.querySelector('.proof-nav--prev');
    var next = slider.querySelector('.proof-nav--next');
    var smooth = !window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    // Kartu satu gambar tidak punya panah.
    if (!track || !prev || !next) return;

    function go(dir) {
        var w = track.clientWidth;
        var max = track.scrollWidth - w;
        var to = track.scrollLeft + dir * w;
        if (to > max + 1) to = 0;
        if (to < 0) to = max;
        track.scrollTo({ left: to, behavior: smooth ? 'smooth' : 'auto' });
    }

    prev.addEventListener('click', function () { go(-1); });
    next.addEventListener('click', function () { go(1); });
});
