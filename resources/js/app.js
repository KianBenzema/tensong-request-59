
/* ================================================================
   TENSONG-REQUEST 59
   Main Interaction & Motion System
   Vanilla JavaScript | No Additional Libraries
================================================================ */

'use strict';

/* ================================================================
   CONFIGURATION
================================================================ */

const TS = {
    themeKey: 'tensong-theme',
    motionQuery: '(prefers-reduced-motion: reduce)',
    mobileBreakpoint: 900,
    searchMinChars: 2,
    searchDebounce: 350,
    toastDuration: 4500
};

const motionReduced = window.matchMedia(TS.motionQuery);

/* ================================================================
   THEME
================================================================ */

(function initTheme() {
    const root = document.documentElement;

    function getTheme() {
        try {
            return localStorage.getItem(TS.themeKey);
        } catch {
            return null;
        }
    }

    function saveTheme(theme) {
        try {
            localStorage.setItem(TS.themeKey, theme);
        } catch {}
    }

    function applyTheme(theme) {
        root.setAttribute('data-theme', theme);

        const button = document.getElementById('themeToggle');

        if (!button) return;

        const isDark = theme === 'dark';

        button.setAttribute(
            'aria-label',
            isDark ? 'Switch to light theme' : 'Switch to dark theme'
        );

        button.setAttribute(
            'title',
            isDark ? 'Switch to light theme' : 'Switch to dark theme'
        );

        button.setAttribute('aria-pressed', String(!isDark));
    }

    applyTheme(getTheme() === 'light' ? 'light' : 'dark');

    document.addEventListener('click', (event) => {
        if (!(event.target instanceof Element)) return;
        if (!event.target.closest('#themeToggle')) return;

        const nextTheme =
            root.getAttribute('data-theme') === 'light'
                ? 'dark'
                : 'light';

        applyTheme(nextTheme);
        saveTheme(nextTheme);
    });
})();

/* ================================================================
   DOM READY
================================================================ */

document.addEventListener('DOMContentLoaded', () => {
    injectMotionStyles();

    initNavigation();
    initFormFeedback();
    initDestination();
    initMusicSearch();
    initMessageCounter();

    initScrollReveal();
    initCardInteractions();
    initButtonInteractions();
    initInputInteractions();
    initSmoothScroll();

    initPreviewFeatures();
});

/* ================================================================
   MOTION STYLES
================================================================ */

function injectMotionStyles() {
    if (document.getElementById('ts-motion-styles')) return;

    const style = document.createElement('style');
    style.id = 'ts-motion-styles';

    style.textContent = `
        @keyframes ts-page-enter {
            from {
                opacity: 0;
                transform: translateY(9px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes ts-reveal-up {
            from {
                opacity: 0;
                transform: translateY(18px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes ts-reveal-scale {
            from {
                opacity: 0;
                transform: translateY(10px) scale(.975);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        @keyframes ts-ripple {
            from {
                transform: scale(0);
                opacity: .18;
            }
            to {
                transform: scale(4);
                opacity: 0;
            }
        }

        @keyframes ts-toast-in {
            from {
                opacity: 0;
                transform: translateY(12px) scale(.98);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        @keyframes ts-toast-out {
            from {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
            to {
                opacity: 0;
                transform: translateY(8px) scale(.98);
            }
        }

        @keyframes ts-photo-in {
            from {
                opacity: 0;
                transform: scale(.94);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        @keyframes ts-loading {
            0%, 100% {
                opacity: 1;
            }
            50% {
                opacity: .5;
            }
        }

        body.ts-page-ready main,
        body.ts-page-ready .main-content {
            animation: ts-page-enter .45s cubic-bezier(.2,.7,.2,1) both;
        }

        .ts-reveal {
            opacity: 0;
            transform: translateY(18px);
            transition:
                opacity .55s cubic-bezier(.2,.7,.2,1),
                transform .55s cubic-bezier(.2,.7,.2,1);
        }

        .ts-reveal.ts-visible {
            opacity: 1;
            transform: translateY(0);
        }

        .ts-reveal-scale {
            transform: translateY(10px) scale(.975);
        }

        .ts-reveal-scale.ts-visible {
            transform: translateY(0) scale(1);
        }

        .ts-hover-card {
            transition:
                transform .28s cubic-bezier(.2,.7,.2,1),
                box-shadow .28s ease,
                border-color .28s ease;
        }

        .ts-hover-button {
            transition:
                transform .2s ease,
                filter .2s ease;
        }

        @media (hover: hover) and (pointer: fine) {
            .ts-hover-card:hover {
                transform: translateY(-3px);
            }

            .ts-hover-button:hover {
                transform: translateY(-1px);
                filter: brightness(1.035);
            }
        }

        .ts-ripple-target {
            position: relative;
            isolation: isolate;
        }

        .ts-ripple-effect {
            position: absolute;
            width: 20px;
            height: 20px;
            left: var(--ts-ripple-x);
            top: var(--ts-ripple-y);
            border-radius: 50%;
            background: currentColor;
            pointer-events: none;
            opacity: .2;
            transform: scale(0);
            animation: ts-ripple .55s ease-out forwards;
            z-index: 2;
        }

        .ts-input-focus {
            transition:
                border-color .22s ease,
                box-shadow .22s ease,
                background-color .22s ease;
        }

        .ts-toast-enter {
            animation: ts-toast-in .32s cubic-bezier(.2,.7,.2,1) both;
        }

        .ts-toast-exit {
            animation: ts-toast-out .25s ease both;
        }

        .ts-search-result {
            animation: ts-reveal-up .35s cubic-bezier(.2,.7,.2,1) both;
        }

        .ts-photo-enter {
            animation: ts-photo-in .32s cubic-bezier(.2,.7,.2,1) both;
        }

        .ts-loading-pulse {
            animation: ts-loading 1.2s ease-in-out infinite;
        }

        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                scroll-behavior: auto !important;
                animation-duration: .01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: .01ms !important;
            }

            .ts-reveal,
            .ts-reveal-scale {
                opacity: 1 !important;
                transform: none !important;
            }
        }
    `;

    document.head.appendChild(style);
    document.body.classList.add('ts-page-ready');
}

