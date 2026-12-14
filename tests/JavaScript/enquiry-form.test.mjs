import { test, afterEach } from 'node:test';
import assert from 'node:assert/strict';
import { execFileSync } from 'node:child_process';
import { readFileSync } from 'node:fs';
import enquiryForm from '../../resources/js/enquiry-form.js';

const originalNavigator = Object.getOwnPropertyDescriptor(globalThis, 'navigator');
afterEach(() => {
    if (originalNavigator) Object.defineProperty(globalThis, 'navigator', originalNavigator);
    else delete globalThis.navigator;
});

function translations(locale, file) {
    return JSON.parse(execFileSync('php', ['-r', 'echo json_encode(require $argv[1]);', new URL(`../../lang/${locale}/${file}.php`, import.meta.url).pathname], { encoding: 'utf8' }));
}
const copy = Object.fromEntries(['en', 'de'].map((locale) => [locale, {
    enquiry: translations(locale, 'enquiry'), services: translations(locale, 'services'),
}]));

function fixture(locale = 'en', overrides = {}) {
    const t = copy[locale].enquiry;
    const config = {
        company: 'Test Travel Example',
        services: [{ id: 'general', label: t.options.general }, ...Object.entries(copy[locale].services.items).map(([id, value]) => ({ id, label: value.title }))],
        packages: [
            { slug: 'coast-fixture', title: locale === 'en' ? 'Coast fixture' : 'Küstenbeispiel', educational: false },
            { slug: 'school-fixture', title: locale === 'en' ? 'School fixture' : 'Schulbeispiel', educational: true },
        ],
        initialService: '', initialPackage: '', email: 'hello+travel@example.test', whatsapp: null,
        limits: { name: 100, destination: 150, period: 120, message: 1500, school: 150, representative: 100, school_period: 120, school_requirements: 1500 },
        maxPeople: 10000, labels: t.fields, validation: t.validation, messageTemplate: t.message_template,
        subjectTemplate: t.email_subject, copied: t.copied, copyFailed: t.copy_failed,
        ...overrides,
    };
    const calls = [];
    const refs = Object.fromEntries(['errors', 'review', 'handoff', 'preview'].map((ref) => [ref, {
        focus: () => calls.push(`focus:${ref}`), select: () => calls.push(`select:${ref}`),
    }]));
    const vm = Object.assign(enquiryForm(config), {
        $refs: refs, $nextTick: (fn) => fn(),
        $el: { querySelector: (selector) => ({ focus: () => calls.push(`field:${selector}`) }) },
    });
    return { vm, config, calls, t };
}

function fill(vm, service = 'general') {
    Object.assign(vm.fields, { name: 'Adult organizer', service });
}

