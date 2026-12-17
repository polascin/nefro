/**
 * Komplexný Cookie Consent Banner (GDPR, CCPA) s Google Consent Mode v2
 * Autor: MUDr. Ľubomír Polaščín
 */

const consentKey = 'nps_cookie_consent';
const consentCookieMaxAgeDays = 365;
const globalPrivacyControlEnabled = typeof navigator !== 'undefined'
    && navigator.globalPrivacyControl === true;
const sensitiveAnalyticsPages = new Set([
    'verify_email.php',
    'newsletter_verify_sub.php',
    'newsletter_unsubscribe.php',
    'confirm_account_deletion.php',
    'reset_password.php',
    'profile_export.php',
    'calculator_history.php',
    'calculator_result_print.php',
    'objednavka.php',
    'download_publication.php'
]);
const sensitiveAnalyticsParameters = new Set([
    'token', 'sig', 'signature', 'secret', 'password', 'passwd',
    'csrf', 'csrftoken', 'jstoken', 'code', 'totpcode',
    'verificationtoken', 'resettoken', 'deletiontoken',
    'email', 'login', 'username', 'phone', 'mobile', 'patient',
    'birthnumber', 'patientbirthnumber', 'birthdate', 'birthinput',
    'dateofbirth', 'rodnecislo',
    'resultid', 'loadid', 'compare', 't', 'accesstoken'
]);
const sensitiveAnalyticsParameterFragments = [
    'token', 'password', 'secret', 'email', 'login', 'username',
    'phone', 'mobile', 'patient', 'birth', 'rodnecislo',
    'resultid', 'loadid'
];

function normalizeSensitiveAnalyticsParameterName(name) {
    return String(name).toLowerCase().replace(/[^a-z0-9]+/g, '');
}

function isSensitiveAnalyticsParameter(name) {
    const normalized = normalizeSensitiveAnalyticsParameterName(name);
    return normalized !== '' && (
        sensitiveAnalyticsParameters.has(normalized)
        || sensitiveAnalyticsParameterFragments.some(fragment => normalized.includes(fragment))
    );
}

const analyticsSuppressedForPage = (() => {
    try {
        const page = window.location.pathname.split('/').pop().toLowerCase();
        if (sensitiveAnalyticsPages.has(page)) {
            return true;
        }

        for (const key of new URLSearchParams(window.location.search).keys()) {
            if (isSensitiveAnalyticsParameter(key)) {
                return true;
            }
        }
    } catch (_) {
        return true;
    }

    return false;
})();

// Verzia súhlasu sa mení, keď zmenené spracúvanie vyžaduje nový súhlas.
// Musí sa zhodovať s `consentVersion` v legal_data.php. Starší súhlas
// sa po zmene verzie nepoužije a banner sa zobrazí znova.
const consentVersion = '2026-11-01';
const consentMaxAgeMs = consentCookieMaxAgeDays * 24 * 60 * 60 * 1000;
const consentFutureToleranceMs = 5 * 60 * 1000;

// Predvolené nastavenia
const defaultSettings = {
    necessary: true, // Vždy zapnuté
    analytics: false,
    marketing: false,
    preferences: false,
    timestamp: null
};

// Pomocná funkcia pre synchrónne načítanie cookie
function getCookieSync(name) {
    const escapedName = name.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
    const match = document.cookie.match(new RegExp(`(?:^|; )${escapedName}=([^;]*)`));
    return match ? decodeURIComponent(match[1]) : null;
}

// Pri zlyhaní zápisu do jedného úložiska môže novšia voľba zostať iba v druhom.
function readStoredConsentSync() {
    let consent = null;
    try {
        const fromLocalStorage = localStorage.getItem(consentKey);
        if (fromLocalStorage) {
            const parsed = JSON.parse(fromLocalStorage);
            if (isStoredConsentValid(parsed)) {
                consent = parsed;
            } else {
                localStorage.removeItem(consentKey);
            }
        }
    } catch (e) {
        // Ignorovať chyby localStorage
    }

    try {
        const cookieVal = getCookieSync(consentKey);
        if (cookieVal !== null) {
            const parsed = JSON.parse(cookieVal);
            if (!isStoredConsentValid(parsed)) {
                writeConsentCookie('', 0);
            } else if (!consent || Date.parse(parsed.timestamp) >= Date.parse(consent.timestamp)) {
                consent = parsed;
            }
        }
    } catch (e) {
        writeConsentCookie('', 0);
    }
    if (consent && globalPrivacyControlEnabled) {
        consent = { ...consent, marketing: false };
    }

    return consent;
}

