<div class="external-link-modal" id="externalLinkModal" aria-hidden="true">
    <div class="external-link-backdrop" data-external-close="true"></div>
    <div class="external-link-card" role="dialog" aria-modal="true" aria-labelledby="externalLinkTitle">
        <button type="button" class="external-link-close" id="externalLinkClose" aria-label="Close external link notice">
            <i class="fa-solid fa-xmark"></i>
        </button>

        <div class="external-link-logos">
            <img src="https://c.animaapp.com/mlex63tv0vlvAW/assets/aulogo.png" alt="African Union Logo">
            <img src="{{ asset('images/flagships/au.png') }}" alt="AU Media Fellowship">
        </div>

        <div class="external-link-badge">External Destination</div>
        <h2 id="externalLinkTitle">Moving to a different domain</h2>
        <p class="external-link-copy">
            You are leaving the main AU Media Fellowship platform and opening
            <strong id="externalLinkDomain">example.com</strong>.
        </p>
        <p class="external-link-copy external-link-copy-muted">
            Please wait while we prepare the next page for you. Redirection starts automatically in
            <span id="externalLinkCountdown">5</span>
            seconds.
        </p>

        <div class="external-link-domain-pill">
            <i class="fa-solid fa-globe"></i>
            <span id="externalLinkDestination">example.com</span>
        </div>

        <div class="external-link-loader" aria-hidden="true">
            <span class="external-link-spinner"></span>
            <div class="external-link-progress-track">
                <span class="external-link-progress" id="externalLinkProgress"></span>
            </div>
        </div>

        <div class="external-link-actions">
            <button type="button" class="btn-outline-external" id="externalLinkStay">Stay on this site</button>
            <button type="button" class="btn-primary-external" id="externalLinkContinue">Continue now</button>
        </div>
    </div>
</div>