for (const locale of ['en', 'de']) {
    test(`${locale}: minimal enquiry contains only applicable nonempty lines and focuses review`, () => {
        const { vm, calls } = fixture(locale);
        fill(vm);
        assert.equal(vm.prepare(), true);
        assert.match(vm.prepared, locale === 'en' ? /^Hello Test Travel Example,/ : /^Guten Tag Test Travel Example,/);
        assert.ok(vm.prepared.includes('Adult organizer'));
        assert.doesNotMatch(vm.prepared, /undefined|null|\{[a-z_]+\}/);
        assert.ok(!vm.prepared.includes(locale === 'en' ? 'Package:' : 'Angebot:'));
        assert.ok(!vm.prepared.includes(locale === 'en' ? 'School:' : 'Schule:'));
        assert.ok(!vm.prepared.includes(locale === 'en' ? 'Number of travellers:' : 'Anzahl der Reisenden:'));
        assert.equal(vm.channel, '');
        assert.equal(vm.handoffUrl, null);
        assert.deepEqual(calls, ['focus:review']);
    });

    for (const service of ['general', 'flight-bookings', 'hotel-reservations', 'holiday-packages', 'travel-insurance', 'travel-planning', 'visa-assistance']) {
        test(`${locale}: ${service} uses the localized service and encoded mailto`, () => {
            const { vm, config, calls } = fixture(locale);
            fill(vm, service);
            vm.fields.message = 'Anne & Bob? #sun=ü 💛\nMore details';
            vm.fields.destination = 'A&B / C?';
            vm.fields.period = 'Flexible 2027';
            vm.fields.travellers = '4';
            assert.equal(vm.prepare(), true);
            assert.ok(vm.prepared.includes(config.services.find((item) => item.id === service).label));
            vm.selectChannel('email');
            assert.equal(calls.at(-1), 'focus:handoff');
            const uri = new URL(vm.handoffUrl);
            assert.equal(uri.protocol, 'mailto:');
            assert.equal(decodeURIComponent(uri.pathname), config.email);
            assert.equal(uri.searchParams.get('body'), vm.prepared);
            assert.equal(uri.searchParams.get('subject'), vm.subject);
            assert.deepEqual([...uri.searchParams.keys()], ['subject', 'body']);
        });
    }

    test(`${locale}: selected educational package activates school fields and omits inactive travel values`, () => {
        const { vm } = fixture(locale, { initialService: 'holiday-packages', initialPackage: 'school-fixture' });
        assert.equal(vm.educational, true);
        vm.fields.name = 'Adult organizer';
        assert.equal(vm.prepare(), false);
        assert.ok(vm.errors.school && vm.errors.representative);
        Object.assign(vm.fields, {
            school: 'Example school', representative: 'Adult representative', students: '42',
            school_period: 'Summer holidays', school_requirements: 'General group planning',
            period: 'INACTIVE PERIOD', travellers: '999999999999',
        });
        assert.equal(vm.prepare(), true);
        assert.ok(vm.prepared.includes('Example school'));
        assert.ok(vm.prepared.includes('Adult representative'));
        assert.ok(vm.prepared.includes('Summer holidays'));
        assert.ok(vm.prepared.includes('General group planning'));
        assert.ok(vm.prepared.includes('42'));
        assert.ok(!vm.prepared.includes('INACTIVE PERIOD'));
        assert.ok(!vm.prepared.includes('999999999999'));
        assert.equal(vm.selectedPackage.educational, true);
    });

    test(`${locale}: school enquiry works without any published package and can return to regular mode`, () => {
        const { vm } = fixture(locale, { packages: [] });
        fill(vm);
        vm.schoolGroup = true;
        vm.contextChanged();
        assert.equal(vm.educational, true);
        Object.assign(vm.fields, { school: 'Test school', representative: 'Adult representative' });
        assert.equal(vm.prepare(), true);
        vm.schoolGroup = false;
        vm.contextChanged();
        assert.equal(vm.prepared, '');
        assert.equal(vm.educational, false);
        assert.equal(vm.prepare(), true);
        assert.ok(!vm.prepared.includes('Test school'));
        assert.ok(!vm.prepared.includes('Adult representative'));
    });

    test(`${locale}: required, service, package, length and integer bounds have localized errors`, () => {
        const { vm, t, calls } = fixture(locale);
        assert.equal(vm.prepare(), false);
        assert.ok(vm.errors.name);
        assert.equal(vm.errors.service, t.validation.service);
        assert.equal(calls.at(-1), 'focus:errors');
        fill(vm, 'holiday-packages');
        vm.fields.package = 'not-in-public-catalogue';
        assert.equal(vm.prepare(), false);
        assert.equal(vm.errors.package, t.validation.package);
        vm.fields.package = '';
        vm.fields.name = 'x'.repeat(101);
        assert.equal(vm.prepare(), false);
        assert.ok(vm.errors.name.includes('100'));
        vm.fields.name = 'x'.repeat(100);
        assert.equal(vm.prepare(), true);
        for (const number of ['0', '-1', '1.5', '1e3', '10001', 'NaN', 'Infinity']) {
            vm.fields.travellers = number;
            assert.equal(vm.prepare(), false, number);
            assert.equal(vm.errors.travellers, t.validation.number);
        }
        vm.fields.travellers = '10000';
        assert.equal(vm.prepare(), true);
        vm.fields.service = 'unsupported';
        assert.equal(vm.prepare(), false);
        assert.equal(vm.errors.service, t.validation.service);
    });

    test(`${locale}: every text limit is enforced, including active school requirements`, () => {
        const { vm, config } = fixture(locale);
        fill(vm);
        for (const field of ['destination', 'period', 'message']) {
            vm.fields[field] = 'x'.repeat(config.limits[field] + 1);
            assert.equal(vm.prepare(), false);
            assert.ok(vm.errors[field]);
            vm.fields[field] = 'x'.repeat(config.limits[field]);
            assert.equal(vm.prepare(), true);
            vm.fields[field] = '';
        }
        vm.schoolGroup = true;
        Object.assign(vm.fields, { school: 'Test school', representative: 'Adult representative' });
        for (const field of ['school', 'representative', 'school_period', 'school_requirements']) {
            const previous = vm.fields[field];
            vm.fields[field] = 'x'.repeat(config.limits[field] + 1);
            assert.equal(vm.prepare(), false);
            assert.ok(vm.errors[field]);
            vm.fields[field] = previous;
        }
        for (const number of ['0', '-4', '2.5', '10001']) {
            vm.fields.students = number;
            assert.equal(vm.prepare(), false);
            assert.ok(vm.errors.students);
        }
        vm.fields.students = '10000';
        assert.equal(vm.prepare(), true);
    });
}

