'use strict';

(() => {
    const region = document.querySelector('[data-prototype-page-region]');
    const main = document.querySelector('.prototype-main');
    const header = document.querySelector('[data-prototype-header]');
    const navigationKeys = ['home', 'explore', 'library', 'releases', 'profile'];
    const scenarios = ['ativo', 'novo', 'em-dia'];
    const fragmentParameter = '__jzl_fragment';
    const requestTimeout = 12000;

    if (!region || !main || !header || !window.fetch || !window.AbortController || !window.history?.pushState) {
        return;
    }

    const metrics = {
        fullDocumentLoads: 1,
        fragmentRequests: 0,
        fragmentNavigations: 0,
        failedNavigations: 0,
        cancelledRequests: 0,
        lastDurationMs: null,
        lastResponseBytes: null,
        lastRequestedScrollY: null,
        lastAppliedScrollY: null,
        permanentNodesPreserved: true,
    };
    const permanentNodes = {
        html: document.documentElement,
        sprite: document.querySelector('.prototype-icon-sprite'),
        header,
        sidebar: document.querySelector('.prototype-sidebar'),
        bottomNavigation: document.querySelector('.prototype-bottom-nav'),
        feedback: document.querySelector('[data-prototype-feedback]'),
        stylesheet: document.querySelector('link[href*="prototype.css"]'),
        interactionsScript: document.querySelector('script[src*="/prototype.js"]'),
        navigationScript: document.querySelector('script[src*="prototype-navigation.js"]'),
    };
    const syncMetrics = () => {
        document.documentElement.dataset.jzlNavigationMetrics = JSON.stringify(metrics);
    };
    const lifecycle = (name, detail = {}) => {
        document.dispatchEvent(new CustomEvent(`jzl:${name}`, { detail }));
    };
    const verifyPermanentNodes = () => {
        metrics.permanentNodesPreserved = permanentNodes.html === document.documentElement
            && permanentNodes.sprite === document.querySelector('.prototype-icon-sprite')
            && permanentNodes.header === document.querySelector('[data-prototype-header]')
            && permanentNodes.sidebar === document.querySelector('.prototype-sidebar')
            && permanentNodes.bottomNavigation === document.querySelector('.prototype-bottom-nav')
            && permanentNodes.feedback === document.querySelector('[data-prototype-feedback]')
            && permanentNodes.stylesheet === document.querySelector('link[href*="prototype.css"]')
            && permanentNodes.interactionsScript === document.querySelector('script[src*="/prototype.js"]')
            && permanentNodes.navigationScript === document.querySelector('script[src*="prototype-navigation.js"]');
    };
    syncMetrics();

    let requestSequence = 0;
    let activeRequest = null;
    let currentContentUrl = new URL(window.location.href);
    currentContentUrl.hash = '';
    currentContentUrl.searchParams.delete(fragmentParameter);
    const scrollPositions = new Map([[currentContentUrl.href, window.scrollY]]);

    const isAuthorizedPath = (path) => [
        '/prototipo',
        '/prototipo/explorar',
        '/prototipo/minha-lista',
        '/prototipo/lancamentos',
        '/prototipo/perfil',
        '/prototipo/perfil/historico',
    ].includes(path) || /^\/prototipo\/titulo\/[a-z0-9-]+$/.test(path);

    const publicUrl = (input) => {
        let url;
        try {
            url = new URL(input, window.location.href);
        } catch {
            return null;
        }

        if (url.origin !== window.location.origin || !isAuthorizedPath(url.pathname) || url.searchParams.has(fragmentParameter)) {
            return null;
        }

        url.hash = '';
        return url;
    };

    const saveCurrentScroll = () => {
        scrollPositions.set(currentContentUrl.href, window.scrollY);
        const state = history.state && typeof history.state === 'object' ? history.state : {};
        history.replaceState({
            ...state,
            jzl: { url: currentContentUrl.href, scrollY: window.scrollY },
        }, '', window.location.href);
    };

    const setLoading = (loading) => {
        main.toggleAttribute('aria-busy', loading);
        main.classList.toggle('is-navigating', loading);
        document.body.classList.toggle('is-navigating', loading);

        if (loading) {
            lifecycle('clear-feedback');
            const feedback = document.querySelector('[data-prototype-feedback]');
            if (feedback) {
                feedback.textContent = 'Carregando página…';
                feedback.classList.add('is-visible');
            }
        }
    };

    const showFailure = (target) => {
        lifecycle('clear-feedback');
        const feedback = document.querySelector('[data-prototype-feedback]');
        if (!feedback) {
            return;
        }

        const message = document.createElement('span');
        message.textContent = 'Não foi possível carregar esta página. ';
        const fallback = document.createElement('a');
        fallback.href = target.href;
        fallback.dataset.jzlNativeNavigation = '';
        fallback.textContent = 'Abrir normalmente';
        feedback.replaceChildren(message, fallback);
        feedback.classList.add('is-visible', 'is-error');
    };

    const validateNavigation = (navigation) => {
        if (!Array.isArray(navigation) || navigation.length !== navigationKeys.length) {
            return false;
        }

        const keys = new Set();
        for (const item of navigation) {
            if (!item || typeof item !== 'object'
                || !navigationKeys.includes(item.key)
                || typeof item.label !== 'string'
                || typeof item.icon !== 'string'
                || typeof item.href !== 'string'
                || typeof item.active !== 'boolean'
                || typeof item.current !== 'boolean'
                || !publicUrl(item.href)) {
                return false;
            }
            keys.add(item.key);
        }

        return keys.size === navigationKeys.length;
    };

    const preparePayload = (payload) => {
        if (!payload || typeof payload !== 'object'
            || payload.version !== 1
            || typeof payload.title !== 'string' || payload.title.length === 0
            || typeof payload.heading !== 'string' || payload.heading.length === 0
            || typeof payload.contentOwnsHeading !== 'boolean'
            || typeof payload.scenario !== 'string' || !scenarios.includes(payload.scenario)
            || typeof payload.html !== 'string'
            || !validateNavigation(payload.navigation)) {
            throw new Error('invalid-fragment-contract');
        }

        const template = document.createElement('template');
        template.innerHTML = payload.html.trim();
        if (template.content.querySelector('html, head, body, script, link, .prototype-sidebar, .prototype-bottom-nav, .prototype-topbar, [data-prototype-feedback], [data-prototype-page-region]')) {
            throw new Error('invalid-fragment-html');
        }

        return { payload, content: template.content };
    };

    const updateHeader = (heading, contentOwnsHeading) => {
        const current = header.querySelector('.prototype-topbar__meta > h1, .prototype-topbar__meta > p');
        const expectedTag = contentOwnsHeading ? 'P' : 'H1';

        if (current?.tagName === expectedTag) {
            current.textContent = heading;
            return;
        }

        const replacement = document.createElement(contentOwnsHeading ? 'p' : 'h1');
        replacement.textContent = heading;
        current?.replaceWith(replacement);
    };

    const updatePermanentNavigation = (navigation) => {
        const byKey = new Map(navigation.map((item) => [item.key, item]));
        document.querySelectorAll('[data-prototype-navigation-key]').forEach((link) => {
            const item = byKey.get(link.dataset.prototypeNavigationKey);
            if (!item) {
                return;
            }
            link.href = item.href;
            link.classList.toggle('is-active', item.active);
            if (item.current) {
                link.setAttribute('aria-current', 'page');
            } else {
                link.removeAttribute('aria-current');
            }
        });

        const home = byKey.get('home');
        document.querySelectorAll('[data-prototype-brand]').forEach((brand) => {
            brand.href = home.href;
        });
    };

    const applyPayload = ({ payload, content }) => {
        lifecycle('clear-feedback');
        region.replaceChildren(content);
        document.title = payload.title;
        updateHeader(payload.heading, payload.contentOwnsHeading);
        updatePermanentNavigation(payload.navigation);
        lifecycle('initialize', { root: region });
    };

    const navigate = async (input, { historyMode = 'push', restoreScroll = 0 } = {}) => {
        const target = publicUrl(input);
        if (!target) {
            return false;
        }

        if (historyMode === 'push' && target.href === currentContentUrl.href) {
            return true;
        }

        if (historyMode === 'push') {
            saveCurrentScroll();
        }

        if (activeRequest) {
            activeRequest.controller.abort('superseded');
            metrics.cancelledRequests += 1;
            syncMetrics();
        }

        const sequence = ++requestSequence;
        const controller = new AbortController();
        const requestUrl = new URL(target.href);
        requestUrl.searchParams.set(fragmentParameter, '1');
        const startedAt = performance.now();
        let timedOut = false;
        const timeout = window.setTimeout(() => {
            timedOut = true;
            controller.abort('timeout');
        }, requestTimeout);
        activeRequest = { sequence, controller };
        metrics.fragmentRequests += 1;
        syncMetrics();
        setLoading(true);

        try {
            const response = await fetch(requestUrl, {
                method: 'GET',
                credentials: 'same-origin',
                redirect: 'follow',
                signal: controller.signal,
                headers: { Accept: 'application/json' },
            });

            if (sequence !== requestSequence) {
                return false;
            }

            const responseUrl = new URL(response.url);
            const contentType = response.headers.get('Content-Type') || '';
            if (!response.ok || response.redirected || responseUrl.pathname !== target.pathname || !contentType.toLowerCase().startsWith('application/json')) {
                throw new Error('unexpected-fragment-response');
            }

            const raw = await response.text();
            const prepared = preparePayload(JSON.parse(raw));
            if (sequence !== requestSequence) {
                return false;
            }

            applyPayload(prepared);
            if (historyMode === 'push') {
                history.pushState({ jzl: { url: target.href, scrollY: 0 } }, '', target.href);
                scrollPositions.set(target.href, 0);
            }
            currentContentUrl = target;
            main.focus({ preventScroll: true });
            await new Promise((resolve) => requestAnimationFrame(() => requestAnimationFrame(resolve)));
            if (sequence !== requestSequence) {
                return false;
            }
            const targetScroll = historyMode === 'pop' ? Math.max(0, restoreScroll) : 0;
            window.scrollTo(0, targetScroll);

            metrics.fragmentNavigations += 1;
            metrics.lastDurationMs = Math.round((performance.now() - startedAt) * 10) / 10;
            metrics.lastResponseBytes = new TextEncoder().encode(raw).byteLength;
            metrics.lastRequestedScrollY = targetScroll;
            metrics.lastAppliedScrollY = window.scrollY;
            verifyPermanentNodes();
            syncMetrics();
            lifecycle('announce', { message: `${prepared.payload.heading} carregado.` });
            window.dispatchEvent(new CustomEvent('jzl:navigation-complete', {
                detail: { url: target.href, durationMs: metrics.lastDurationMs, responseBytes: metrics.lastResponseBytes },
            }));
            return true;
        } catch (error) {
            const superseded = controller.signal.aborted && !timedOut && sequence !== requestSequence;
            if (superseded) {
                return false;
            }

            if (sequence === requestSequence) {
                metrics.failedNavigations += 1;
                syncMetrics();
                if (historyMode === 'pop') {
                    window.location.assign(target.href);
                } else {
                    showFailure(target);
                }
            }
            return false;
        } finally {
            window.clearTimeout(timeout);
            if (activeRequest?.sequence === sequence) {
                activeRequest = null;
                setLoading(false);
            }
        }
    };

    document.addEventListener('click', (event) => {
        if (event.defaultPrevented || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) {
            return;
        }

        const link = event.target instanceof Element ? event.target.closest('a[href]') : null;
        if (!link || link.hasAttribute('download') || link.hasAttribute('data-jzl-native-navigation')) {
            return;
        }
        const target = link.getAttribute('target');
        if (target && target.toLowerCase() !== '_self') {
            return;
        }

        const rawHref = link.getAttribute('href');
        if (!rawHref || rawHref.startsWith('#')) {
            return;
        }
        const destination = publicUrl(link.href);
        if (!destination || new URL(link.href).hash) {
            return;
        }

        event.preventDefault();
        void navigate(destination);
    });

    document.addEventListener('submit', (event) => {
        const form = event.target;
        if (!(form instanceof HTMLFormElement) || event.defaultPrevented || form.method.toLowerCase() !== 'get' || !form.checkValidity()) {
            return;
        }

        const action = publicUrl(form.action || window.location.href);
        if (!action) {
            return;
        }

        const data = new FormData(form, event.submitter || undefined);
        action.search = '';
        for (const [name, value] of data.entries()) {
            if (typeof value === 'string' && name !== fragmentParameter) {
                action.searchParams.append(name, value);
            }
        }

        event.preventDefault();
        void navigate(action);
    });

    window.addEventListener('popstate', (event) => {
        scrollPositions.set(currentContentUrl.href, window.scrollY);
        const scrollY = Number(event.state?.jzl?.scrollY);
        const target = publicUrl(window.location.href);
        const savedScroll = target ? scrollPositions.get(target.href) : undefined;
        void navigate(window.location.href, {
            historyMode: 'pop',
            restoreScroll: savedScroll ?? (Number.isFinite(scrollY) ? scrollY : 0),
        });
    });

    window.addEventListener('pagehide', saveCurrentScroll);
    history.scrollRestoration = 'manual';
    history.replaceState({
        ...(history.state && typeof history.state === 'object' ? history.state : {}),
        jzl: { url: currentContentUrl.href, scrollY: window.scrollY },
    }, '', currentContentUrl.href);

})();