/* ================================================================
   SCROLL REVEAL
================================================================ */

function initScrollReveal() {
    const selectors = [
        '.page-header',
        '.content-card',
        '.stat-card',
        '.event-card',
        '.event-history-card',
        '.played-song-row',
        '.request-card',
        '.queue-item',
        '.profile-card',
        '.dashboard-card',
        '.notification-card',
        '.music-result-card',
        '.form-card'
    ];

    const elements = document.querySelectorAll(selectors.join(', '));

    if (!elements.length) return;

    if (motionReduced.matches || !('IntersectionObserver' in window)) {
        elements.forEach((element) => {
            element.classList.add('ts-visible');
        });
        return;
    }

    const observer = new IntersectionObserver((entries, currentObserver) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) return;

            entry.target.classList.add('ts-visible');
            currentObserver.unobserve(entry.target);
        });
    }, {
        threshold: 0.06,
        rootMargin: '0px 0px -28px 0px'
    });

    elements.forEach((element, index) => {
        if (element.closest('[data-no-reveal]')) return;

        element.classList.add('ts-reveal');

        if (element.matches(
            '.stat-card, .event-card, .event-history-card'
        )) {
            element.classList.add('ts-reveal-scale');
        }

        element.style.transitionDelay =
            `${Math.min(index % 5, 4) * 55}ms`;

        observer.observe(element);
    });
}

/* ================================================================
   CARD INTERACTIONS
================================================================ */

function initCardInteractions() {
    const cards = document.querySelectorAll(`
        .stat-card,
        .event-card,
        .event-history-card,
        .content-card,
        .dashboard-card,
        .notification-card
    `);

    cards.forEach((card) => {
        card.classList.add('ts-hover-card');
    });
}

/* ================================================================
   BUTTON INTERACTIONS
================================================================ */

function initButtonInteractions() {
    const selector = 'button, .button, .icon-button';

    document.querySelectorAll(selector).forEach((button) => {
        button.classList.add('ts-hover-button');
        button.classList.add('ts-ripple-target');
    });

    document.addEventListener('pointerdown', (event) => {
        if (!(event.target instanceof Element)) return;

        const button = event.target.closest(selector);

        if (!button || button.disabled) return;
        if (motionReduced.matches) return;

        const rect = button.getBoundingClientRect();

        const ripple = document.createElement('span');
        ripple.className = 'ts-ripple-effect';

        ripple.style.setProperty(
            '--ts-ripple-x',
            `${event.clientX - rect.left - 10}px`
        );

        ripple.style.setProperty(
            '--ts-ripple-y',
            `${event.clientY - rect.top - 10}px`
        );

        button.appendChild(ripple);

        ripple.addEventListener('animationend', () => {
            ripple.remove();
        }, { once: true });
    });
}

