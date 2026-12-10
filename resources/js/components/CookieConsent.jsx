import SiteLink from '@/components/SiteLink';
import { denyConsent, grantConsent } from '@/utils/analytics';

// Equal-weight choices: declining is as easy as accepting.
export default function CookieConsent({ labels, locale, onClose }) {
    const choose = accept => {
        if (accept) grantConsent(); else denyConsent();
        onClose();
    };

    return <section className="cookie-consent" role="region" aria-labelledby="cookie-consent-title">
        <div>
            <h2 id="cookie-consent-title">{labels.consentTitle}</h2>
            <p>{labels.consentText} <SiteLink href={`/${locale}/privacy#cookies`}>{labels.privacy}</SiteLink></p>
        </div>
        <div className="cookie-consent-actions">
            <button type="button" onClick={() => choose(false)}>{labels.consentReject}</button>
            <button type="button" onClick={() => choose(true)}>{labels.consentAccept}</button>
        </div>
    </section>;
}
