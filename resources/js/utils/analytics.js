const CONSENT_KEY = 'cookie-consent';

// Events are sent only once analytics was loaded after consent.
export function track(name, data) {
    if (window.analyticsLoaded && typeof window.gtag === 'function') window.gtag('event', name, data);
}

export function storedConsent() {
    try { return window.localStorage.getItem(CONSENT_KEY); } catch { return null; }
}

function store(value) {
    try { window.localStorage.setItem(CONSENT_KEY, value); } catch { /* private mode: ask again next visit */ }
}

export function grantConsent() {
    store('granted');
    window.loadAnalytics?.();
}

export function denyConsent() {
    store('denied');
    if (!window.analyticsLoaded) return;
    // Withdrawal: stop the loaded tag, remove its cookies and start from a clean page.
    window.gtag?.('consent', 'update', { analytics_storage: 'denied' });
    const domains = ['', window.location.hostname, `.${window.location.hostname.replace(/^www\./, '')}`];
    document.cookie.split(';').map(cookie => cookie.split('=')[0].trim()).filter(name => name.startsWith('_ga')).forEach(name => {
        domains.forEach(domain => { document.cookie = `${name}=; Max-Age=0; path=/${domain ? `; domain=${domain}` : ''}`; });
    });
    window.location.reload();
}