/* ================================================================
   INPUT INTERACTIONS
================================================================ */

function initInputInteractions() {
    const fields = document.querySelectorAll(`
        input:not([type="hidden"]),
        textarea,
        select
    `);

    fields.forEach((field) => {
        field.classList.add('ts-input-focus');
    });
}

/* ================================================================
   SMOOTH SCROLL
================================================================ */

function initSmoothScroll() {
    document.addEventListener('click', (event) => {
        if (!(event.target instanceof Element)) return;

        const link = event.target.closest('a[href^="#"]');

        if (!link) return;

        const targetId = link.getAttribute('href');

        if (!targetId || targetId === '#') return;

        let target;

        try {
            target = document.querySelector(targetId);
        } catch {
            return;
        }

        if (!target) return;

        event.preventDefault();

        target.scrollIntoView({
            behavior: motionReduced.matches ? 'auto' : 'smooth',
            block: 'start'
        });
    });
}

/* ================================================================
   NAVIGATION
================================================================ */

function initNavigation() {
    const body = document.body;
    const toggle = document.getElementById('menuToggle');
    const overlay = document.getElementById('mobileOverlay');
    const sidebar = document.getElementById('sidebar');

    if (!toggle || !sidebar) return;

    function setOpen(open) {
        body.classList.toggle('nav-open', open);

        toggle.setAttribute('aria-expanded', String(open));
        toggle.setAttribute(
            'aria-label',
            open ? 'Tutup menu' : 'Buka menu'
        );

        if (overlay) {
            overlay.setAttribute('aria-hidden', String(!open));
        }
    }

    toggle.addEventListener('click', () => {
        setOpen(!body.classList.contains('nav-open'));
    });

    overlay?.addEventListener('click', () => setOpen(false));

    sidebar.querySelectorAll('a').forEach((link) => {
        link.addEventListener('click', () => setOpen(false));
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') setOpen(false);
    });

    window.addEventListener('resize', () => {
        if (window.innerWidth > TS.mobileBreakpoint) {
            setOpen(false);
        }
    });
}

/* ================================================================
   FORM FEEDBACK
================================================================ */

function initFormFeedback() {
    document.addEventListener('submit', (event) => {
        const form = event.target;

        if (!(form instanceof HTMLFormElement)) return;

        const message = form.getAttribute('data-confirm');

        if (message && !window.confirm(message)) {
            event.preventDefault();
            return;
        }

        if (event.defaultPrevented) return;

        form.querySelectorAll(
            'button[type="submit"], button:not([type])'
        ).forEach((button) => {
            button.classList.add('is-loading');
            button.setAttribute('aria-busy', 'true');
        });
    });

    window.addEventListener('pageshow', (event) => {
        if (!event.persisted) return;

        document.querySelectorAll('.is-loading').forEach((button) => {
            button.classList.remove('is-loading');
            button.removeAttribute('aria-busy');
        });
    });
}

/* ================================================================
   MESSAGE COUNTER
================================================================ */

function initMessageCounter() {
    const message = document.getElementById('message');
    const counter = document.getElementById('messageCount');

    if (!message || !counter) return;

    function update() {
        counter.textContent =
            `${message.value.length} / ${message.maxLength}`;
    }

    message.addEventListener('input', update);
    update();
}

/* ================================================================
   DESTINATION
================================================================ */

function initDestination() {
    const eventField = document.getElementById('eventField');

    if (!eventField) return;

    const eventSelect = document.getElementById('event_id');
    const radios = document.querySelectorAll(
        'input[name="destination"]'
    );

    function sync() {
        const checked = document.querySelector(
            'input[name="destination"]:checked'
        );

        const isEvent = checked?.value === 'event';
        const wasVisible = getComputedStyle(eventField).display !== 'none';

        eventField.style.display = isEvent ? '' : 'none';

        if (isEvent && !wasVisible && !motionReduced.matches) {
            eventField.animate([
                {
                    opacity: 0,
                    transform: 'translateY(-7px)'
                },
                {
                    opacity: 1,
                    transform: 'translateY(0)'
                }
            ], {
                duration: 260,
                easing: 'cubic-bezier(.2,.7,.2,1)'
            });
        }

        if (eventSelect) {
            eventSelect.required = Boolean(isEvent);

            if (!isEvent) {
                eventSelect.value = '';
            }
        }
    }

    radios.forEach((radio) => {
        radio.addEventListener('change', sync);
    });

    sync();
}