test('school context changes remove errors for hidden fields and service changes clear incompatible packages', () => {
    const { vm } = fixture('en', { initialService: 'holiday-packages', initialPackage: 'school-fixture' });
    vm.prepare();
    assert.ok(vm.errors.school);
    vm.fields.service = 'flight-bookings';
    vm.serviceChanged();
    assert.equal(vm.fields.package, '');
    assert.equal(vm.educational, false);
    assert.equal(vm.errors.school, undefined);
    vm.fields.travellers = '0'; fill(vm); vm.prepare();
    assert.ok(vm.errors.travellers);
    vm.schoolGroup = true; vm.contextChanged();
    assert.equal(vm.errors.travellers, undefined);
});

test('editing invalidates preview and handoff so stale personal messages cannot be opened', () => {
    const { vm } = fixture(); fill(vm); vm.prepare(); vm.selectChannel('email');
    assert.ok(vm.handoffUrl);
    vm.fields.name = 'Changed name'; vm.changed('name');
    assert.equal(vm.prepared, ''); assert.equal(vm.channel, ''); assert.equal(vm.handoffUrl, null);
    vm.selectChannel('email'); assert.equal(vm.channel, '');
});

test('verified WhatsApp encodes the whole message and unconfigured or unsafe channels cannot create links', () => {
    const { vm } = fixture('de', { whatsapp: 'https://wa.me/491234567890' });
    fill(vm); vm.fields.message = 'a&text=OTHER # ß 💛'; vm.prepare(); vm.selectChannel('whatsapp');
    const url = new URL(vm.handoffUrl);
    assert.equal(url.origin, 'https://wa.me'); assert.equal(url.pathname, '/491234567890');
    assert.equal(url.searchParams.get('text'), vm.prepared); assert.equal(url.searchParams.size, 1);
    for (const whatsapp of [null, 'javascript:alert(1)', 'https://untrusted.example/message', 'https://wa.me/491234567890?text=other']) {
        const { vm: other } = fixture('en', { whatsapp }); fill(other); other.prepare(); other.selectChannel('whatsapp');
        assert.equal(other.handoffUrl, null);
    }
    const { vm: badEmail } = fixture('en', { email: 'bad@example.test?bcc=other@example.test' });
    fill(badEmail); badEmail.prepare(); badEmail.selectChannel('email'); assert.equal(badEmail.handoffUrl, null);
});

