/*
 * Google Analytics 4 com consentimento (LGPD).
 * - Só roda com <body data-ga4-id> (SITE_GA4_ID no .env; o layout tira a entrada, a área do associado
 *   e a validação da carteirinha).
 * - Nada do Google é carregado antes de o visitante clicar em "Aceitar" no banner [data-consent].
 * - Escolha salva em localStorage ("aorern_analytics_consent": granted | denied).
 *   [data-consent-open] (botão "Cookies" no rodapé e link da Política de Privacidade) reabre o banner.
 * - Eventos: whatsapp_click (links wa.me), contact_click (mailto/tel) e generate_lead
 *   (elemento [data-analytics-lead="contato|filiacao"], posto só depois de um envio aceito pelo servidor).
 */
const STORAGE_KEY = 'aorern_analytics_consent';

export function initAnalytics() {
    const measurementId = document.body.dataset.ga4Id || '';

    if (!measurementId) {
        return;
    }

    const banner = document.querySelector('[data-consent]');
    let loaded = false;
    let leadTracked = false;

    window.dataLayer = window.dataLayer || [];
    const gtag = function () {
        window.dataLayer.push(arguments);
    };

    const readConsent = () => {
        try {
            return localStorage.getItem(STORAGE_KEY) || '';
        } catch {
            return '';
        }
    };

    const saveConsent = (value) => {
        try {
            localStorage.setItem(STORAGE_KEY, value);
        } catch {
            // Sem storage (navegação privada restrita): vale só para esta página.
        }
    };

    // Recusou depois de ter aceitado: apaga os cookies _ga* que o Google deixou (no domínio e no ".domínio").
    const clearGoogleCookies = () => {
        const host = window.location.hostname;
        document.cookie.split(';').map((c) => c.split('=')[0].trim()).filter((name) => name.startsWith('_ga')).forEach((name) => {
            [host, '.' + host, '.' + host.split('.').slice(-2).join('.')].forEach((domain) => {
                document.cookie = `${name}=; Max-Age=0; path=/; domain=${domain}`;
            });
            document.cookie = `${name}=; Max-Age=0; path=/`;
        });
    };

    const track = (name, params = {}) => {
        if (loaded) {
            gtag('event', name, { page_path: window.location.pathname, ...params });
        }
    };

    const trackConfirmedLead = () => {
        const marker = document.querySelector('[data-analytics-lead]');

        if (loaded && marker && !leadTracked) {
            leadTracked = true;
            track('generate_lead', { form: marker.dataset.analyticsLead || 'contato' });
        }
    };

    const load = () => {
        if (loaded) {
            return;
        }

        loaded = true;
        const script = document.createElement('script');
        script.async = true;
        script.src = 'https://www.googletagmanager.com/gtag/js?id=' + encodeURIComponent(measurementId);
        document.head.appendChild(script);
        gtag('js', new Date());
        gtag('config', measurementId, { allow_google_signals: false, allow_ad_personalization_signals: false });
        trackConfirmedLead();
    };

    const showBanner = (show) => {
        if (banner) {
            banner.hidden = !show;
        }
    };

    document.addEventListener('click', (event) => {
        const target = event.target instanceof Element ? event.target : null;

        if (!target) {
            return;
        }

        const choice = target.closest('[data-consent-choice]');

        if (choice) {
            const value = choice.dataset.consentChoice === 'granted' ? 'granted' : 'denied';
            saveConsent(value);
            showBanner(false);

            if (value === 'granted') {
                load();
            } else {
                clearGoogleCookies();
                if (loaded) {
                    window.location.reload();
                }
            }

            return;
        }

        if (target.closest('[data-consent-open]')) {
            showBanner(true);
            return;
        }

        const tagged = target.closest('[data-analytics-event]');
        if (tagged) {
            track(tagged.dataset.analyticsEvent);
            return;
        }

        const link = target.closest('a[href]');
        const href = link?.getAttribute('href') || '';

        if (/^https:\/\/(wa\.me|api\.whatsapp\.com)\//i.test(href)) {
            track('whatsapp_click');
        } else if (/^(mailto|tel):/i.test(href)) {
            track('contact_click', { method: href.split(':')[0] });
        }
    });

    const consent = readConsent();

    if (consent === 'granted') {
        load();
    } else if (consent !== 'denied') {
        showBanner(true);
    }
}
