'use strict';

(() => {
    const region = document.querySelector('[data-prototype-page-region]');
    const main = document.querySelector('.prototype-main');
    const header = document.querySelector('[data-prototype-header]');
    const navigationKeys = ['home', 'explore', 'library', 'releases', 'profile'];
    const scenarios = ['ativo', 'novo', 'em-dia'];
    const fragmentParameter = '__jzl_fragment';
    const requestTimeout = 12000;
    const loadingIndicatorDelay = 200;
    const scrollEntryLimit = 40;
    const historyScrollWriteInterval = 250;
    const pageCacheInactiveLimit = 6;
    const pageCacheTtl = 5 * 60 * 1000;
    const timingSampleLimit = 20;
    const safelyOrderableParameters = new Map([
        ['/prototipo', new Set(['cenario'])],
        ['/prototipo/explorar', new Set(['cenario', 'q', 'tipo', 'genero', 'ano', 'ordem'])],
        ['/prototipo/minha-lista', new Set(['cenario', 'categoria', 'tipo', 'ordem'])],
        ['/prototipo/lancamentos', new Set(['cenario', 'tipo'])],
        ['/prototipo/perfil', new Set(['cenario'])],
        ['/prototipo/perfil/historico', new Set(['cenario', 'tipo'])],
    ]);
    const detailParameters = new Set(['cenario']);

    if (!region || !main || !header || !window.fetch || !window.AbortController || !window.history?.pushState) {
        return;
    }

    const metrics = {
        fullDocumentLoads: 1,
        fragmentRequests: 0,
        fragmentNavigations: 0,
        failedNavigations: 0,
        cancelledRequests: 0,
        deduplicatedRequests: 0,
        loadingIndicatorsShown: 0,
        cacheHits: 0,
        cacheMisses: 0,
        expiredCacheEntries: 0,
        capacityEvictions: 0,
        cachedPages: 0,
        releasedNodeReferences: 0,
        cacheHitDurationsMs: [],
        cacheMissDurationsMs: [],
        lastCacheHitDurationMs: null,
        lastCacheMissDurationMs: null,
        cacheInactiveLimit: pageCacheInactiveLimit,
        cacheTtlMs: pageCacheTtl,
        historyStateWrites: 0,
        lastDurationMs: null,
        lastResponseBytes: null,
        lastRequestedScrollY: null,
        lastAppliedScrollY: null,
        renderedUrl: null,
        renderedEntryId: null,
        pendingTarget: null,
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

    const isAuthorizedPath = (path) => [
        '/prototipo',
        '/prototipo/explorar',
        '/prototipo/minha-lista',
        '/prototipo/lancamentos',
        '/prototipo/perfil',
        '/prototipo/perfil/historico',
    ].includes(path) || /^\/prototipo\/titulo\/[a-z0-9-]+$/.test(path);

    const normalizedUrl = (input, allowFragmentParameter = false) => {
        let url;
        try {
            url = new URL(input, window.location.href);
        } catch {
            return null;
        }

        if (url.origin !== window.location.origin || !isAuthorizedPath(url.pathname)) {
            return null;
        }
        if (url.searchParams.has(fragmentParameter)) {
            if (!allowFragmentParameter || url.searchParams.get(fragmentParameter) !== '1') {
                return null;
            }
            url.searchParams.delete(fragmentParameter);
        }

        url.hash = '';
        return url;
    };

    const publicUrl = (input) => normalizedUrl(input, false);
    const validFragmentResponseUrl = (input, requestedUrl) => {
        let url;
        try {
            url = new URL(input, window.location.href);
        } catch {
            return false;
        }

        const fragmentValues = url.searchParams.getAll(fragmentParameter);
        return url.origin === window.location.origin
            && isAuthorizedPath(url.pathname)
            && url.hash === ''
            && fragmentValues.length === 1
            && fragmentValues[0] === '1'
            && url.href === requestedUrl.href;
    };
    const pageIdentity = (input) => {
        const url = publicUrl(input);
        if (!url) {
            return null;
        }

        const parameters = [...url.searchParams.entries()];
        const scenarioValues = parameters.filter(([name]) => name === 'cenario');
        const hasScenarioArray = parameters.some(([name]) => name.startsWith('cenario['));
        const normalizedParameters = scenarioValues.length === 1
            && scenarioValues[0][1] === 'ativo'
            && !hasScenarioArray
            ? parameters.filter(([name]) => name !== 'cenario')
            : parameters;
        const allowed = /^\/prototipo\/titulo\/[a-z0-9-]+$/.test(url.pathname)
            ? detailParameters
            : safelyOrderableParameters.get(url.pathname);
        const counts = new Map();
        normalizedParameters.forEach(([name]) => counts.set(name, (counts.get(name) || 0) + 1));
        const canOrderSafely = Boolean(allowed)
            && normalizedParameters.every(([name]) => allowed.has(name) && counts.get(name) === 1);
        const identityParameters = canOrderSafely
            ? [...normalizedParameters].sort(([leftName], [rightName]) => leftName.localeCompare(rightName))
            : normalizedParameters;
        const identity = new URL(url.pathname, url.origin);
        identityParameters.forEach(([name, value]) => identity.searchParams.append(name, value));
        return identity.href;
    };
    const managedEntry = (state) => {
        const candidate = state && typeof state === 'object' ? state.jzl : null;
        const url = candidate && typeof candidate.url === 'string' ? publicUrl(candidate.url) : null;
        if (!candidate || typeof candidate.entryId !== 'string' || candidate.entryId.length > 96 || !url) {
            return null;
        }

        const scrollY = Number(candidate.scrollY);
        return {
            entryId: candidate.entryId,
            url,
            scrollY: Number.isFinite(scrollY) ? Math.max(0, scrollY) : 0,
        };
    };
    let entrySequence = 0;
    const createEntryId = () => `jzl-${Date.now().toString(36)}-${(++entrySequence).toString(36)}-${Math.random().toString(36).slice(2, 8)}`;
    const stateWithEntry = (state, entry, scrollY) => ({
        ...(state && typeof state === 'object' ? state : {}),
        jzl: {
            entryId: entry.entryId,
            url: entry.url.href,
            scrollY: Math.max(0, Number(scrollY) || 0),
        },
    });

    const initialUrl = publicUrl(window.location.href);
    if (!initialUrl) {
        return;
    }
    const initialStateEntry = managedEntry(history.state);
    let renderedEntry = {
        entryId: initialStateEntry?.url.href === initialUrl.href ? initialStateEntry.entryId : createEntryId(),
        url: initialUrl,
    };
    const scrollPositions = new Map();
    const rememberScroll = (entryId, scrollY) => {
        scrollPositions.delete(entryId);
        scrollPositions.set(entryId, Math.max(0, Number(scrollY) || 0));
        while (scrollPositions.size > scrollEntryLimit) {
            scrollPositions.delete(scrollPositions.keys().next().value);
        }
    };
    rememberScroll(renderedEntry.entryId, window.scrollY);
    history.replaceState(stateWithEntry(history.state, renderedEntry, window.scrollY), '', window.location.href);
    metrics.historyStateWrites += 1;
    metrics.renderedUrl = renderedEntry.url.href;
    metrics.renderedEntryId = renderedEntry.entryId;
    syncMetrics();

    let requestSequence = 0;
    let activeOperation = null;
    let scrollFrame = null;
    let scrollPersistTimer = null;
    let lastScrollHistoryWriteAt = performance.now();

    const selectedEntryMatchesRendered = () => {
        const selected = managedEntry(history.state);
        const browserUrl = publicUrl(window.location.href);
        return selected?.entryId === renderedEntry.entryId
            && selected.url.href === renderedEntry.url.href
            && browserUrl?.href === renderedEntry.url.href;
    };
    const persistRenderedScroll = () => {
        if (scrollPersistTimer !== null) {
            window.clearTimeout(scrollPersistTimer);
            scrollPersistTimer = null;
        }
        if (!selectedEntryMatchesRendered()) {
            return;
        }
        history.replaceState(stateWithEntry(history.state, renderedEntry, window.scrollY), '', window.location.href);
        metrics.historyStateWrites += 1;
        lastScrollHistoryWriteAt = performance.now();
        syncMetrics();
    };
    const saveRenderedScroll = ({ persist = false } = {}) => {
        rememberScroll(renderedEntry.entryId, window.scrollY);
        if (persist) {
            persistRenderedScroll();
        }
    };

    const beginOperation = (operation) => {
        main.setAttribute('aria-busy', 'true');
        operation.indicatorTimer = window.setTimeout(() => {
            if (activeOperation !== operation) {
                return;
            }
            operation.indicatorVisible = true;
            document.body.classList.add('is-navigating');
            metrics.loadingIndicatorsShown += 1;
            syncMetrics();
        }, loadingIndicatorDelay);
    };
    const finishOperation = (operation) => {
        window.clearTimeout(operation.timeoutTimer);
        window.clearTimeout(operation.indicatorTimer);
        if (activeOperation !== operation) {
            return;
        }

        activeOperation = null;
        main.removeAttribute('aria-busy');
        document.body.classList.remove('is-navigating');
        metrics.pendingTarget = null;
        syncMetrics();
    };
    const cancelActiveOperation = (reason) => {
        if (!activeOperation) {
            return;
        }

        const operation = activeOperation;
        operation.cancelled = true;
        requestSequence += 1;
        operation.controller.abort(reason);
        metrics.cancelledRequests += 1;
        finishOperation(operation);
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

    const navigationSnapshot = () => navigationKeys.map((key) => {
        const link = [...document.querySelectorAll('[data-prototype-navigation-key]')]
            .find((candidate) => candidate.dataset.prototypeNavigationKey === key);
        return {
            key,
            href: link?.href || initialUrl.href,
            active: Boolean(link?.classList.contains('is-active')),
            current: Boolean(link?.hasAttribute('aria-current')),
        };
    });
    const initialHeading = header.querySelector('.prototype-topbar__meta > h1, .prototype-topbar__meta > p');
    const initialMetadata = {
        title: document.title,
        heading: document.body.dataset.prototypeInitialHeading || initialHeading?.textContent?.trim() || '',
        contentOwnsHeading: document.body.dataset.prototypeInitialContentOwnsHeading === 'true' || initialHeading?.tagName === 'P',
        scenario: document.body.dataset.prototypeInitialScenario || 'ativo',
        navigation: navigationSnapshot(),
    };
    const metadataFromPayload = (payload) => ({
        title: payload.title,
        heading: payload.heading,
        contentOwnsHeading: payload.contentOwnsHeading,
        scenario: payload.scenario,
        navigation: payload.navigation.map((item) => ({ ...item })),
    });
    const inactivePages = new Map();
    let activePage = {
        key: pageIdentity(initialUrl),
        url: initialUrl,
        nodes: [...region.childNodes],
        metadata: initialMetadata,
        obtainedAt: performance.now(),
    };

    const updateCachedPageCount = () => {
        metrics.cachedPages = inactivePages.size;
    };
    const recordTiming = (source, duration) => {
        const rounded = Math.round(duration * 10) / 10;
        const samples = source === 'cache' ? metrics.cacheHitDurationsMs : metrics.cacheMissDurationsMs;
        samples.push(rounded);
        while (samples.length > timingSampleLimit) {
            samples.shift();
        }
        if (source === 'cache') {
            metrics.lastCacheHitDurationMs = rounded;
        } else {
            metrics.lastCacheMissDurationMs = rounded;
        }
        return rounded;
    };
    const discardPage = (page, reason) => {
        metrics.releasedNodeReferences += page.nodes.length;
        page.nodes.length = 0;
        page.metadata = null;
        page.url = null;
        if (reason === 'expired') {
            metrics.expiredCacheEntries += 1;
        } else if (reason === 'capacity') {
            metrics.capacityEvictions += 1;
        }
    };
    const pageExpired = (page) => performance.now() - page.obtainedAt >= pageCacheTtl;
    const removeExpiredPages = () => {
        inactivePages.forEach((page, key) => {
            if (!pageExpired(page)) {
                return;
            }
            inactivePages.delete(key);
            discardPage(page, 'expired');
        });
        updateCachedPageCount();
    };
    const storeInactivePage = (page) => {
        if (!page?.metadata || !page.key) {
            return;
        }
        if (pageExpired(page)) {
            discardPage(page, 'expired');
            updateCachedPageCount();
            return;
        }

        const replaced = inactivePages.get(page.key);
        if (replaced && replaced !== page) {
            inactivePages.delete(page.key);
            discardPage(replaced, 'replaced');
        }
        inactivePages.set(page.key, page);
        while (inactivePages.size > pageCacheInactiveLimit) {
            const oldestKey = inactivePages.keys().next().value;
            const oldestPage = inactivePages.get(oldestKey);
            inactivePages.delete(oldestKey);
            discardPage(oldestPage, 'capacity');
        }
        updateCachedPageCount();
    };
    const takeCachedPage = (key) => {
        removeExpiredPages();
        const page = inactivePages.get(key);
        if (!page) {
            metrics.cacheMisses += 1;
            syncMetrics();
            return null;
        }
        inactivePages.delete(key);
        metrics.cacheHits += 1;
        updateCachedPageCount();
        syncMetrics();
        return page;
    };
    const applyMetadata = (metadata) => {
        document.title = metadata.title;
        updateHeader(metadata.heading, metadata.contentOwnsHeading);
        updatePermanentNavigation(metadata.navigation);
    };
    const operationIsCurrent = (operation, source) => operation.sequence === requestSequence
        && (source === 'cache' || activeOperation === operation)
        && renderedEntry.entryId === operation.targetEntry.entryId;
    const activatePage = async (page, operation, { source, initialize = false, responseBytes = null } = {}) => {
        const startedAt = operation.startedAt ?? performance.now();
        lifecycle('clear-feedback');
        if (page !== activePage) {
            storeInactivePage(activePage);
            region.replaceChildren(...page.nodes);
            activePage = page;
        }
        activePage.url = operation.target;
        applyMetadata(activePage.metadata);
        if (initialize) {
            lifecycle('initialize', { root: region });
        }

        if (operation.historyMode === 'push') {
            history.pushState(stateWithEntry(null, operation.targetEntry, 0), '', operation.target.href);
        } else {
            const selectedUrl = publicUrl(window.location.href);
            if (selectedUrl?.href !== operation.target.href) {
                return false;
            }
            history.replaceState(
                stateWithEntry(history.state, operation.targetEntry, operation.restoreScroll),
                '',
                window.location.href,
            );
            metrics.historyStateWrites += 1;
        }
        renderedEntry = operation.targetEntry;
        metrics.renderedUrl = renderedEntry.url.href;
        metrics.renderedEntryId = renderedEntry.entryId;
        main.focus({ preventScroll: true });
        await new Promise((resolve) => requestAnimationFrame(() => requestAnimationFrame(resolve)));
        if (!operationIsCurrent(operation, source)) {
            return false;
        }

        const targetScroll = operation.historyMode === 'pop' ? Math.max(0, operation.restoreScroll) : 0;
        window.scrollTo(0, targetScroll);
        rememberScroll(renderedEntry.entryId, targetScroll);
        persistRenderedScroll();

        metrics.fragmentNavigations += 1;
        metrics.lastDurationMs = recordTiming(source, performance.now() - startedAt);
        metrics.lastResponseBytes = responseBytes;
        metrics.lastRequestedScrollY = targetScroll;
        metrics.lastAppliedScrollY = window.scrollY;
        verifyPermanentNodes();
        syncMetrics();
        lifecycle('navigation-announcement', { message: `${activePage.metadata.heading} carregado.` });
        window.dispatchEvent(new CustomEvent('jzl:navigation-complete', {
            detail: {
                url: operation.target.href,
                entryId: operation.targetEntry.entryId,
                durationMs: metrics.lastDurationMs,
                responseBytes,
                cacheHit: source === 'cache',
            },
        }));
        return true;
    };

    const performNavigation = async (operation) => {
        const requestUrl = new URL(operation.target.href);
        requestUrl.searchParams.set(fragmentParameter, '1');
        let timedOut = false;
        operation.timeoutTimer = window.setTimeout(() => {
            timedOut = true;
            operation.controller.abort('timeout');
        }, requestTimeout);
        beginOperation(operation);

        try {
            const response = await fetch(requestUrl, {
                method: 'GET',
                credentials: 'same-origin',
                redirect: 'follow',
                signal: operation.controller.signal,
                headers: { Accept: 'application/json' },
            });

            if (activeOperation !== operation || operation.sequence !== requestSequence) {
                return false;
            }

            const contentType = response.headers.get('Content-Type') || '';
            if (!response.ok || response.redirected || !validFragmentResponseUrl(response.url, requestUrl) || !contentType.toLowerCase().startsWith('application/json')) {
                throw new Error('unexpected-fragment-response');
            }

            const raw = await response.text();
            const prepared = preparePayload(JSON.parse(raw));
            if (activeOperation !== operation || operation.sequence !== requestSequence) {
                return false;
            }

            const page = {
                key: pageIdentity(operation.target),
                url: operation.target,
                nodes: [...prepared.content.childNodes],
                metadata: metadataFromPayload(prepared.payload),
                obtainedAt: performance.now(),
            };
            return await activatePage(page, operation, {
                source: 'network',
                initialize: true,
                responseBytes: new TextEncoder().encode(raw).byteLength,
            });
        } catch (error) {
            if (operation.cancelled || activeOperation !== operation || operation.sequence !== requestSequence) {
                return false;
            }

            metrics.failedNavigations += 1;
            syncMetrics();
            if (operation.historyMode === 'pop' || !operation.browserWasCoherent || timedOut && !selectedEntryMatchesRendered()) {
                window.location.assign(operation.target.href);
            } else {
                showFailure(operation.target);
            }
            return false;
        } finally {
            finishOperation(operation);
        }
    };

    const navigate = (input, { historyMode = 'push', targetEntry = null, restoreScroll = 0 } = {}) => {
        const target = publicUrl(input);
        if (!target) {
            return Promise.resolve(false);
        }

        const operationKey = historyMode === 'pop'
            ? `pop:${targetEntry?.entryId || 'unmanaged'}:${target.href}`
            : `push:${target.href}`;
        if (activeOperation?.key === operationKey) {
            metrics.deduplicatedRequests += 1;
            syncMetrics();
            return activeOperation.promise;
        }

        if (historyMode === 'push' && target.href === renderedEntry.url.href) {
            cancelActiveOperation('returned-to-rendered-entry');
            if (selectedEntryMatchesRendered()) {
                return Promise.resolve(true);
            }
            window.location.assign(target.href);
            return Promise.resolve(false);
        }

        cancelActiveOperation('superseded');
        saveRenderedScroll({ persist: true });
        const browserWasCoherent = selectedEntryMatchesRendered();
        const resolvedEntry = historyMode === 'pop' && targetEntry
            ? { entryId: targetEntry.entryId, url: target }
            : { entryId: createEntryId(), url: target };
        const identity = pageIdentity(target);
        let cachedPage = null;
        if (activePage.key === identity && !pageExpired(activePage)) {
            metrics.cacheHits += 1;
            cachedPage = activePage;
            syncMetrics();
        } else {
            cachedPage = takeCachedPage(identity);
        }
        if (cachedPage) {
            const cachedOperation = {
                key: operationKey,
                sequence: ++requestSequence,
                target,
                targetEntry: resolvedEntry,
                historyMode,
                restoreScroll: Math.max(0, Number(restoreScroll) || 0),
                startedAt: performance.now(),
            };
            metrics.pendingTarget = null;
            syncMetrics();
            return activatePage(cachedPage, cachedOperation, { source: 'cache' });
        }

        const operation = {
            key: operationKey,
            sequence: ++requestSequence,
            target,
            targetEntry: resolvedEntry,
            historyMode,
            restoreScroll: Math.max(0, Number(restoreScroll) || 0),
            browserWasCoherent,
            startedAt: performance.now(),
            controller: new AbortController(),
            timeoutTimer: null,
            indicatorTimer: null,
            indicatorVisible: false,
            cancelled: false,
            promise: null,
        };
        activeOperation = operation;
        metrics.fragmentRequests += 1;
        metrics.pendingTarget = target.href;
        syncMetrics();
        operation.promise = performNavigation(operation);
        return operation.promise;
    };

    document.addEventListener('click', (event) => {
        if (event.defaultPrevented || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) {
            return;
        }

        const link = event.target instanceof Element ? event.target.closest('a[href]') : null;
        if (!link || link.hasAttribute('download') || link.hasAttribute('data-jzl-native-navigation')) {
            return;
        }
        const targetAttribute = link.getAttribute('target');
        if (targetAttribute && targetAttribute.toLowerCase() !== '_self') {
            return;
        }

        const rawHref = link.getAttribute('href');
        if (!rawHref || rawHref.startsWith('#')) {
            return;
        }
        const linkUrl = new URL(link.href, window.location.href);
        const destination = publicUrl(linkUrl);
        if (!destination || linkUrl.hash) {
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

        const formUrl = new URL(form.action || window.location.href, window.location.href);
        const action = publicUrl(formUrl);
        if (!action || formUrl.hash) {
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
        saveRenderedScroll({ persist: true });
        const target = publicUrl(window.location.href);
        if (!target) {
            window.location.reload();
            return;
        }

        const selected = managedEntry(event.state);
        if (target.href === renderedEntry.url.href && (!selected || selected.entryId === renderedEntry.entryId)) {
            cancelActiveOperation('native-anchor-navigation');
            return;
        }

        const targetEntry = selected?.url.href === target.href
            ? selected
            : { entryId: createEntryId(), url: target, scrollY: 0 };
        const restoreScroll = scrollPositions.get(targetEntry.entryId) ?? targetEntry.scrollY;
        void navigate(target, {
            historyMode: 'pop',
            targetEntry,
            restoreScroll,
        });
    });

    window.addEventListener('scroll', () => {
        if (scrollFrame !== null) {
            return;
        }
        scrollFrame = requestAnimationFrame(() => {
            scrollFrame = null;
            saveRenderedScroll();
            const elapsed = performance.now() - lastScrollHistoryWriteAt;
            if (elapsed >= historyScrollWriteInterval) {
                persistRenderedScroll();
                return;
            }
            if (scrollPersistTimer === null) {
                scrollPersistTimer = window.setTimeout(() => {
                    scrollPersistTimer = null;
                    saveRenderedScroll({ persist: true });
                }, historyScrollWriteInterval - elapsed);
            }
        });
    }, { passive: true });
    window.addEventListener('pagehide', () => saveRenderedScroll({ persist: true }));
    history.scrollRestoration = 'manual';
})();