test('visitor text is substituted once as plain message text, never interpreted as a template', () => {
    const { vm } = fixture(); fill(vm);
    vm.fields.message = '<script>alert(1)</script> {name} $&';
    vm.prepare();
    assert.ok(vm.prepared.includes('<script>alert(1)</script> {name} $&'));
    vm.selectChannel('email'); assert.equal(new URL(vm.handoffUrl).searchParams.get('body'), vm.prepared);
});

test('malformed Unicode is made safe for URL encoding where the platform supports well-formed strings', () => {
    const { vm } = fixture(); fill(vm); vm.fields.message = 'Before\uD800after';
    assert.equal(vm.prepare(), true); vm.selectChannel('email');
    assert.equal(new URL(vm.handoffUrl).searchParams.get('body'), vm.prepared);
    assert.ok(vm.prepared.includes('\uFFFD'));
});

test('clipboard success is acknowledged only after the visitor-requested write succeeds', async () => {
    const writes = [];
    Object.defineProperty(globalThis, 'navigator', { configurable: true, value: { clipboard: { writeText: async (message) => writes.push(message) } } });
    const { vm, t } = fixture(); fill(vm); vm.prepare(); await vm.copyMessage();
    assert.deepEqual(writes, [vm.prepared]); assert.equal(vm.status, t.copied); assert.equal(vm.copying, false);
});

test('clipboard rejection and absence focus/select the readable message for manual copying', async () => {
    for (const clipboard of [undefined, { writeText: async () => { throw new Error('permission denied'); } }]) {
        Object.defineProperty(globalThis, 'navigator', { configurable: true, value: { clipboard } });
        const { vm, t, calls } = fixture('de'); fill(vm); vm.prepare(); await vm.copyMessage();
        assert.equal(vm.status, t.copy_failed); assert.ok(calls.includes('focus:preview')); assert.ok(calls.includes('select:preview'));
    }
});

test('a delayed clipboard response cannot acknowledge a message the visitor has already changed', async () => {
    let finish;
    Object.defineProperty(globalThis, 'navigator', { configurable: true, value: { clipboard: { writeText: () => new Promise((resolve) => { finish = resolve; }) } } });
    const { vm } = fixture(); fill(vm); vm.prepare(); const pending = vm.copyMessage();
    vm.fields.name = 'Changed'; vm.changed('name'); finish(); await pending;
    assert.equal(vm.status, ''); assert.equal(vm.prepared, '');
});

test('message preparation and channel selection do not use network, storage, navigation or analytics', async () => {
    const names = ['fetch', 'XMLHttpRequest', 'localStorage', 'sessionStorage', 'history', 'location', 'gtag', 'dataLayer'];
    const previous = Object.fromEntries(names.map((name) => [name, Object.getOwnPropertyDescriptor(globalThis, name)]));
    for (const name of names) Object.defineProperty(globalThis, name, { configurable: true, get() { throw new Error(`Prohibited access: ${name}`); } });
    Object.defineProperty(globalThis, 'navigator', { configurable: true, value: { clipboard: { writeText: async () => {} }, sendBeacon() { throw new Error('Prohibited beacon'); } } });
    try {
        const { vm } = fixture('de', { whatsapp: 'https://wa.me/491234567890' });
        fill(vm); vm.fields.message = 'Private fixture text'; assert.equal(vm.prepare(), true);
        vm.selectChannel('email'); assert.ok(vm.handoffUrl.startsWith('mailto:'));
        vm.selectChannel('whatsapp'); assert.ok(vm.handoffUrl.startsWith('https://wa.me/'));
        await vm.copyMessage();
        const source = readFileSync(new URL('../../resources/js/enquiry-form.js', import.meta.url), 'utf8');
        assert.doesNotMatch(source, /\b(fetch|XMLHttpRequest|sendBeacon|localStorage|sessionStorage|gtag|dataLayer)\b/);
    } finally {
        for (const name of names) {
            if (previous[name]) Object.defineProperty(globalThis, name, previous[name]);
            else delete globalThis[name];
        }
    }
});
