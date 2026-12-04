// Run with: node tests/scroll_reveal.js
const assert = require('node:assert/strict');
const fs = require('node:fs');
const vm = require('node:vm');

const script = fs.readFileSync('public/assets/js/scroll-reveal.js', 'utf8');

function run(options = {}) {
    const observed = [];
    let callback;
    function element(top) {
        const classes = new Set();
        return {
            classes,
            classList: {
                add: (...names) => names.forEach(name => classes.add(name)),
                remove: name => classes.delete(name),
            },
            getBoundingClientRect: () => ({ top }),
            addEventListener(name, handler) { if (name === 'focusin') this.focus = handler; },
        };
    }
    const visible = element(100);
    const below = element(900);
    const keyboard = element(1200);
    const window = { innerHeight: 800, matchMedia: () => ({ matches: !!options.reduced }) };
    function IntersectionObserver(handler) {
        callback = handler;
        this.observe = item => observed.push(item);
        this.unobserve = item => observed.splice(observed.indexOf(item), 1);
    }
    if (!options.unsupported) window.IntersectionObserver = IntersectionObserver;
    vm.runInNewContext(script, {
        window,
        IntersectionObserver,
        document: { querySelectorAll: () => [visible, below, keyboard] },
    });
    return { visible, below, keyboard, observed, reveal: item => callback([{ target: item, isIntersecting: true }]) };
}

const page = run();
assert.equal(page.visible.classes.size, 0, 'initially visible content remains visible');
assert.equal(page.below.classes.has('is-reveal-pending'), true);
assert.equal(page.observed.length, 2);
page.reveal(page.below);
assert.equal(page.below.classes.has('is-reveal-pending'), false);
assert.equal(page.observed.includes(page.below), false, 'revealed items stop being observed');
page.keyboard.focus();
assert.equal(page.keyboard.classes.has('is-reveal-pending'), false, 'keyboard focus reveals content');
assert.equal(page.observed.length, 0);
assert.equal(run({ reduced: true }).below.classes.size, 0);
assert.equal(run({ unsupported: true }).below.classes.size, 0);
console.log('Scroll reveal checks passed.');
