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

document.querySelectorAll('[data-media-detail]').forEach((detail) => {
    const collectionButton = detail.querySelector('[data-collection-toggle]');
    const movieWatchButton = detail.querySelector('[data-movie-watch-toggle]');
    const categoryLabel = detail.querySelector('[data-library-category-label]');

    const setCollection = (inCollection) => {
        detail.dataset.inCollection = String(inCollection);
        if (!collectionButton) {
            return;
        }
        collectionButton.setAttribute('aria-pressed', String(inCollection));
        const label = collectionButton.querySelector('[data-collection-label]');
        if (label) {
            label.textContent = inCollection ? 'Remover da Minha Lista' : 'Adicionar à Minha Lista';
        }
    };

    const updateLibraryCategory = () => {
        if (!categoryLabel) {
            return;
        }
        if (detail.dataset.inCollection !== 'true') {
            categoryLabel.textContent = 'Fora da Minha Lista';
            return;
        }
        if (detail.dataset.mediaType === 'filme') {
            const isValidWatch = detail.dataset.releaseState === 'released' && detail.dataset.movieWatched === 'true';
            categoryLabel.textContent = isValidWatch ? 'Assistidos · Assistido' : 'Quero assistir';
            return;
        }

        const cards = [...detail.querySelectorAll('[data-detail-episode]')];
        const eligible = cards.filter((card) => card.dataset.availability === 'available');
        const watched = eligible.filter((card) => card.dataset.watched === 'true');
        const hasFuture = cards.some((card) => card.dataset.availability === 'future');
        const hasUnknown = cards.some((card) => card.dataset.availability === 'unknown');
        const isCompleted = detail.dataset.storyState === 'ended'
            && cards.length > 0
            && eligible.length > 0
            && watched.length === eligible.length
            && !hasFuture
            && !hasUnknown;

        if (watched.length === 0) {
            categoryLabel.textContent = 'Quero assistir';
        } else if (isCompleted) {
            categoryLabel.textContent = 'Assistidos · Concluído';
        } else {
            const pending = eligible.length - watched.length;
            if (pending > 0) {
                categoryLabel.textContent = `Assistindo · ${pending} ${pending === 1 ? 'episódio pendente' : 'episódios pendentes'}`;
            } else if (detail.dataset.storyState === 'ongoing' && !hasUnknown) {
                categoryLabel.textContent = 'Assistindo · Em dia';
            } else {
                categoryLabel.textContent = 'Assistindo · Disponibilidade não confirmada';
            }
        }
    };

    if (collectionButton) {
        collectionButton.disabled = false;
        collectionButton.onclick = () => {
            const nextValue = collectionButton.getAttribute('aria-pressed') !== 'true';
            setCollection(nextValue);
            updateLibraryCategory();
            announce(nextValue ? 'Título adicionado à Minha Lista nesta demonstração.' : 'Título removido da Minha Lista nesta demonstração.');
        };
    }

    if (movieWatchButton) {
        movieWatchButton.disabled = false;
        movieWatchButton.onclick = () => {
            const nextValue = movieWatchButton.getAttribute('aria-pressed') !== 'true';
            if (nextValue) {
                setCollection(true);
            }
            detail.dataset.movieWatched = String(nextValue);
            movieWatchButton.setAttribute('aria-pressed', String(nextValue));
            const label = movieWatchButton.querySelector('[data-movie-watch-label]');
            if (label) {
                label.textContent = nextValue ? 'Desmarcar assistido' : 'Marcar como assistido';
            }
            updateLibraryCategory();
            announce(nextValue ? 'Filme marcado como assistido nesta demonstração.' : 'Marcação de filme desfeita.');
        };
    }

    const seasonButtons = [...detail.querySelectorAll('[data-season-select]')];
    const seasonPanels = [...detail.querySelectorAll('[data-season-panel]')];

    if (seasonButtons.length > 0) {
        const selectSeason = (number, { focus = false } = {}) => {
            seasonButtons.forEach((button) => {
                const isSelected = button.dataset.seasonSelect === number;
                button.setAttribute('aria-selected', String(isSelected));
                button.tabIndex = isSelected ? 0 : -1;
                if (isSelected && focus) {
                    button.focus();
                }
            });
            seasonPanels.forEach((panel) => {
                panel.hidden = panel.dataset.seasonPanel !== number;
            });
        };

        seasonButtons.forEach((button, index) => {
            button.disabled = false;
            button.addEventListener('click', () => selectSeason(button.dataset.seasonSelect));
            button.addEventListener('keydown', (event) => {
                let targetIndex = null;
                if (event.key === 'ArrowRight') {
                    targetIndex = (index + 1) % seasonButtons.length;
                } else if (event.key === 'ArrowLeft') {
                    targetIndex = (index - 1 + seasonButtons.length) % seasonButtons.length;
                } else if (event.key === 'Home') {
                    targetIndex = 0;
                } else if (event.key === 'End') {
                    targetIndex = seasonButtons.length - 1;
                }

                if (targetIndex !== null) {
                    event.preventDefault();
                    selectSeason(seasonButtons[targetIndex].dataset.seasonSelect, { focus: true });
                }
            });
        });
        const initialSeason = detail.querySelector('[data-media-seasons]')?.dataset.initialSeason;
        const initialButton = seasonButtons.find((button) => button.dataset.seasonSelect === initialSeason) || seasonButtons[0];
        selectSeason(initialButton.dataset.seasonSelect);
    }

    const episodeCards = [...detail.querySelectorAll('[data-detail-episode]')];
    const updateEpisodeSummary = () => {
        const eligible = episodeCards.filter((card) => card.dataset.availability === 'available');
        const watched = eligible.filter((card) => card.dataset.watched === 'true');
        const next = eligible.find((card) => card.dataset.watched !== 'true');
        const progress = eligible.length > 0 ? Math.round((watched.length / eligible.length) * 100) : 0;

        episodeCards.forEach((card) => {
            const state = card.querySelector('[data-episode-state]');
            if (!state || card.dataset.availability !== 'available') {
                return;
            }
            const isWatched = card.dataset.watched === 'true';
            const isNext = card === next;
            card.classList.toggle('is-watched', isWatched);
            card.classList.toggle('is-next', isNext);
            card.classList.toggle('is-available', !isWatched && !isNext);
            state.textContent = isWatched ? 'Assistido' : (isNext ? 'Próximo' : 'Disponível');
        });

        const progressControl = detail.querySelector('[data-season-progress]');
        const progressBar = detail.querySelector('[data-season-progress-bar]');
        const progressLabel = detail.querySelector('[data-season-progress-label]');
        const nextLabel = detail.querySelector('[data-next-episode]');
        progressControl?.setAttribute('aria-valuenow', String(progress));
        progressBar?.style.setProperty('--media-progress', `${progress}%`);
        if (progressLabel) {
            progressLabel.textContent = `${watched.length}/${eligible.length} assistidos`;
        }
        if (nextLabel) {
            nextLabel.textContent = next
                ? `Próximo: Temporada ${next.dataset.seasonNumber} · Episódio ${next.dataset.episodeNumber} — ${next.querySelector('h3')?.textContent?.trim() || 'episódio disponível'}.`
                : 'Nenhum episódio disponível pendente.';
        }
    };

    detail.querySelectorAll('[data-detail-episode-toggle]').forEach((button) => {
        button.disabled = false;
        button.addEventListener('click', () => {
            const card = button.closest('[data-detail-episode]');
            if (!card) {
                return;
            }
            const nextValue = card.dataset.watched !== 'true';
            if (nextValue) {
                setCollection(true);
            }
            card.dataset.watched = String(nextValue);
            button.setAttribute('aria-pressed', String(nextValue));
            const label = button.querySelector('[data-episode-action-label]');
            if (label) {
                label.textContent = nextValue ? 'Desmarcar assistido' : 'Marcar assistido';
            }
            updateEpisodeSummary();
            updateLibraryCategory();
            announce(nextValue ? 'Episódio marcado como assistido nesta demonstração.' : 'Marcação de episódio desfeita.');
        });
    });

    updateEpisodeSummary();
    updateLibraryCategory();
});
