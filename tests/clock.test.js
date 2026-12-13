'use strict';

const assert = require('node:assert/strict');
const fs = require('node:fs');
const path = require('node:path');
const test = require('node:test');
const vm = require('node:vm');

const source = fs.readFileSync(path.join(__dirname, '..', 'gt-global-time-script.js'), 'utf8');

function createClock(timezone, hasTime = true) {
    const time = {
        textContent: 'server time',
        attributes: {},
        setAttribute(name, value) { this.attributes[name] = value; }
    };

    return {
        time,
        getAttribute() { return timezone; },
        querySelector() { return hasTime ? time : null; }
    };
}

function start(options = {}) {
    let now = Date.parse(options.now || '2026-03-29T00:59:37.250Z');
    let nextTimer = 1;
    let formatterCount = 0;
    const clocks = options.clocks || [createClock('UTC')];
    const timers = new Map();
    const documentEvents = {};
    const windowEvents = {};
    const document = {
        readyState: options.readyState || 'complete',
        hidden: false,
        querySelector() { return clocks[0] || null; },
        querySelectorAll() { return clocks; },
        addEventListener(name, callback) { documentEvents[name] = callback; }
    };
    const window = {
        setTimeout(callback, delay) {
            const id = nextTimer++;
            timers.set(id, { callback, delay });
            return id;
        },
        clearTimeout(id) { timers.delete(id); },
        addEventListener(name, callback) { windowEvents[name] = callback; }
    };

    class ClockDate extends Date {
        constructor(...args) { super(...(args.length ? args : [now])); }
        static now() { return now; }
    }

    const instrumentedIntl = {
        DateTimeFormat: function (...args) {
            formatterCount++;
            return new Intl.DateTimeFormat(...args);
        }
    };

    vm.runInNewContext(source, {
        document,
        window,
        Intl: options.noIntl ? undefined : instrumentedIntl,
        Date: ClockDate
    });

    return {
        clocks, timers, document, documentEvents, windowEvents,
        get formatterCount() { return formatterCount; },
        setNow(value) { now = Date.parse(value); },
        runTimer(lateBy = 0) {
            assert.equal(timers.size, 1);
            const [id, timer] = timers.entries().next().value;
            timers.delete(id);
            now += timer.delay + lateBy;
            timer.callback();
        }
    };
}

test('updates immediately and synchronizes visible and machine-readable times', () => {
    const app = start();
    assert.equal(app.clocks[0].time.textContent, '00:59');
    assert.equal(app.clocks[0].time.attributes.datetime, '00:59');
    assert.equal(app.timers.size, 1);
    assert.equal(app.timers.values().next().value.delay, 22750);
});

test('ticks at the next minute rather than one minute after page load', () => {
    const app = start();
    app.runTimer();
    assert.equal(app.clocks[0].time.textContent, '01:00');
    assert.equal(app.timers.values().next().value.delay, 60000);
});

test('recalculates the boundary after a delayed callback', () => {
    const app = start();
    app.runTimer(12345);
    assert.equal(app.clocks[0].time.textContent, '01:00');
    assert.equal(app.timers.values().next().value.delay, 47655);
});

test('shares cached formatters across cities and repeated updates', () => {
    const app = start({ clocks: [createClock('UTC'), createClock('UTC'), createClock('Asia/Tokyo')] });
    assert.equal(app.formatterCount, 2);
    assert.equal(app.clocks[2].time.textContent, '09:59');
    app.runTimer();
    assert.equal(app.formatterCount, 2);
    assert.equal(app.clocks[0].time.textContent, app.clocks[1].time.textContent);
});

test('one unsupported timezone or missing time element cannot stop other clocks', () => {
    const app = start({ clocks: [createClock('Invalid/Timezone'), createClock('UTC', false), createClock('Asia/Tokyo')] });
    assert.equal(app.clocks[0].time.textContent, 'server time');
    assert.equal(app.clocks[2].time.textContent, '09:59');
    app.runTimer();
    assert.equal(app.clocks[2].time.textContent, '10:00');
    assert.equal(app.formatterCount, 2);
});

test('pauses hidden tabs and resynchronizes immediately on return', () => {
    const app = start();
    app.document.hidden = true;
    app.documentEvents.visibilitychange();
    assert.equal(app.timers.size, 0);
    app.setNow('2026-03-29T03:12:15Z');
    app.document.hidden = false;
    app.documentEvents.visibilitychange();
    assert.equal(app.clocks[0].time.textContent, '03:12');
    assert.equal(app.timers.size, 1);
    assert.equal(app.timers.values().next().value.delay, 45000);
});

test('restoring a cached page does not create duplicate update timers', () => {
    const app = start();
    app.setNow('2026-03-29T04:30:00Z');
    app.windowEvents.pageshow();
    app.windowEvents.pageshow();
    assert.equal(app.clocks[0].time.textContent, '04:30');
    assert.equal(app.timers.size, 1);
});

test('waits for DOMContentLoaded only while the document is loading', () => {
    const app = start({ readyState: 'loading' });
    assert.equal(app.clocks[0].time.textContent, 'server time');
    assert.equal(app.timers.size, 0);
    app.document.readyState = 'interactive';
    app.documentEvents.DOMContentLoaded();
    assert.equal(app.clocks[0].time.textContent, '00:59');
    assert.equal(app.timers.size, 1);
});

test('does not start a timer without Intl or clocks', () => {
    const unsupported = start({ noIntl: true });
    assert.equal(unsupported.clocks[0].time.textContent, 'server time');
    assert.equal(unsupported.timers.size, 0);
    assert.equal(start({ clocks: [] }).timers.size, 0);
});

test('uses 00, not 24, for midnight', () => {
    const app = start({ now: '2026-01-01T00:00:00Z' });
    assert.equal(app.clocks[0].time.textContent, '00:00');
});

test('follows European daylight-saving transitions', () => {
    const app = start({ now: '2026-03-29T00:59:00Z', clocks: [createClock('Europe/London')] });
    assert.equal(app.clocks[0].time.textContent, '00:59');
    app.runTimer();
    assert.equal(app.clocks[0].time.textContent, '02:00');
});

test('follows North American daylight-saving transitions', () => {
    const app = start({ now: '2026-03-08T06:59:00Z', clocks: [createClock('America/New_York')] });
    assert.equal(app.clocks[0].time.textContent, '01:59');
    app.runTimer();
    assert.equal(app.clocks[0].time.textContent, '03:00');
});
