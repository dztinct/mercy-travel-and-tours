import { test } from 'node:test';
import assert from 'node:assert/strict';
import faqAccordion from '../../resources/js/faq-accordion.js';

function fixture(open = false) {
    const native = { open };
    const state = Object.assign(faqAccordion(), { $el: native });
    state.init();
    return { native, state };
}

test('initial state mirrors a closed native disclosure', () => {
    assert.equal(fixture().state.expanded, false);
});

test('restored or initially open disclosures expose expanded=true', () => {
    assert.equal(fixture(true).state.expanded, true);
});

test('toggle synchronization follows native open and close without overriding it', () => {
    const { native, state } = fixture();
    native.open = true; state.sync(); assert.equal(state.expanded, true);
    native.open = false; state.sync(); assert.equal(state.expanded, false);
    assert.equal(native.open, false);
});

test('coalesced rapid toggles read the final native state rather than a stale inversion', () => {
    const { native, state } = fixture();
    native.open = true; native.open = false; native.open = true;
    state.sync(); assert.equal(state.expanded, true);
    state.sync(); assert.equal(state.expanded, true);
});

test('disclosures have independent state and do not close one another', () => {
    const first = fixture(); const second = fixture();
    first.native.open = true; first.state.sync();
    assert.equal(first.state.expanded, true); assert.equal(second.state.expanded, false);
});
