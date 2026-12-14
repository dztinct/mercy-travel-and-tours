import { test, afterEach } from 'node:test';
import assert from 'node:assert/strict';
import mobileNavigation from '../../resources/js/mobile-navigation.js';

afterEach(() => { delete globalThis.window; delete globalThis.document; });

function fixture(desktop = false) {
    const events = new Map();
    const calls = [];
    const media = {
        matches: desktop,
        addEventListener: (name, callback) => events.set(name, callback),
        removeEventListener: (name, callback) => { if (events.get(name) === callback) events.delete(name); },
    };
    globalThis.window = { matchMedia: () => media };
    globalThis.document = { documentElement: { style: { overflow: 'auto' } } };
    const vm = Object.assign(mobileNavigation(), {
        $nextTick: (callback) => callback(),
        $refs: {
            dialog: {
                showModal: () => calls.push('showModal'),
                close: () => calls.push('close'),
                getBoundingClientRect: () => ({ left: 100, right: 500, top: 0, bottom: 700 }),
            },
            closeButton: { focus: () => calls.push('focus-close') },
            menuButton: { isConnected: true, focus: () => calls.push('focus-trigger') },
            brand: { isConnected: true, focus: () => calls.push('focus-brand') },
        },
    });
    vm.init();
    return { vm, calls, media, events };
}

test('opening invokes native modal focus containment, focuses close and locks scrolling', () => {
    const { vm, calls } = fixture();
    vm.openMenu();
    assert.equal(vm.menuOpen, true);
    assert.equal(document.documentElement.style.overflow, 'hidden');
    assert.deepEqual(calls, ['showModal', 'focus-close']);
    vm.openMenu();
    assert.equal(calls.filter((name) => name === 'showModal').length, 1);
});

test('Escape/cancel close handler restores prior scrolling and trigger focus', () => {
    const { vm, calls } = fixture();
    vm.openMenu(); vm.closeMenu(); vm.onClosed();
    assert.equal(vm.menuOpen, false);
    assert.equal(document.documentElement.style.overflow, 'auto');
    assert.deepEqual(calls, ['showModal', 'focus-close', 'close', 'focus-trigger']);
});

test('a native close event restores state even when not initiated by the trigger', () => {
    const { vm, calls } = fixture();
    vm.openMenu(); vm.onClosed();
    assert.equal(vm.menuOpen, false);
    assert.equal(document.documentElement.style.overflow, 'auto');
    assert.equal(calls.at(-1), 'focus-trigger');
});

test('clicking dialog content or padding does not close it; backdrop does', () => {
    const { vm } = fixture();
    vm.openMenu();
    vm.onBackdrop({ target: {}, clientX: 20, clientY: 30 });
    vm.onBackdrop({ target: vm.$refs.dialog, clientX: 150, clientY: 30 });
    assert.equal(vm.menuOpen, true);
    vm.onBackdrop({ target: vm.$refs.dialog, clientX: 30, clientY: 30 });
    assert.equal(vm.menuOpen, false);
});

test('switching to desktop closes the modal and focuses a visible header control', () => {
    const { vm, calls, media, events } = fixture();
    vm.openMenu(); media.matches = true; events.get('change')();
    assert.equal(vm.menuOpen, false);
    assert.equal(calls.at(-1), 'focus-brand');
    assert.equal(document.documentElement.style.overflow, 'auto');
});

test('desktop cannot open a hidden mobile menu; teardown removes its listener', () => {
    const { vm, calls, events } = fixture(true);
    vm.openMenu(); assert.deepEqual(calls, []);
    vm.destroy(); assert.equal(events.size, 0);
});

test('teardown while open restores scroll and tolerates a detached trigger', () => {
    const { vm, calls, events } = fixture();
    vm.openMenu(); vm.$refs.menuButton.isConnected = false; vm.destroy();
    assert.equal(document.documentElement.style.overflow, 'auto');
    assert.equal(events.size, 0);
    assert.equal(calls.includes('focus-trigger'), false);
});
