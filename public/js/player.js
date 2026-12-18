(function () {
    const frame = document.getElementById('player-frame');
    const video = document.getElementById('player-video');
    const buttons = document.querySelectorAll('.server-btn');

    if (!frame || !video || !buttons.length) {
        return;
    }

    let hls;

    function stopFile() {
        video.pause();
        if (hls) {
            hls.destroy();
            hls = null;
        }
        video.removeAttribute('src');
        video.load();
    }

    function play(button) {
        buttons.forEach((item) => {
            item.classList.remove('is-active');
            item.setAttribute('aria-selected', 'false');
        });
        button.classList.add('is-active');
        button.setAttribute('aria-selected', 'true');

        const url = button.dataset.url;
        const mode = button.dataset.mode;

        if (mode === 'embed') {
            stopFile();
            video.hidden = true;
            frame.hidden = false;
            frame.src = url;
            return;
        }

        frame.hidden = true;
        frame.src = 'about:blank';
        video.hidden = false;

        if (url.toLowerCase().includes('.m3u8') && window.Hls && window.Hls.isSupported()) {
            stopFile();
            video.hidden = false;
            hls = new window.Hls();
            hls.loadSource(url);
            hls.attachMedia(video);
        } else {
            if (hls) {
                hls.destroy();
                hls = null;
            }
            video.src = url;
        }

        video.play().catch(function () {});
    }

    buttons.forEach((button) => {
        button.addEventListener('click', function () {
            play(button);
        });
    });

    const active = document.querySelector('.server-btn.is-active');
    if (active && active.dataset.mode === 'file' && active.dataset.url.toLowerCase().includes('.m3u8')) {
        play(active);
    }
})();
