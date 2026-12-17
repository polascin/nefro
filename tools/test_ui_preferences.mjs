import assert from 'node:assert/strict';
import fs from 'node:fs';
import vm from 'node:vm';
import { fileURLToPath } from 'node:url';
import path from 'node:path';

const root = path.dirname(path.dirname(fileURLToPath(import.meta.url)));
const source = fs.readFileSync(path.join(root, 'ui-preferences.js'), 'utf8');
const key = 'nps_cookie_consent';
// Verziu odvádzame priamo zo zdroja, aby test nikdy nedivergoval od `consentVersion`
// v ui-preferences.js (a nepriamo od legal_data.php, s ktorou sa musí zhodovať).
const version = (source.match(/const consentVersion = '([^']+)'/) || [])[1];
assert.ok(version, 'consentVersion sa musí dať prečítať z ui-preferences.js');

function validConsent(timestamp = new Date().toISOString()) {
    return { necessary: true, analytics: true, marketing: true, preferences: false, timestamp, version };
}

function makeContext({
    localValue = null,
    cookieValue = null,
    rawCookieValue = null,
    cookieBlocked = false,
    cookieWriteBlocked = false,
    localWriteBlocked = false,
    gpc = false,
    pathname = '/index.php',
    search = '',
} = {}) {
    const storage = new Map();
    if (localValue !== null) storage.set(key, localValue);
    const cookies = new Map();
    if (cookieValue !== null) cookies.set(key, encodeURIComponent(cookieValue));
    if (rawCookieValue !== null) cookies.set(key, rawCookieValue);
    const appendedScripts = [];

    const localStorage = {
        getItem: name => storage.has(name) ? storage.get(name) : null,
        setItem(name, value) {
            if (localWriteBlocked) throw new Error('Zápis do localStorage je zablokovaný.');
            storage.set(name, String(value));
        },
        removeItem: name => storage.delete(name),
    };
    const document = {
        readyState: 'loading',
        addEventListener() {},
        createElement() { return {}; },
        head: { appendChild(element) { appendedScripts.push(element.src ?? ''); } },
    };
    Object.defineProperty(document, 'cookie', {
        get() {
            if (cookieBlocked) throw new Error('Úložisko cookies je zablokované.');
            return [...cookies.entries()].map(([name, value]) => `${name}=${value}`).join('; ');
        },
        set(value) {
            if (cookieBlocked || cookieWriteBlocked) throw new Error('Zápis cookies je zablokovaný.');
            const [pair, ...attributes] = String(value).split(';');
            const separator = pair.indexOf('=');
            const name = pair.slice(0, separator).trim();
            const encoded = pair.slice(separator + 1);
            if (attributes.some(attribute => attribute.trim().toLowerCase() === 'max-age=0')) {
                cookies.delete(name);
            } else {
                cookies.set(name, encoded);
            }
        },
    });

    const window = {
        location: { pathname, search, protocol: 'https:', hostname: 'nefro.polascin.net' },
        dataLayer: [],
        addEventListener() {},
        dispatchEvent(event) { this.lastConsentEvent = event; },
    };
    const context = vm.createContext({
        window,
        document,
        localStorage,
        navigator: { globalPrivacyControl: gpc },
        URLSearchParams,
        CustomEvent: class { constructor(type, options) { this.type = type; this.detail = options.detail; } },
        console: { warn() {}, error() {}, log() {} },
        setTimeout,
        clearTimeout,
        gtag(...args) { window.dataLayer.push(args); },
    });
    vm.runInContext(source, context, { filename: 'ui-preferences.js' });
    return { context, storage, cookies, appendedScripts };
}

function read(context) {
    return vm.runInContext('readStoredConsentSync()', context);
}

{
    const payload = validConsent();
    const { context } = makeContext({ localValue: JSON.stringify(payload) });
    assert.equal(read(context).analytics, true, 'platný súhlas sa musí načítať');
}

for (const payload of [
    validConsent(new Date(Date.now() - 366 * 86400000).toISOString()),
    validConsent('nie-je-dátum'),
    { ...validConsent(), version: '2026-01-01' },
    validConsent(new Date(Date.now() + 6 * 60000).toISOString()),
    { ...validConsent(), analytics: 'yes' },
]) {
    const { context, storage } = makeContext({ localValue: JSON.stringify(payload) });
    assert.equal(read(context), null, 'neplatný alebo expirovaný súhlas sa musí odmietnuť');
    assert.equal(storage.has(key), false, 'neplatný localStorage záznam sa musí odstrániť');
}

{
    const payload = validConsent();
    const { context } = makeContext({ localValue: '{', cookieValue: JSON.stringify(payload) });
    assert.equal(read(context).analytics, true, 'platný cookie fallback sa musí použiť');
}