const initialConsent = readStoredConsentSync() || defaultSettings;
let pageConsent = null;

function readEffectiveConsent() {
    const stored = readStoredConsentSync();
    // Zápis môže zlyhať, aj keď je staršia voľba stále čitateľná.
    if (pageConsent && isStoredConsentValid(pageConsent)
        && (!stored || Date.parse(pageConsent.timestamp) >= Date.parse(stored.timestamp))) {
        return pageConsent;
    }

    return stored;
}

// Jednotné rozhranie pre skripty, ktoré smú používať voliteľné úložisko
// až po platnom súhlase pre aktuálnu verziu zásad.
window.npsHasConsent = function (category) {
    if (category === 'necessary') {
        return true;
    }

    const consent = readEffectiveConsent();
    return Boolean(consent && consent[category] === true);
};

// Inicializácia Google Analytics 4 (Google Consent Mode v2)
window.dataLayer = window.dataLayer || [];
window.gtag = function(){ dataLayer.push(arguments); };
window.gtagInitialized = false;

function initializeGA4() {
    if (analyticsSuppressedForPage || window.gtagInitialized) {
        return;
    }
    window.gtagInitialized = true;

    const gtagScript = document.createElement('script');
    gtagScript.async = true;
    gtagScript.src = "https://www.googletagmanager.com/gtag/js?id=G-0JT5VMQ61K";
    gtagScript.onerror = function() {
        console.warn("NPS Privacy Manager: GA4 script bol zablokovaný (pravdepodobne blokovačom reklám alebo nastala chyba siete).");
    };
    document.head.appendChild(gtagScript);

    gtag('js', new Date());
    gtag('config', 'G-0JT5VMQ61K');
}

function writeConsentCookie(value, maxAge) {
    const securePart = window.location.protocol === 'https:' ? '; Secure' : '';
    try {
        document.cookie = `${consentKey}=${encodeURIComponent(value)}; Path=/; Max-Age=${maxAge}; SameSite=Lax${securePart}`;
    } catch (e) {
        // Prehliadač môže úložisko cookies blokovať.
    }
}

function isStoredConsentValid(value, nowMs = Date.now()) {
    if (!value || typeof value !== 'object' || Array.isArray(value) || value.version !== consentVersion) {
        return false;
    }
    if (value.necessary !== true
        || typeof value.analytics !== 'boolean'
        || typeof value.marketing !== 'boolean'
        || typeof value.preferences !== 'boolean') {
        return false;
    }
    const timestampMs = Date.parse(value.timestamp);
    if (!Number.isFinite(timestampMs)) {
        return false;
    }
    const ageMs = nowMs - timestampMs;
    return ageMs >= -consentFutureToleranceMs && ageMs <= consentMaxAgeMs;
}

function deleteGoogleAnalyticsCookies() {
    let cookies;
    try {
        cookies = document.cookie;
    } catch (e) {
        // Blokované cookies nesmú prerušiť spracovanie ostatných volieb.
        return;
    }

    const cookieNames = cookies
        .split(';')
        .map(part => part.split('=')[0].trim())
        .filter(name => /^_ga(?:_|$)|^_gid$|^_gat(?:_|$)/.test(name));

    if (cookieNames.length === 0) {
        return;
    }

    const hostname = window.location.hostname;
    const labels = hostname.split('.').filter(Boolean);
    const parentDomain = labels.length >= 2 && !/^\d+(?:\.\d+){3}$/.test(hostname)
        ? '.' + labels.slice(-2).join('.')
        : null;
    const domainVariants = [null, hostname, parentDomain].filter((value, index, all) =>
        value === null || all.indexOf(value) === index
    );
    const securePart = window.location.protocol === 'https:' ? '; Secure' : '';

    cookieNames.forEach(name => {
        domainVariants.forEach(domain => {
            const domainPart = domain ? `; Domain=${domain}` : '';
            try {
                document.cookie = `${name}=; Path=/; Max-Age=0; SameSite=Lax${domainPart}${securePart}`;
            } catch (e) {
                // Prehliadač môže zápis cookies blokovať aj pri povolenom čítaní.
            }
        });
    });
}

