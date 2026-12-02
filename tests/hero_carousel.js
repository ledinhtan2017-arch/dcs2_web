// Run with: node tests/hero_carousel.js
// A small DOM and clock exercise the actual carousel code without browser packages.
const assert = require('node:assert/strict');
const fs = require('node:fs');
const path = require('node:path');
const vm = require('node:vm');

class Element {
    constructor() {
        this.listeners = {};
        this.attributes = {};
        const classes = new Set();
        this.classList = {
            add: (...names) => names.forEach(name => classes.add(name)),
            remove: (...names) => names.forEach(name => classes.delete(name)),
            contains: name => classes.has(name),
        };
    }
    addEventListener(type, callback) { (this.listeners[type] ||= []).push(callback); }
    removeEventListener(type, callback) {
        this.listeners[type] = (this.listeners[type] || []).filter(item => item !== callback);
    }
    dispatch(type, properties = {}) {
        for (const callback of [...(this.listeners[type] || [])]) {
            callback({ target: this, ...properties });
        }
    }
    setAttribute(name, value) { this.attributes[name] = value; }
    removeAttribute(name) { delete this.attributes[name]; }
}

class Video extends Element {
    constructor() {
        super();
        this.paused = true;
        this.ended = false;
        this.readyState = 4;
        this._currentTime = 0;
    }
    get currentTime() { return this._currentTime; }
    set currentTime(value) { this._currentTime = value; if (value === 0) this.ended = false; }
    play() {
        this.paused = false;
        this.ended = false;
        this.dispatch('playing');
        return Promise.resolve();
    }
    pause() { this.paused = true; }
    finish() {
        this.paused = true;
        this.ended = true;
        this.dispatch('ended');
    }
}

function setup() {
    let now = 0;
    let nextId = 0;
    const timers = new Map();
    function setTimer(callback, delay) {
        const id = ++nextId;
        timers.set(id, { callback, due: now + delay });
        return id;
    }
    function tick(ms) {
        const end = now + ms;
        for (;;) {
            let chosen;
            for (const [id, timer] of timers) {
                if (timer.due <= end && (!chosen || timer.due < chosen.timer.due)) chosen = { id, timer };
            }
            if (!chosen) break;
            now = chosen.timer.due;
            timers.delete(chosen.id);
            chosen.timer.callback();
        }
        now = end;
    }

    const videos = [new Video(), null, new Video(), new Video()];
    const slides = videos.map(video => {
        const slide = new Element();
        slide.querySelector = selector => selector === '.hero-video' ? video : null;
        slide.contains = element => element === video;
        return slide;
    });
    const dots = slides.map(() => new Element());
    const controls = new Element();
    const pauseButton = new Element();
    const hero = new Element();
    hero.querySelector = selector => ({ '.hero-controls': controls, '.hero-pause': pauseButton })[selector] || null;
    hero.querySelectorAll = selector => ({ '.hero-slide': slides, '.hero-dot': dots })[selector] || [];
    hero.contains = element => [hero, ...slides, ...dots, pauseButton].includes(element);
    slides[0].classList.add('is-active');
    dots[0].classList.add('is-active');

    const document = new Element();
    document.hidden = false;
    document.querySelector = selector => selector === '.hero-section' ? hero : null;
    document.getElementById = () => null;
    const context = {
        document,
        setTimeout: setTimer,
        clearTimeout: id => timers.delete(id),
        fetch: () => Promise.resolve({ json: () => Promise.resolve({ success: false }) }),
        matchMedia: () => ({ matches: false, addEventListener() {} }),
    };
    context.window = context;
    vm.runInNewContext(fs.readFileSync(path.join(__dirname, '../public/assets/js/app.js'), 'utf8'), context);
    document.dispatch('DOMContentLoaded');
    return {
        videos, slides, dots, pauseButton, tick,
        active: () => slides.findIndex(slide => slide.classList.contains('is-active')),
    };
}

{
    const carousel = setup();
    assert.equal(carousel.active(), 0);
    assert.equal(carousel.videos[0].loop, false);
    carousel.tick(10000);
    assert.equal(carousel.active(), 0, 'a playing video stays visible until it ends');
    carousel.videos[0].finish();
    assert.equal(carousel.active(), 1, 'the next banner appears when the video ends');
    carousel.tick(4999);
    assert.equal(carousel.active(), 1, 'an image remains visible for five seconds');
    carousel.tick(1);
    assert.equal(carousel.active(), 2, 'an image advances after five seconds');
    carousel.videos[2].finish();
    assert.equal(carousel.active(), 3);
    carousel.videos[3].finish();
    assert.equal(carousel.active(), 0, 'the last banner wraps to the first');
    carousel.videos[0].finish();
    carousel.tick(5000);
    assert.equal(carousel.active(), 2, 'the sequence continues on the next cycle');
}

{
    const carousel = setup();
    carousel.pauseButton.dispatch('click');
    assert.equal(carousel.videos[0].paused, true, 'pause stops the current video');
    carousel.tick(10000);
    assert.equal(carousel.active(), 0);
    carousel.pauseButton.dispatch('click');
    assert.equal(carousel.videos[0].paused, false, 'resume restarts the video');
    carousel.videos[0].finish();
    carousel.pauseButton.dispatch('click');
    carousel.tick(10000);
    assert.equal(carousel.active(), 1, 'pause stops the image timer');
    carousel.pauseButton.dispatch('click');
    carousel.tick(5000);
    assert.equal(carousel.active(), 2, 'the image timer restarts after resume');
}

{
    const carousel = setup();
    carousel.videos[0].dispatch('error');
    carousel.tick(5000);
    assert.equal(carousel.active(), 1, 'a failed video does not block the carousel');
    carousel.dots[3].dispatch('click');
    assert.equal(carousel.active(), 3, 'navigation dots select the requested banner');
}

console.log('Hero carousel checks passed.');