/* ================================================================
   MUSIC SEARCH
================================================================ */

function initMusicSearch() {
    const input = document.getElementById('musicSearchInput');

    if (!input) return;

    const searchUrl = input.dataset.searchUrl;

    const statusBox = document.getElementById('musicSearchStatus');
    const statusText = statusBox?.querySelector('p');
    const resultsBox = document.getElementById('musicSearchResults');
    const selectedBox = document.getElementById('selectedSong');
    const clearBtn = document.getElementById('clearSelectedSong');

    const field = (id) => document.getElementById(id);

    const titleInput = field('song_title');
    const artistInput = field('artist');
    const linkInput = field('music_link');

    const hidden = {
        provider: field('music_provider'),
        trackId: field('provider_track_id'),
        album: field('album_name'),
        artwork: field('album_artwork_url'),
        spotify: field('spotify_url'),
        duration: field('duration_ms')
    };

    if (!searchUrl || !titleInput || !artistInput) return;

    let timer = null;
    let controller = null;
    let applying = false;

    function setStatus(message) {
        if (statusText) statusText.textContent = message;
    }

    function safeHttpsUrl(value) {
        if (typeof value !== 'string') return '';

        try {
            const url = new URL(value);
            return url.protocol === 'https:' ? url.href : '';
        } catch {
            return '';
        }
    }

    function setHidden(key, value) {
        if (hidden[key]) {
            hidden[key].value = value;
        }
    }

    function resetHidden() {
        setHidden('provider', 'manual');
        setHidden('trackId', '');
        setHidden('album', '');
        setHidden('artwork', '');
        setHidden('spotify', '');
        setHidden('duration', '');
    }

    function normalize(raw) {
        const artists = raw.artists;

        const artist = raw.artist ||
            (
                Array.isArray(artists)
                    ? artists.map((item) => (
                        typeof item === 'string'
                            ? item
                            : item?.name
                    )).filter(Boolean).join(', ')
                    : artists
            ) || '';

        return {
            title: raw.title || raw.song_title || raw.name || '',
            artist: String(artist),

            album: raw.album_name ||
                (
                    typeof raw.album === 'string'
                        ? raw.album
                        : raw.album?.name
                ) || '',

            artwork: safeHttpsUrl(
                raw.album_artwork_url ||
                raw.artwork_url ||
                raw.artwork ||
                raw.image ||
                raw.cover ||
                ''
            ),

            provider: raw.provider || raw.music_provider || 'spotify',

            trackId: String(
                raw.provider_track_id ||
                raw.track_id ||
                raw.id ||
                ''
            ),

            spotifyUrl: safeHttpsUrl(raw.spotify_url || ''),

            musicLink: safeHttpsUrl(
                raw.music_link ||
                raw.url ||
                raw.external_url ||
                raw.spotify_url ||
                ''
            ),

            duration: raw.duration_ms || raw.duration || ''
        };
    }

    function extractTracks(payload) {
        if (Array.isArray(payload)) return payload;
        if (!payload || typeof payload !== 'object') return [];

        const tracks = payload.data ||
            payload.results ||
            payload.tracks ||
            payload.items ||
            [];

        return Array.isArray(tracks) ? tracks : [];
    }

    function animateSelected() {
        if (!selectedBox) return;

        selectedBox.hidden = false;

        if (!motionReduced.matches) {
            selectedBox.animate([
                {
                    opacity: 0,
                    transform: 'translateY(8px)'
                },
                {
                    opacity: 1,
                    transform: 'translateY(0)'
                }
            ], {
                duration: 260,
                easing: 'cubic-bezier(.2,.7,.2,1)'
            });
        }
    }

    function showSelected(track) {
        if (!selectedBox) return;

        const image = field('selectedSongArtwork');
        const title = field('selectedSongTitle');
        const artist = field('selectedSongArtist');
        const provider = field('selectedSongProvider');

        if (image) {
            if (track.artwork) {
                image.src = track.artwork;
                image.hidden = false;
                image.referrerPolicy = 'no-referrer';
                image.classList.remove('ts-photo-enter');

                if (!motionReduced.matches) {
                    void image.offsetWidth;
                    image.classList.add('ts-photo-enter');
                }
            } else {
                image.removeAttribute('src');
                image.hidden = true;
            }
        }

        if (title) title.textContent = track.title;
        if (artist) artist.textContent = track.artist;

        if (provider) {
            provider.textContent =
                track.provider === 'spotify' ? 'Spotify' : 'iTunes';
        }

        animateSelected();
    }

    function hideSelected() {
        if (selectedBox) selectedBox.hidden = true;
    }

    function selectTrack(track) {
        applying = true;

        titleInput.value = track.title;
        artistInput.value = track.artist;

        if (linkInput && track.musicLink) {
            linkInput.value = track.musicLink;
        }

        setHidden('provider', track.provider);
        setHidden('trackId', track.trackId);
        setHidden('album', track.album);
        setHidden('artwork', track.artwork);
        setHidden('spotify', track.spotifyUrl);
        setHidden('duration', track.duration);

        applying = false;

        showSelected(track);

        resultsBox?.replaceChildren();
        input.value = '';

        setStatus(
            'Song selected. You can still edit the details below.'
        );
    }

    function clearSelection() {
        applying = true;

        titleInput.value = '';
        artistInput.value = '';

        applying = false;

        resetHidden();
        hideSelected();

        setStatus('Start typing to see matching songs.');
        input.focus();
    }

    function render(tracks) {
        if (!resultsBox) return;

        resultsBox.replaceChildren();

        tracks.forEach((raw, index) => {
            const track = normalize(raw);

            if (!track.title) return;

            const button = document.createElement('button');
            button.type = 'button';

            button.setAttribute(
                'aria-label',
                `Select ${track.title} by ${track.artist}`
            );

            if (track.artwork) {
                const image = document.createElement('img');

                image.src = track.artwork;
                image.alt = '';
                image.loading = 'lazy';
                image.referrerPolicy = 'no-referrer';

                button.appendChild(image);
            }

            const text = document.createElement('div');

            const title = document.createElement('strong');
            title.textContent = track.title;

            const artist = document.createElement('span');
            artist.textContent = track.artist;

            text.append(title, artist);

            if (track.album) {
                const album = document.createElement('small');
                album.textContent = track.album;
                text.appendChild(album);
            }

            button.appendChild(text);
            button.classList.add('ts-search-result');

            if (!motionReduced.matches) {
                button.style.animationDelay =
                    `${Math.min(index, 6) * 40}ms`;
            }

            button.addEventListener('click', () => {
                selectTrack(track);
            });

            resultsBox.appendChild(button);
        });

        setStatus(
            resultsBox.children.length
                ? `${resultsBox.children.length} results. Choose one to fill in the details.`
                : 'No songs found. Try another title, or enter the details below.'
        );
    }

    async function search(query) {
        controller?.abort();

        const currentController = new AbortController();
        controller = currentController;

        setStatus('Searching...');

        input.setAttribute('aria-busy', 'true');
        statusBox?.classList.add('ts-loading-pulse');

        try {
            const url = new URL(searchUrl, window.location.origin);

            url.searchParams.set('q', query);
            url.searchParams.set('query', query);

            const response = await fetch(url, {
                signal: currentController.signal,
                credentials: 'same-origin',
                headers: {
                    Accept: 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });

            if (response.status === 401 || response.status === 419) {
                setStatus(
                    'Your session expired. Reload the page and log in again.'
                );
                return;
            }

            if (!response.ok) {
                throw new Error(`HTTP ${response.status}`);
            }

            const payload = await response.json();

            if (payload?.success === false) {
                throw new Error(
                    payload.message || 'Search is unavailable.'
                );
            }

            if (controller !== currentController) return;

            render(extractTracks(payload));

        } catch (error) {
            if (error.name === 'AbortError') return;

            if (controller !== currentController) return;

            resultsBox?.replaceChildren();

            setStatus(
                'Search is unavailable right now. You can enter the details below.'
            );

        } finally {
            if (controller === currentController) {
                input.removeAttribute('aria-busy');
                statusBox?.classList.remove('ts-loading-pulse');
            }
        }
    }

    input.addEventListener('input', () => {
        clearTimeout(timer);

        const query = input.value.trim();

        if (query.length < TS.searchMinChars) {
            controller?.abort();
            controller = null;

            input.removeAttribute('aria-busy');
            statusBox?.classList.remove('ts-loading-pulse');

            resultsBox?.replaceChildren();

            setStatus('Start typing to see matching songs.');
            return;
        }

        timer = setTimeout(() => {
            search(query);
        }, TS.searchDebounce);
    });

    input.addEventListener('keydown', (event) => {
        if (event.key !== 'Enter') return;

        event.preventDefault();
        clearTimeout(timer);

        const query = input.value.trim();

        if (query.length >= TS.searchMinChars) {
            search(query);
        }
    });

    clearBtn?.addEventListener('click', clearSelection);

    [titleInput, artistInput].forEach((element) => {
        element.addEventListener('input', () => {
            if (applying || hidden.provider?.value === 'manual') return;

            resetHidden();
            hideSelected();

            setStatus(
                'You changed the details, so the Spotify match was removed.'
            );
        });
    });

    if (hidden.trackId?.value && titleInput.value) {
        showSelected({
            title: titleInput.value,
            artist: artistInput.value,
            artwork: safeHttpsUrl(hidden.artwork?.value || ''),
            provider: hidden.provider?.value || 'manual'
        });
    }
}

/* ================================================================
   TOAST
================================================================ */

function showPreviewToast(
    message,
    title = 'Backend connection pending'
) {
    let toast = document.getElementById('uiPreviewToast');

    if (!toast) {
        toast = document.createElement('div');
        toast.id = 'uiPreviewToast';
        toast.className = 'ui-preview-toast';

        toast.setAttribute('role', 'status');
        toast.setAttribute('aria-live', 'polite');

        document.body.appendChild(toast);
    }

    clearTimeout(toast._exitTimer);
    clearTimeout(toast._removeTimer);

    toast.replaceChildren();

    const heading = document.createElement('strong');
    heading.textContent = title;

    const body = document.createElement('span');
    body.textContent = message;

    toast.append(heading, body);

    toast.classList.remove('ts-toast-exit');
    toast.classList.add('ts-toast-enter');

    toast._exitTimer = setTimeout(() => {
        toast.classList.remove('ts-toast-enter');
        toast.classList.add('ts-toast-exit');

        toast._removeTimer = setTimeout(() => {
            toast.remove();
        }, 280);
    }, TS.toastDuration);
}

/* ================================================================
   PREVIEW FEATURES
================================================================ */

function initPreviewFeatures() {
    document.querySelectorAll('button[data-ui-preview]').forEach((control) => {
        control.addEventListener('click', (event) => {
            event.preventDefault();

            const confirmation = control.dataset.confirmPreview;

            if (confirmation && !window.confirm(confirmation)) {
                return;
            }

            showPreviewToast(
                control.dataset.uiPreview ||
                'This action will be connected in the backend phase.'
            );
        });
    });

    const photoInput = document.getElementById('profile_photo');
    const photoPreview = document.getElementById('profilePhotoPreview');
    const initial = document.getElementById('profileInitial');

    if (photoInput && photoPreview) {
        photoInput.addEventListener('change', () => {
            const file = photoInput.files?.[0];

            if (!file) {
                photoPreview.hidden = true;

                if (initial) initial.hidden = false;
                return;
            }

            if (!file.type.startsWith('image/')) {
                photoInput.value = '';

                showPreviewToast(
                    'Choose a valid image file.',
                    'Unsupported file'
                );

                return;
            }

            const reader = new FileReader();

            reader.onload = () => {
                photoPreview.src = reader.result;
                photoPreview.hidden = false;

                photoPreview.classList.remove('ts-photo-enter');

                if (!motionReduced.matches) {
                    void photoPreview.offsetWidth;
                    photoPreview.classList.add('ts-photo-enter');
                }

                if (initial) initial.hidden = true;
            };

            reader.readAsDataURL(file);
        });
    }

    const profileForm = document.querySelector(
        'form[data-ui-preview]'
    );

    if (profileForm) {
        profileForm.addEventListener('submit', (event) => {
            event.preventDefault();

            showPreviewToast(
                profileForm.dataset.uiPreview ||
                'Profile saving is not connected yet.'
            );
        });
    }
}
