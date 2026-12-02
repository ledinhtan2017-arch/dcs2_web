/**
 * Sport Shop – Main JavaScript
 *
 * Provides: CSRF helper, showToast(), updateCartBadge(), cart badge on load.
 */

(function () {
    'use strict';

    // ─── CSRF HELPER ─────────────────────────────────────────────────
    function getCsrfToken() {
        const meta = document.querySelector('meta[name="csrf-token"]');
        return meta ? meta.getAttribute('content') : '';
    }

    /**
     * Wrapper around fetch that auto-adds CSRF token + JSON headers.
     */
    window.apiFetch = function (url, options = {}) {
        const defaults = {
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': getCsrfToken(),
            },
            credentials: 'same-origin',
        };

        if (options.headers) {
            options.headers = { ...defaults.headers, ...options.headers };
        }

        return fetch(url, { ...defaults, ...options });
    };

    // ─── TOAST NOTIFICATIONS ─────────────────────────────────────────
    /**
     * Show a toast notification.
     * @param {string} message  Text content
     * @param {'success'|'error'} type  Toast type (default 'success')
     * @param {number} duration  Auto-dismiss in ms (default 4000)
     */
    window.showToast = function (message, type = 'success', duration = 4000) {
        const container = document.getElementById('toast-container');
        if (!container) return;

        const toast = document.createElement('div');
        toast.className = 'toast toast-' + type;
        toast.innerHTML =
            '<span>' + escapeHtml(message) + '</span>' +
            '<button class="toast-close" onclick="this.parentElement.remove()">✕</button>';
        container.appendChild(toast);

        setTimeout(function () {
            if (toast.parentElement) toast.remove();
        }, duration);
    };

    // ─── CART BADGE ──────────────────────────────────────────────────
    /**
     * Update the cart badge count in the nav.
     * @param {number} count  Number of items in the cart.
     */
    window.updateCartBadge = function (count) {
        const badge = document.getElementById('cart-count');
        if (!badge) return;

        count = parseInt(count, 10) || 0;
        badge.textContent = count;
        badge.style.display = count > 0 ? 'flex' : 'none';
    };

    /**
     * Fetch cart and update badge count on page load.
     */
    function loadCartBadge() {
        apiFetch('/api/cart')
            .then(function (res) { return res.json(); })
            .then(function (json) {
                if (json.success && json.data && json.data.items) {
                    var total = 0;
                    json.data.items.forEach(function (item) {
                        total += parseInt(item.quantity, 10) || 0;
                    });
                    updateCartBadge(total);
                }
            })
            .catch(function () { /* silently ignore */ });
    }

    // ─── FORMAT VND ──────────────────────────────────────────────────
    /**
     * Format a number as VND currency string.
     * @param {number|string} amount
     * @returns {string} e.g. "1.250.000 ₫"
     */
    window.formatVND = function (amount) {
        var num = parseInt(amount, 10) || 0;
        return num.toLocaleString('vi-VN') + ' ₫';
    };

    // ─── HTML ESCAPE ─────────────────────────────────────────────────
    function escapeHtml(text) {
        var div = document.createElement('div');
        div.appendChild(document.createTextNode(text));
        return div.innerHTML;
    }

    // ─── HOME BANNER ─────────────────────────────────────────────────
    function initHeroCarousel() {
        var hero = document.querySelector('.hero-section');
        if (!hero) return;

        var slides = hero.querySelectorAll('.hero-slide');
        var controls = hero.querySelector('.hero-controls');
        var dots = hero.querySelectorAll('.hero-dot');
        var pauseButton = hero.querySelector('.hero-pause');
        if (slides.length < 2 || !controls || dots.length !== slides.length || !pauseButton) return;

        var current = 0;
        var timer = null;
        var motionPreference = window.matchMedia('(prefers-reduced-motion: reduce)');
        var paused = motionPreference.matches;
        var hovered = false;
        var focused = false;
        var playbackVersion = 0;
        var pendingResets = [];

        function canPlay() {
            return !paused && !document.hidden;
        }

        function canAdvance() {
            return canPlay() && !hovered && !focused;
        }

        function scheduleNext(delay) {
            clearTimeout(timer);
            timer = setTimeout(function () {
                if (!canAdvance()) return;
                showSlide((current + 1) % slides.length);
                updateTimer();
            }, delay);
        }

        function showSlide(index) {
            if (index === current) return;
            var previousSlide = slides[current];
            var previousVideo = previousSlide.querySelector('.hero-video');
            if (previousVideo) {
                previousVideo.pause();
                // Keep the last frame visible until the outgoing slide has faded out.
                var previousIndex = current;
                var resetTimer;
                function finishReset(event) {
                    if (event && (event.target !== previousSlide || event.propertyName !== 'opacity')) return;
                    previousSlide.removeEventListener('transitionend', finishReset);
                    clearTimeout(resetTimer);
                    pendingResets[previousIndex] = null;
                    previousVideo.classList.remove('is-playing');
                    try { previousVideo.currentTime = 0; } catch (error) { /* metadata may not be available yet */ }
                }
                previousSlide.addEventListener('transitionend', finishReset);
                resetTimer = setTimeout(finishReset, 800);
                pendingResets[previousIndex] = function () {
                    previousSlide.removeEventListener('transitionend', finishReset);
                    clearTimeout(resetTimer);
                    pendingResets[previousIndex] = null;
                };
            }
            slides[current].classList.remove('is-active');
            slides[current].setAttribute('aria-hidden', 'true');
            slides[current].setAttribute('inert', '');
            dots[current].classList.remove('is-active');
            dots[current].removeAttribute('aria-current');
            current = index;
            if (pendingResets[current]) {
                pendingResets[current]();
                var incomingVideo = slides[current].querySelector('.hero-video');
                if (incomingVideo) {
                    incomingVideo.classList.remove('is-playing');
                    try { incomingVideo.currentTime = 0; } catch (error) { /* metadata may not be available yet */ }
                }
            }
            slides[current].classList.add('is-active');
            slides[current].removeAttribute('aria-hidden');
            slides[current].removeAttribute('inert');
            dots[current].classList.add('is-active');
            dots[current].setAttribute('aria-current', 'true');
        }

        function updateTimer() {
            clearTimeout(timer);
            timer = null;
            playbackVersion += 1;
            var version = playbackVersion;
            pauseButton.textContent = paused ? 'Phát tiếp' : 'Tạm dừng';
            var video = slides[current].querySelector('.hero-video');
            if (!canPlay()) {
                if (video) video.pause();
                return;
            }
            if (!video) {
                if (canAdvance()) scheduleNext(5000);
                return;
            }

            var restartingVideo = video.ended;
            if (restartingVideo) {
                if (canAdvance()) {
                    showSlide((current + 1) % slides.length);
                    updateTimer();
                    return;
                }
                // Keep the current banner moving while the user interacts with it.
                try { video.currentTime = 0; } catch (error) { /* metadata may not be available yet */ }
            }

            video.muted = true;
            video.loop = false;
            // Move on if the video cannot be loaded or autoplay is blocked.
            if (canAdvance() && (video.paused || video.readyState < 3)) scheduleNext(5000);
            if (!video.paused && !video.ended && !restartingVideo) return;
            try {
                var playResult = video.play();
                if (playResult && typeof playResult.catch === 'function') {
                    playResult.catch(function () {
                        if (version === playbackVersion && slides[current].contains(video) && canAdvance()) {
                            video.classList.remove('is-playing');
                            scheduleNext(5000);
                        }
                    });
                }
            } catch (error) {
                video.classList.remove('is-playing');
            }
        }

        slides.forEach(function (slide) {
            var video = slide.querySelector('.hero-video');
            if (!video) return;
            video.muted = true;
            video.loop = false;
            video.addEventListener('playing', function () {
                if (!slides[current].contains(video) || !canPlay()) {
                    video.pause();
                    return;
                }
                video.classList.add('is-playing');
                clearTimeout(timer);
                timer = null;
            });
            video.addEventListener('ended', function () {
                if (!slides[current].contains(video)) return;
                if (canAdvance()) {
                    showSlide((current + 1) % slides.length);
                    updateTimer();
                } else if (canPlay()) {
                    updateTimer();
                }
            });
            video.addEventListener('error', function () {
                video.classList.remove('is-playing');
                if (slides[current].contains(video) && canAdvance()) scheduleNext(5000);
            });
            video.addEventListener('waiting', function () {
                if (slides[current].contains(video) && canAdvance()) scheduleNext(5000);
            });
        });

        dots.forEach(function (dot, index) {
            dot.addEventListener('click', function () { showSlide(index); updateTimer(); });
        });
        pauseButton.addEventListener('click', function () { paused = !paused; updateTimer(); });
        hero.addEventListener('mouseenter', function () { hovered = true; updateTimer(); });
        hero.addEventListener('mouseleave', function () { hovered = false; updateTimer(); });
        hero.addEventListener('focusin', function () { focused = true; updateTimer(); });
        hero.addEventListener('focusout', function (event) {
            if (!hero.contains(event.relatedTarget)) { focused = false; updateTimer(); }
        });
        document.addEventListener('visibilitychange', updateTimer);
        if (motionPreference.addEventListener) {
            motionPreference.addEventListener('change', function (event) {
                paused = event.matches;
                updateTimer();
            });
        }
        controls.hidden = false;
        updateTimer();
    }

    // ─── INIT ────────────────────────────────────────────────────────
    document.addEventListener('DOMContentLoaded', function () {
        loadCartBadge();
        initHeroCarousel();
    });
})();