{
    const { context } = makeContext({ localValue: JSON.stringify(validConsent()), cookieBlocked: true });
    assert.equal(read(context).analytics, true, 'zablokované cookies nesmú zneplatniť voľbu v localStorage');
}

for (const cookieAccess of [{}, { cookieBlocked: true }, { cookieWriteBlocked: true }]) {
    const { context, storage, cookies } = makeContext({
        localValue: JSON.stringify(validConsent()),
        ...cookieAccess,
    });
    const element = {
        setAttribute() {},
        removeAttribute() {},
        classList: { contains: () => false },
        getBoundingClientRect: () => ({ height: 0 }),
        addEventListener() {},
    };
    context.document.body = { style: { setProperty() {} }, insertAdjacentHTML() {} };
    context.document.getElementById = () => element;
    storage.set('nefro.ambulatory.labs.v1', 'syntetická hodnota');
    cookies.set('_ga', 'syntetická-hodnota');

    const storedDenial = { ...validConsent(), analytics: false, marketing: false };
    storage.set(key, JSON.stringify(storedDenial));
    vm.runInContext('initPrivacyManager()', context);

    assert.equal(storage.has('nefro.ambulatory.labs.v1'), false,
        'pri odmietnutých preferenciách sa starý údaj odstráni aj pri blokovaných cookies');
    assert.equal(context.window.lastConsentEvent.type, 'nps:consent-changed');
    assert.equal(context.window.lastConsentEvent.detail.preferences, false);
    assert.equal(typeof context.window.openCookiePreferences, 'function');
    assert.equal(cookies.has('_ga'), Boolean(cookieAccess.cookieBlocked || cookieAccess.cookieWriteBlocked));
}

{
    const olderGrant = validConsent(new Date(Date.now() - 60000).toISOString());
    const newerDenial = { ...validConsent(), analytics: false, marketing: false };
    const { context, appendedScripts } = makeContext({
        localValue: JSON.stringify(olderGrant),
        cookieValue: JSON.stringify(newerDenial),
    });
    assert.equal(read(context).analytics, false, 'novšie odmietnutie v cookie má prednosť');
    assert.equal(context.window.npsHasConsent('marketing'), false);
    assert.equal(context.window.lastConsentEvent.detail, false);
    assert.equal(appendedScripts.length, 0);
}

{
    const olderGrant = { ...validConsent(new Date(Date.now() - 60000).toISOString()), preferences: true };
    const { context, storage, cookies } = makeContext({
        localValue: JSON.stringify(olderGrant),
        cookieValue: JSON.stringify(olderGrant),
        localWriteBlocked: true,
        cookieWriteBlocked: true,
    });
    const elements = new Map();
    context.document.body = { style: { setProperty() {} }, insertAdjacentHTML() {} };
    context.document.getElementById = id => {
        if (!elements.has(id)) {
            elements.set(id, {
                setAttribute() {},
                removeAttribute() {},
                classList: { contains: () => false, add() {}, remove() {} },
                getBoundingClientRect: () => ({ height: 0 }),
                addEventListener(type, handler) { this[type] = handler; },
                focus() {},
            });
        }
        return elements.get(id);
    };

    vm.runInContext('initPrivacyManager()', context);
    assert.equal(context.window.npsHasConsent('preferences'), true);
    elements.get('btnRejectAll').click();
    assert.equal(context.window.lastConsentEvent.detail.preferences, false);
    assert.equal(storage.get(key), JSON.stringify(olderGrant));
    assert.equal(decodeURIComponent(cookies.get(key)), JSON.stringify(olderGrant));
    for (const category of ['analytics', 'marketing', 'preferences']) {
        assert.equal(context.window.npsHasConsent(category), false, `odmietnutie platí na otvorenej stránke pre ${category}`);
    }

    context.window.openCookiePreferences();
    assert.equal(elements.get('toggleAnalytics').checked, false);
    assert.equal(elements.get('toggleMarketing').checked, false);
    assert.equal(elements.get('togglePreferences').checked, false);

    const newerGrant = { ...olderGrant, timestamp: new Date(Date.now() + 1000).toISOString() };
    storage.set(key, JSON.stringify(newerGrant));
    assert.equal(context.window.npsHasConsent('preferences'), true, 'novšia uložená voľba má prednosť');
}

{
    const olderGrant = validConsent(new Date(Date.now() - 60000).toISOString());
    const newerDenial = { ...validConsent(), analytics: false, marketing: false };
    const { context, appendedScripts } = makeContext({
        localValue: JSON.stringify(newerDenial),
        cookieValue: JSON.stringify(olderGrant),
    });
    assert.equal(read(context).analytics, false, 'novšie odmietnutie v localStorage má prednosť');
    assert.equal(appendedScripts.length, 0);
}