try {
    // Nastavenie defaultného súhlasu podľa uložených preferencií (zabráni strate dát pri prvom zobrazení pre vracajúcich sa návštevníkov)
    gtag('consent', 'default', {
      'ad_storage': initialConsent.marketing ? 'granted' : 'denied',
      'ad_user_data': initialConsent.marketing ? 'granted' : 'denied',
      'ad_personalization': initialConsent.marketing ? 'granted' : 'denied',
      'analytics_storage': initialConsent.analytics ? 'granted' : 'denied'
    });

    window.dispatchEvent(new CustomEvent('site:analytics-consent', { detail: initialConsent.analytics === true && !analyticsSuppressedForPage }));
    if (initialConsent.analytics || initialConsent.marketing) {
        initializeGA4();
    } else {
        deleteGoogleAnalyticsCookies();
    }
} catch (error) {
    console.warn("NPS Privacy Manager: GA4 inicializácia zlyhala.", error);
}

function initPrivacyManager() {
    const bannerId = 'cookieConsentBanner';
    const modalId = 'cookieConsentModal';

    // Načítanie súhlasu s ochranou proti chybám
    let currentConsent = null;
    let hasResponded = false;

    function persistConsent(consentData) {
        const serializedConsent = JSON.stringify(consentData);

        try {
            localStorage.setItem(consentKey, serializedConsent);
        } catch (e) {
            console.warn('NPS Privacy Manager: Nepodarilo sa uložiť nastavenia do localStorage, používam cookie fallback.', e);
        }

        // Cookie fallback zároveň drží consent dostupný aj bez localStorage.
        writeConsentCookie(serializedConsent, consentCookieMaxAgeDays * 86400);
    }

    function syncCookieBannerSpace() {
        if (!banner) {
            return;
        }

        const bannerIsVisible = !banner.hidden && !banner.classList.contains('hidden');
        const bannerHeight = bannerIsVisible ? Math.ceil(banner.getBoundingClientRect().height) : 0;
        const extraSpace = bannerIsVisible ? Math.max(32, bannerHeight + 24) : 0;

        document.body.style.setProperty('--cookie-banner-space', `${extraSpace}px`);
    }

    try {
        currentConsent = readStoredConsentSync();
        hasResponded = currentConsent !== null;
    } catch (e) {
        console.warn('NPS Privacy Manager: Prehliadač blokuje trvalé uloženie súhlasu.');
        hasResponded = false; // Vynúti aspoň snahu o zobrazenie
    }

    if (!currentConsent) {
        currentConsent = { ...defaultSettings };
    } else if (globalPrivacyControlEnabled) {
        currentConsent.marketing = false;
        persistConsent(currentConsent);
    }

    // Injektovanie HTML do body
    function injectHTML() {
        // Banner
        // Skrytý banner musí byť mimo a11y stromu (Beh 109): samotná trieda
        // `.hidden` len posunie CSS transformom a pointer-events vypne, ale
        // display ostáva flex — AT `hidden` + aria-hidden + inert to odstráni.
        const bannerDismissedAttrs = hasResponded
            ? ' class="cookie-banner hidden" hidden aria-hidden="true" inert'
            : ' class="cookie-banner" aria-hidden="false"';
        const bannerHTML = `
            <div id="${bannerId}"${bannerDismissedAttrs} role="region" aria-label="Nastavenia súkromia" aria-labelledby="cookieBannerTitle" aria-describedby="cookieBannerDesc">
                <div class="cookie-content">
                    <h2 id="cookieBannerTitle">Vážime si vaše súkromie</h2>
                    <p id="cookieBannerDesc">
                        Naša webová stránka používa súbory cookies na zabezpečenie základného fungovania (nevyhnutné cookies) a s vaším súhlasom aj na analytické, marketingové a personalizačné účely. Analytika zahŕňa Google Analytics 4 a Microsoft Clarity. Clarity na verejných stránkach zaznamenáva kliknutia, posúvanie a priebeh používania s maskovaným textom.
                        Viac v <a href="/cookies">Cookie Policy</a> a <a href="/privacy">Zásadách ochrany osobných údajov</a>.
                    </p>
                    ${globalPrivacyControlEnabled ? '<p>Prehliadač odosiela signál Global Privacy Control. Marketingové spracúvanie preto zostáva vypnuté.</p>' : ''}
                </div>
                <div class="cookie-buttons">
                    <button id="btnAcceptAll" class="btn-primary">Prijať všetko</button>
                    <button id="btnRejectAll" class="btn-secondary">Odmietnuť voliteľné</button>
                    <button id="btnCustomize" class="btn-outline">Prispôsobiť</button>
                </div>
            </div>
        `;

        // Modal pre Preferences
        const modalHTML = `
            <div id="${modalId}" class="cookie-modal hidden" role="dialog" aria-modal="true" aria-labelledby="cookieModalTitle">
                <div class="cookie-modal-content">
                    <div class="cookie-modal-header">
                        <h2 id="cookieModalTitle">Prispôsobenie súborov cookies</h2>
                        <button id="btnCloseModal" class="btn-close" aria-label="Zatvoriť">&times;</button>
                    </div>
                    <div class="cookie-modal-body">
                        <p>Tu môžete povoliť alebo zakázať jednotlivé kategórie cookies. Pre fungovanie stránky sú kľúčové „Nevyhnutné“ cookies, ktoré nie je možné vypnúť. Viac v <a href="/cookies">Cookie Policy</a>.</p>

                        <div class="cookie-category">
                            <div class="category-info">
                                <h3 id="necessaryCookiesTitle">Nevyhnutné cookies (Strictly Necessary)</h3>
                                <p>Sú potrebné pre správne fungovanie webu (napr. uloženie tohto súhlasu). Nedajú sa vypnúť.</p>
                            </div>
                            <div class="category-toggle">
                                <label class="switch">
                                    <input type="checkbox" aria-labelledby="necessaryCookiesTitle" checked disabled>
                                    <span class="slider round"></span>
                                </label>
                            </div>
                        </div>

                        <div class="cookie-category">
                            <div class="category-info">
                                <h3 id="analyticsCookiesTitle">Analytické cookies (Analytics)</h3>
                                <p>Google Analytics 4 a Microsoft Clarity pomáhajú zlepšovať verejné stránky. Clarity zaznamenáva návštevy, kliknutia, posúvanie a priebeh používania s maskovaným textom. Prihlásené a klinické obrazovky sa do Clarity neodosielajú. Údaje sa spracúvajú pod pseudonymným identifikátorom uloženým v cookie.</p>
                            </div>
                            <div class="category-toggle">
                                <label class="switch">
                                    <input type="checkbox" id="toggleAnalytics" aria-labelledby="analyticsCookiesTitle" ${currentConsent.analytics ? 'checked' : ''}>
                                    <span class="slider round"></span>
                                </label>
                            </div>
                        </div>

                        <div class="cookie-category">
                            <div class="category-info">
                                <h3 id="marketingCookiesTitle">Marketingové cookies (Marketing)</h3>
                                <p>Používajú sa na sledovanie návštevníkov naprieč webmi s cieľom zobraziť relevantnú reklamu.${globalPrivacyControlEnabled ? ' Váš signál Global Privacy Control túto kategóriu vypol.' : ''}</p>
                            </div>
                            <div class="category-toggle">
                                <label class="switch">
                                    <input type="checkbox" id="toggleMarketing" aria-labelledby="marketingCookiesTitle" ${currentConsent.marketing ? 'checked' : ''} ${globalPrivacyControlEnabled ? 'disabled' : ''}>
                                    <span class="slider round"></span>
                                </label>
                            </div>
                        </div>

                        <div class="cookie-category">
                            <div class="category-info">
                                <h3 id="preferencesCookiesTitle">Preferenčné cookies (Preferences)</h3>
                                <p>Umožňujú zapamätať vzhľad, automatické ukladanie a lokálnu históriu výsledkov kalkulačiek. História ostáva iba vo vašom prehliadači a neobsahuje formulárové vstupy ani identifikátory pacienta.</p>
                            </div>
                            <div class="category-toggle">
                                <label class="switch">
                                    <input type="checkbox" id="togglePreferences" aria-labelledby="preferencesCookiesTitle" ${currentConsent.preferences ? 'checked' : ''}>
                                    <span class="slider round"></span>
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="cookie-modal-footer">
                        <p id="cookieConsentSavedInfo" class="cookie-modal-saved" hidden></p>
                        <div class="cookie-modal-actions">
                            <button id="btnRejectAllModal" class="btn-secondary">Odmietnuť voliteľné</button>
                            <button id="btnSavePreferences" class="btn-primary">Uložiť moje nastavenia</button>
                        </div>
                    </div>
                </div>
            </div>
            <div id="cookieModalOverlay" class="cookie-overlay hidden"></div>
        `;

        document.body.insertAdjacentHTML('beforeend', bannerHTML + modalHTML);
    }

    injectHTML();

    // Referencie na DOM elementy
    const banner = document.getElementById(bannerId);
    const modal = document.getElementById(modalId);
    const overlay = document.getElementById('cookieModalOverlay');
    let lastFocusedElement = null;
    
    // Tlačidlá
    const btnAcceptAll = document.getElementById('btnAcceptAll');
    const btnRejectAll = document.getElementById('btnRejectAll');
    const btnCustomize = document.getElementById('btnCustomize');
    const btnCloseModal = document.getElementById('btnCloseModal');
    const btnRejectAllModal = document.getElementById('btnRejectAllModal');
    const btnSavePreferences = document.getElementById('btnSavePreferences');

    // Toggles
    const toggleAnalytics = document.getElementById('toggleAnalytics');
    const toggleMarketing = document.getElementById('toggleMarketing');
    const togglePreferences = document.getElementById('togglePreferences');
    const savedInfo = document.getElementById('cookieConsentSavedInfo');

    modal.setAttribute('aria-hidden', 'true');

    function setCookieBannerVisible(visible) {
        if (!banner) {
            return;
        }
        if (visible) {
            banner.hidden = false;
            banner.classList.remove('hidden');
            banner.setAttribute('aria-hidden', 'false');
            banner.removeAttribute('inert');
        } else {
            banner.classList.add('hidden');
            banner.hidden = true;
            banner.setAttribute('aria-hidden', 'true');
            banner.setAttribute('inert', '');
        }
        syncCookieBannerSpace();
    }

    syncCookieBannerSpace();

    function saveConsent(consentData) {
        consentData.timestamp = new Date().toISOString();
        consentData.version = consentVersion;
        pageConsent = consentData;
        persistConsent(consentData);
        setCookieBannerVisible(false);
        closeModal();
        applyConsent(consentData);
    }

    function applyConsent(consentData) {
        window.dispatchEvent(new CustomEvent('site:analytics-consent', { detail: consentData.analytics === true && !analyticsSuppressedForPage }));
        // Aplikácia súhlasu pre Google Analytics 4 (Consent Mode v2)
        gtag('consent', 'update', {
            'analytics_storage': consentData.analytics ? 'granted' : 'denied',
            'ad_storage': consentData.marketing ? 'granted' : 'denied',
            'ad_user_data': consentData.marketing ? 'granted' : 'denied',
            'ad_personalization': consentData.marketing ? 'granted' : 'denied'
        });

        if (consentData.analytics || consentData.marketing) {
            initializeGA4();
        }

        if (!consentData.analytics) {
            deleteGoogleAnalyticsCookies();
        }

        if (!consentData.preferences) {
            try {
                localStorage.removeItem('nps_theme');
                localStorage.removeItem('nps_theme_auto');
                localStorage.removeItem('calc_autosave');
                localStorage.removeItem('calc_local_history');
                localStorage.removeItem('nefro.ambulatory.labs.v1');
            } catch (e) {
                // Prehliadač môže lokálne úložisko blokovať.
            }
        }

        window.dispatchEvent(new CustomEvent('nps:consent-changed', {
            detail: {
                preferences: consentData.preferences === true,
                analytics: consentData.analytics === true,
                marketing: consentData.marketing === true
            }
        }));
        // GA4 consent update applied
    }

    // Ak už bol súhlas udelený predtým, aplikuj ho hneď po načítaní (aktualizuje prípadné zmeny)
    if (hasResponded) {
        applyConsent(currentConsent);
    }

    function openModal() {
        lastFocusedElement = document.activeElement;
        modal.classList.remove('hidden');
        overlay.classList.remove('hidden');
        modal.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden'; // Zabrániť scrollovaniu pod modalom
        
        // Obnova aktuálnych nastavení do toggle tlačidiel
        const saved = readEffectiveConsent();

        const effectiveSettings = saved || defaultSettings;

        toggleAnalytics.checked = effectiveSettings.analytics;
        toggleMarketing.checked = globalPrivacyControlEnabled ? false : effectiveSettings.marketing;
        toggleMarketing.disabled = globalPrivacyControlEnabled;
        togglePreferences.checked = effectiveSettings.preferences;

        // Informácia o dátume posledného uloženého súhlasu
        if (savedInfo) {
            if (saved && saved.timestamp) {
                const savedDate = new Date(saved.timestamp);
                savedInfo.textContent = 'Dátum poslednej voľby: ' +
                    savedDate.toLocaleDateString('sk-SK', { day: 'numeric', month: 'long', year: 'numeric' });
                savedInfo.hidden = false;
            } else {
                savedInfo.hidden = true;
            }
        }

        btnCloseModal.focus();
    }

    function closeModal() {
        modal.classList.add('hidden');
        overlay.classList.add('hidden');
        modal.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';

        if (lastFocusedElement && typeof lastFocusedElement.focus === 'function') {
            lastFocusedElement.focus();
        }
    }

    window.addEventListener('resize', syncCookieBannerSpace, { passive: true });

    function trapFocusInModal(event) {
        if (modal.classList.contains('hidden') || event.key !== 'Tab') {
            return;
        }

        const focusableElements = modal.querySelectorAll(
            'button:not([disabled]), input:not([disabled]), [href], [tabindex]:not([tabindex="-1"])'
        );

        if (!focusableElements.length) {
            return;
        }

        const firstFocusable = focusableElements[0];
        const lastFocusable = focusableElements[focusableElements.length - 1];

        if (event.shiftKey && document.activeElement === firstFocusable) {
            event.preventDefault();
            lastFocusable.focus();
        } else if (!event.shiftKey && document.activeElement === lastFocusable) {
            event.preventDefault();
            firstFocusable.focus();
        }
    }

    // Event listenery
    btnAcceptAll.addEventListener('click', () => {
        saveConsent({
            necessary: true,
            analytics: true,
            marketing: !globalPrivacyControlEnabled,
            preferences: true
        });
    });

    function rejectOptionalConsent() {
        saveConsent({
            necessary: true,
            analytics: false,
            marketing: false,
            preferences: false
        });
    }

    btnRejectAll.addEventListener('click', rejectOptionalConsent);
    btnRejectAllModal.addEventListener('click', rejectOptionalConsent);

    btnCustomize.addEventListener('click', openModal);
    btnCloseModal.addEventListener('click', closeModal);
    overlay.addEventListener('click', closeModal);
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && !modal.classList.contains('hidden')) {
            closeModal();
            return;
        }

        trapFocusInModal(event);
    });

    btnSavePreferences.addEventListener('click', () => {
        saveConsent({
            necessary: true,
            analytics: toggleAnalytics.checked,
            marketing: globalPrivacyControlEnabled ? false : toggleMarketing.checked,
            preferences: togglePreferences.checked
        });
    });

    // Vystavenie funkcie openModal globálne pre prípadné ďalšie využitie
    window.openCookiePreferences = openModal;

    // Delegovaný handler funguje aj pre dynamicky vložené prvky (napr. pri live-reloade).
    document.addEventListener('click', (event) => {
        const trigger = event.target.closest('.cookie-settings-trigger');
        if (!trigger) {
            return;
        }

        event.preventDefault();
        openModal();
    });
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initPrivacyManager, { once: true });
} else {
    initPrivacyManager();
}
