'use strict';

document.documentElement.classList.add('prototype-js');

document.querySelectorAll('[data-prototype-image]').forEach((image) => {
    const frame = image.closest('[data-image-frame]');
    if (!frame) {
        return;
    }

    const showFallback = () => frame.classList.add('is-missing');
    image.addEventListener('error', showFallback, { once: true });

    if (image.complete && image.naturalWidth === 0) {
        showFallback();
    }
});

const feedback = document.querySelector('[data-prototype-feedback]');
let feedbackTimer = null;

const announce = (message) => {
    if (!feedback) {
        return;
    }

    window.clearTimeout(feedbackTimer);
    feedback.textContent = message;
    feedback.classList.add('is-visible');
    feedbackTimer = window.setTimeout(() => {
        feedback.classList.remove('is-visible');
    }, 3200);
};

document.querySelectorAll('[data-watch-toggle]').forEach((button) => {
    button.addEventListener('click', () => {
        const card = button.closest('[data-episode-card]');
        if (!card) {
            return;
        }

        const isWatched = button.getAttribute('aria-pressed') === 'true';
        const nextWatched = !isWatched;
        const progress = nextWatched ? card.dataset.nextProgress : card.dataset.initialProgress;
        const progressBar = card.querySelector('[data-progress-bar]');
        const progressLabel = card.querySelector('[data-progress-label]');
        const progressControl = card.querySelector('[data-progress]');
        const actionLabel = button.querySelector('[data-action-label]');
        const iconUse = button.querySelector('use');
        const title = card.querySelector('h3')?.textContent?.trim() || 'Episódio';

        button.setAttribute('aria-pressed', String(nextWatched));
        card.classList.toggle('is-watched', nextWatched);

        if (progressBar) {
            progressBar.style.setProperty('--prototype-progress', `${progress}%`);
        }

        if (progressLabel) {
            progressLabel.textContent = `${progress}%`;
        }

        if (progressControl) {
            progressControl.setAttribute('aria-valuenow', progress);
        }

        if (actionLabel) {
            actionLabel.textContent = nextWatched ? 'Desfazer marcação' : 'Marcar episódio assistido';
        }

        if (iconUse) {
            iconUse.setAttribute('href', nextWatched ? '#prototype-icon-undo' : '#prototype-icon-check');
        }

        announce(nextWatched
            ? `${title}: episódio marcado como assistido. Alteração apenas demonstrativa.`
            : `${title}: marcação desfeita.`);
    });

    button.disabled = false;
});