{
    const { context, cookies, appendedScripts } = makeContext({ rawCookieValue: '%E0%A4%A' });
    assert.equal(read(context), null, 'poškodené percentové kódovanie sa musí odmietnuť');
    assert.equal(cookies.has(key), false, 'poškodený súhlas sa musí odstrániť');
    assert.equal(context.window.npsHasConsent('analytics'), false);
    assert.equal(context.window.lastConsentEvent.detail, false);
    assert.equal(appendedScripts.length, 0);
}

{
    const payload = validConsent();
    const { context } = makeContext({ localValue: JSON.stringify(payload), gpc: true });
    const consent = read(context);
    assert.equal(consent.analytics, true, 'GPC nemení analytický súhlas');
    assert.equal(consent.marketing, false, 'GPC musí vynútiť vypnutý marketing');
}

for (const pathname of [
    '/calculator_history.php',
    '/calculator_result_print.php',
    '/profile_export.php',
    '/objednavka.php',
    '/download_publication.php',
]) {
    const payload = validConsent();
    const { context, appendedScripts } = makeContext({
        localValue: JSON.stringify(payload),
        pathname,
    });
    assert.equal(
        vm.runInContext('analyticsSuppressedForPage', context),
        true,
        `analytika musí byť potlačená na ${pathname}`,
    );
    assert.equal(appendedScripts.length, 0, `GA skript sa nesmie načítať na ${pathname}`);
}

for (const search of [
    '?result_id=123',
    '?load_id=123',
    '?compare=1%2C2',
    '?patient_id=abc',
    '?user_email=user%40example.test',
    '?reset-token=secret',
    '?birth_input=1965',
    '?birth_date=1965-06-15',
    '?t=fictional-access-token',
    '?access_token=fictional-access-token',
]) {
    const payload = validConsent();
    const { context, appendedScripts } = makeContext({
        localValue: JSON.stringify(payload),
        pathname: '/calculator_ckdpc.php',
        search,
    });
    assert.equal(
        vm.runInContext('analyticsSuppressedForPage', context),
        true,
        `analytika musí byť potlačená pre citlivé query ${search}`,
    );
    assert.equal(appendedScripts.length, 0, `GA skript sa nesmie načítať pre ${search}`);
}

{
    const payload = validConsent();
    const { context, appendedScripts } = makeContext({
        localValue: JSON.stringify(payload),
        pathname: '/calculator_ckdpc.php',
        search: '?calc=egfr&sort=desc',
    });
    assert.equal(
        vm.runInContext('analyticsSuppressedForPage', context),
        false,
        'bežné query parametre nesmú potlačiť analytiku',
    );
    assert.deepEqual(
        appendedScripts,
        ['https://www.googletagmanager.com/gtag/js?id=G-0JT5VMQ61K'],
        'po platnom analytickom súhlase sa GA na bežnej URL načíta',
    );
}

// Beh 109 / slučka 7: zatvorený cookie banner nesmie zostať v a11y strome.
assert.match(
    source,
    /function setCookieBannerVisible\(visible\)/,
    'ui-preferences.js musí mať setCookieBannerVisible pre a11y dismiss.',
);
assert.match(
    source,
    /banner\.hidden = true/,
    'zatvorený banner musí nastaviť HTML atribut hidden.',
);
assert.match(
    source,
    /banner\.setAttribute\('inert', ''\)/,
    'zatvorený banner musí nastaviť inert.',
);
assert.match(
    source,
    /bannerDismissedAttrs[\s\S]*hidden aria-hidden="true" inert/,
    'pri existujúcom súhlase sa banner musí injektovať už ako a11y-dismissed.',
);

const fallbackSource = fs.readFileSync(path.join(root, 'ui-preferences-fallback.js'), 'utf8');
assert.match(
    fallbackSource,
    /banner\.hidden = false/,
    'fallback musí pri zobrazení bannera zrušiť HTML hidden.',
);
assert.match(
    fallbackSource,
    /banner\.removeAttribute\('inert'\)/,
    'fallback musí pri zobrazení bannera zrušiť inert.',
);

// Ambulantná kalkulačka si od 23. 11. 2026 nepamätá nastavenia laboratórnych výsledkov
// (formát určuje pevná šablóna), preto nesmie zapisovať do localStorage. Starší kľúč
// sa pri odvolaní preferenčného súhlasu stále vymaže u používateľov, ktorí ho majú uložený.
const ambulatorySource = fs.readFileSync(path.join(root, 'calculator_ambulatory.js'), 'utf8');
assert.ok(
    !/localStorage/.test(ambulatorySource),
    'calculator_ambulatory.js nesmie bez súhlasu ukladať do localStorage.',
);
assert.ok(
    source.includes("localStorage.removeItem('nefro.ambulatory.labs.v1')"),
    'odvolanie preferenčného súhlasu musí vymazať staršie nastavenia laboratórnych výsledkov.',
);

console.log('ui-preferences: všetky testy prešli');
