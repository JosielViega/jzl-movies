<?php

declare(strict_types=1);

namespace Tests;

use App\Core\Csrf;
use App\Core\Request;
use App\Core\Response;
use App\Core\Router;
use App\Core\Session;
use App\Core\View;
use App\Validation\Validator;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class PrototypeAppShellTest extends TestCase
{
    /** @return iterable<string, array{string,string,string,bool}> */
    public static function prototypeRoutes(): iterable
    {
        yield 'home' => ['/prototipo', 'Início experimental — JZL Movies', 'Início', false];
        yield 'explore' => ['/prototipo/explorar', 'Explorar — JZL Movies', 'Explorar', false];
        yield 'library' => ['/prototipo/minha-lista', 'Minha Lista — JZL Movies', 'Minha Lista', false];
        yield 'releases' => ['/prototipo/lancamentos', 'Lançamentos — JZL Movies', 'Lançamentos', false];
        yield 'profile' => ['/prototipo/perfil', 'Perfil demonstrativo — JZL Movies', 'Perfil', false];
        yield 'history' => ['/prototipo/perfil/historico', 'Histórico demonstrativo — JZL Movies', 'Histórico', false];
        yield 'details' => ['/prototipo/titulo/orbita-nove', 'Órbita Nove — JZL Movies', 'Detalhes', true];
    }

    #[DataProvider('prototypeRoutes')]
    public function testEveryRouteKeepsACompleteProgressivelyEnhancedDocument(
        string $path,
        string $title,
        string $heading,
        bool $contentOwnsHeading,
    ): void {
        $response = $this->dispatch($path, ['cenario' => 'ativo']);
        $body = $response->body();

        self::assertSame(200, $response->status());
        self::assertSame('text/html; charset=UTF-8', $response->headers()['Content-Type']);
        self::assertStringStartsWith('<!doctype html>', $body);
        self::assertStringContainsString('<title>' . $title . '</title>', $body);
        self::assertStringContainsString('data-prototype-page-region', $body);
        self::assertStringContainsString('/assets/js/prototype-navigation.js?v=jzl09b1', $body);
        self::assertStringContainsString('data-prototype-initial-scenario="ativo"', $body);
        self::assertSame(1, substr_count($body, 'data-prototype-feedback'));
        self::assertSame(1, substr_count($body, '<h1'));
        self::assertStringContainsString($contentOwnsHeading ? '<p>' . $heading . '</p>' : '<h1>' . $heading . '</h1>', $body);
    }

    #[DataProvider('prototypeRoutes')]
    public function testEveryRouteReturnsTheVersionedFragmentContract(
        string $path,
        string $title,
        string $heading,
        bool $contentOwnsHeading,
    ): void {
        $response = $this->dispatch($path, ['cenario' => 'ativo', '__jzl_fragment' => '1']);
        $payload = $this->decode($response);

        self::assertSame(200, $response->status());
        self::assertSame('application/json; charset=UTF-8', $response->headers()['Content-Type']);
        self::assertSame('private, no-store', $response->headers()['Cache-Control']);
        self::assertSame(['version', 'title', 'heading', 'contentOwnsHeading', 'scenario', 'navigation', 'html'], array_keys($payload));
        self::assertSame(1, $payload['version']);
        self::assertSame($title, $payload['title']);
        self::assertSame($heading, $payload['heading']);
        self::assertSame($contentOwnsHeading, $payload['contentOwnsHeading']);
        self::assertSame('ativo', $payload['scenario']);
        self::assertCount(5, $payload['navigation']);
        self::assertStringContainsString('prototype-demo-footer', $payload['html']);
        self::assertStringNotContainsString('<!doctype', strtolower($payload['html']));
        self::assertStringNotContainsString('<html', strtolower($payload['html']));
        self::assertStringNotContainsString('<script', strtolower($payload['html']));
        self::assertStringNotContainsString('prototype-icon-sprite', $payload['html']);
        self::assertStringNotContainsString('prototype-sidebar', $payload['html']);
        self::assertStringNotContainsString('prototype-bottom-nav', $payload['html']);
        self::assertStringNotContainsString('data-prototype-feedback', $payload['html']);
        self::assertStringNotContainsString('https://', $payload['html']);
        self::assertStringNotContainsString('http://', $payload['html']);
    }

    public function testOnlyTheExactScalarFragmentFlagActivatesJson(): void
    {
        foreach ([null, '0', 'true', ['1']] as $fragment) {
            $query = ['cenario' => 'ativo'];
            if ($fragment !== null) {
                $query['__jzl_fragment'] = $fragment;
            }
            $response = $this->dispatch('/prototipo/explorar', $query);

            self::assertSame('text/html; charset=UTF-8', $response->headers()['Content-Type']);
            self::assertStringStartsWith('<!doctype html>', $response->body());
        }
    }

    public function testFragmentsPreserveValidatedScenarioSearchAndFiltersWithoutReflection(): void
    {
        $payload = $this->decode($this->dispatch('/prototipo/explorar', [
            'cenario' => 'novo',
            'q' => 'sinal',
            'tipo' => 'series',
            'genero' => 'misterio',
            'ano' => '2025',
            'ordem' => 'recentes',
            '__jzl_fragment' => '1',
        ]));

        self::assertSame('novo', $payload['scenario']);
        self::assertStringContainsString('value="sinal"', $payload['html']);
        self::assertStringContainsString('<option value="series" selected>', $payload['html']);
        self::assertStringContainsString('<option value="misterio" selected>', $payload['html']);
        self::assertStringContainsString('<option value="2025" selected>', $payload['html']);
        self::assertStringContainsString('<option value="recentes" selected>', $payload['html']);
        self::assertStringNotContainsString('__jzl_fragment', $payload['html']);

        $escaped = $this->decode($this->dispatch('/prototipo/explorar', [
            'cenario' => 'ativo',
            'q' => '<script>alert(1)</script>',
            '__jzl_fragment' => '1',
        ]));
        self::assertStringNotContainsString('<script>alert(1)</script>', $escaped['html']);
        self::assertStringContainsString('&lt;script&gt;alert(1)&lt;/script&gt;', $escaped['html']);
    }

    public function testPhpQuerySemanticsKeepScalarArraysAndDuplicatesOrderSensitive(): void
    {
        parse_str('q=sinal&q%5B%5D=outro', $scalarThenArray);
        parse_str('q%5B%5D=outro&q=sinal', $arrayThenScalar);
        self::assertIsArray($scalarThenArray['q']);
        self::assertSame(['outro'], $scalarThenArray['q']);
        self::assertSame('sinal', $arrayThenScalar['q']);
        self::assertNotSame($scalarThenArray, $arrayThenScalar);

        parse_str('q=um&q=dois', $firstDuplicateOrder);
        parse_str('q=dois&q=um', $secondDuplicateOrder);
        self::assertSame('dois', $firstDuplicateOrder['q']);
        self::assertSame('um', $secondDuplicateOrder['q']);

        $arrayPayload = $this->decode($this->dispatch('/prototipo/explorar', array_merge($scalarThenArray, [
            'cenario' => 'ativo',
            '__jzl_fragment' => '1',
        ])));
        $scalarPayload = $this->decode($this->dispatch('/prototipo/explorar', array_merge($arrayThenScalar, [
            'cenario' => 'ativo',
            '__jzl_fragment' => '1',
        ])));
        self::assertStringNotContainsString('value="sinal"', $arrayPayload['html']);
        self::assertStringContainsString('value="sinal"', $scalarPayload['html']);

        $firstDuplicatePayload = $this->decode($this->dispatch('/prototipo/explorar', array_merge($firstDuplicateOrder, [
            'cenario' => 'ativo',
            '__jzl_fragment' => '1',
        ])));
        $secondDuplicatePayload = $this->decode($this->dispatch('/prototipo/explorar', array_merge($secondDuplicateOrder, [
            'cenario' => 'ativo',
            '__jzl_fragment' => '1',
        ])));
        self::assertStringContainsString('value="dois"', $firstDuplicatePayload['html']);
        self::assertStringContainsString('value="um"', $secondDuplicatePayload['html']);
    }

    public function testInitialHomeWithoutScenarioLinksToTheExplicitActiveScenario(): void
    {
        $body = $this->dispatch('/prototipo', [])->body();

        self::assertStringContainsString('data-prototype-initial-scenario="ativo"', $body);
        self::assertStringContainsString('href="/prototipo?cenario=ativo"', $body);
        self::assertStringContainsString('href="/prototipo/explorar?cenario=ativo"', $body);
    }

    public function testDetailsAndHistoryExposeCorrectHeadingAndNavigationSemantics(): void
    {
        $details = $this->decode($this->dispatch('/prototipo/titulo/orbita-nove', [
            'cenario' => 'ativo',
            '__jzl_fragment' => '1',
        ]));
        self::assertTrue($details['contentOwnsHeading']);
        self::assertSame(1, substr_count($details['html'], '<h1'));
        self::assertStringContainsString('<h1>Órbita Nove</h1>', $details['html']);

        $history = $this->decode($this->dispatch('/prototipo/perfil/historico', [
            'cenario' => 'ativo',
            'tipo' => 'filmes',
            '__jzl_fragment' => '1',
        ]));
        $profile = array_values(array_filter($history['navigation'], static fn (array $item): bool => $item['key'] === 'profile'))[0];
        self::assertTrue($profile['active']);
        self::assertFalse($profile['current']);
        self::assertStringContainsString('name="tipo" value="filmes"', $history['html']);
        self::assertStringContainsString('action="/prototipo/perfil/historico"', $history['html']);
    }

    public function testUnknownTitleKeepsAJson404ForFragmentRequests(): void
    {
        $response = $this->dispatch('/prototipo/titulo/nao-existe', [
            'cenario' => 'ativo',
            '__jzl_fragment' => '1',
        ]);
        $payload = $this->decode($response);

        self::assertSame(404, $response->status());
        self::assertSame(['version' => 1, 'error' => 'not_found'], $payload);
        self::assertStringNotContainsString('<html', strtolower($response->body()));
    }

    public function testJavaScriptHasBoundedNavigationAndIdempotentPageInitialization(): void
    {
        $navigation = (string) file_get_contents(dirname(__DIR__) . '/public/assets/js/prototype-navigation.js');
        $interactions = (string) file_get_contents(dirname(__DIR__) . '/public/assets/js/prototype.js');
        $styles = (string) file_get_contents(dirname(__DIR__) . '/public/assets/css/prototype.css');
        $controller = (string) file_get_contents(dirname(__DIR__) . '/app/Controllers/PrototypeController.php');

        foreach ([
            'AbortController',
            'requestSequence',
            'operation.sequence !== requestSequence',
            'requestTimeout',
            'popstate',
            'pushState',
            'replaceState',
            'checkValidity',
            'credentials: \'same-origin\'',
            'response.redirected',
            'invalid-fragment-contract',
            'data-jzl-native-navigation',
            'window.location.assign',
            'showFailure',
            'scrollEntryLimit = 40',
            'historyScrollWriteInterval = 250',
            'pageCacheInactiveLimit = 6',
            'pageCacheTtl = 5 * 60 * 1000',
            'loadingIndicatorDelay = 200',
            'deduplicatedRequests',
            'cacheHits',
            'cacheMisses',
            'expiredCacheEntries',
            'capacityEvictions',
            'releasedNodeReferences',
            'region.replaceChildren(...page.nodes)',
            'selectedEntryMatchesRendered',
            'returned-to-rendered-entry',
            "lifecycle('navigation-announcement'",
        ] as $required) {
            self::assertStringContainsString($required, $navigation);
        }
        self::assertStringNotContainsString('eval(', $navigation . $interactions);
        self::assertStringNotContainsString('localStorage', $navigation);
        self::assertStringNotContainsString('indexedDB', $navigation);
        self::assertStringNotContainsString('serviceWorker', $navigation);
        self::assertStringNotContainsString('prefetch', strtolower($navigation));
        self::assertStringNotContainsString('document.body.innerHTML', $navigation);
        self::assertStringNotContainsString('document.documentElement.innerHTML', $navigation);
        self::assertStringNotContainsString("lifecycle('announce'", $navigation);
        self::assertStringNotContainsString('.prototype-main.is-navigating .prototype-page__content', $styles);
        self::assertStringContainsString('.prototype-feedback.is-navigation-announcement', $styles);
        self::assertStringContainsString('new WeakSet()', $interactions);
        self::assertStringContainsString("document.addEventListener('jzl:initialize'", $interactions);
        self::assertStringContainsString("lifecycle('initialize', { root: region })", $navigation);
        self::assertSame(1, substr_count($controller, '$this->fixtures->forScenario($scenario)'));
        self::assertStringContainsString("if (\$pageKey === 'home')", $controller);
    }

    public function testNavigationRuntimeHandlesConcurrencyHistoryFailuresAndDelayedIndicators(): void
    {
        $harness = <<<'JS'
const assert = require('node:assert/strict');
const fs = require('node:fs');
const vm = require('node:vm');
const source = fs.readFileSync(process.argv[2], 'utf8');

class EventHub {
    constructor() { this.listeners = new Map(); this.dispatched = []; }
    addEventListener(type, listener) {
        const listeners = this.listeners.get(type) || [];
        listeners.push(listener);
        this.listeners.set(type, listeners);
    }
    dispatchEvent(event) {
        this.dispatched.push(event.type);
        for (const listener of this.listeners.get(event.type) || []) listener.call(this, event);
        return !event.defaultPrevented;
    }
}

class ClassList {
    constructor() { this.values = new Set(); }
    add(...values) { values.forEach((value) => this.values.add(value)); }
    remove(...values) { values.forEach((value) => this.values.delete(value)); }
    contains(value) { return this.values.has(value); }
    toggle(value, force) {
        const next = force === undefined ? !this.values.has(value) : force;
        if (next) this.values.add(value); else this.values.delete(value);
        return next;
    }
}

class FakeElement extends EventHub {
    constructor(tagName = 'div') {
        super();
        this.tagName = tagName.toUpperCase();
        this.dataset = {};
        this.attributes = new Map();
        this.classList = new ClassList();
        this.textContent = '';
        this.href = '';
        this.content = null;
        this.childNodes = [];
        this.html = '';
        this.localState = 0;
        this.focusCount = 0;
    }
    setAttribute(name, value) { this.attributes.set(name, String(value)); }
    getAttribute(name) { return this.attributes.has(name) ? this.attributes.get(name) : null; }
    hasAttribute(name) { return this.attributes.has(name); }
    removeAttribute(name) { this.attributes.delete(name); }
    closest(selector) { return selector === 'a[href]' && this.tagName === 'A' ? this : null; }
    querySelector() { return null; }
    replaceChildren(...children) {
        this.childNodes = children;
        this.content = children.map((child) => child.html || '').join('');
        this.textContent = '';
    }
    replaceWith(replacement) { this.replacement = replacement; }
    focus() { this.focusCount += 1; }
}

function deferred() {
    let resolve;
    let reject;
    const promise = new Promise((res, rej) => { resolve = res; reject = rej; });
    return { promise, resolve, reject };
}

function createEnvironment() {
    let now = 0;
    let timerSequence = 0;
    const timers = new Map();
    let rafSequence = 0;
    let rafQueue = [];
    const windowHub = new EventHub();
    const documentHub = new EventHub();
    const documentElement = new FakeElement('html');
    const body = new FakeElement('body');
    const region = new FakeElement('div');
    const homeNode = new FakeElement('section');
    homeNode.html = 'HOME';
    region.childNodes = [homeNode];
    region.content = 'HOME';
    const main = new FakeElement('main');
    const header = new FakeElement('header');
    const heading = new FakeElement('h1');
    header.querySelector = () => heading;
    const feedback = new FakeElement('div');
    const sprite = new FakeElement('svg');
    const sidebar = new FakeElement('nav');
    const bottomNavigation = new FakeElement('nav');
    const stylesheet = new FakeElement('link');
    const interactionsScript = new FakeElement('script');
    const navigationScript = new FakeElement('script');
    const brands = [new FakeElement('a'), new FakeElement('a')];
    const navKeys = ['home', 'explore', 'library', 'releases', 'profile'];
    const navLinks = navKeys.flatMap((key) => {
        const first = new FakeElement('a');
        const second = new FakeElement('a');
        first.dataset.prototypeNavigationKey = key;
        second.dataset.prototypeNavigationKey = key;
        const path = key === 'home' ? '/prototipo' : `/prototipo/${key === 'library' ? 'minha-lista' : key === 'releases' ? 'lancamentos' : key === 'profile' ? 'perfil' : 'explorar'}`;
        first.href = `http://127.0.0.1:8015${path}?cenario=ativo`;
        second.href = first.href;
        if (key === 'home') {
            first.classList.add('is-active');
            second.classList.add('is-active');
            first.setAttribute('aria-current', 'page');
            second.setAttribute('aria-current', 'page');
        }
        return [first, second];
    });

    const selectors = new Map([
        ['[data-prototype-page-region]', region],
        ['.prototype-main', main],
        ['[data-prototype-header]', header],
        ['.prototype-icon-sprite', sprite],
        ['.prototype-sidebar', sidebar],
        ['.prototype-bottom-nav', bottomNavigation],
        ['[data-prototype-feedback]', feedback],
        ['link[href*="prototype.css"]', stylesheet],
        ['script[src*="/prototype.js"]', interactionsScript],
        ['script[src*="prototype-navigation.js"]', navigationScript],
    ]);

    const document = Object.assign(documentHub, {
        documentElement,
        body,
        title: 'Home',
        querySelector: (selector) => selectors.get(selector) || null,
        querySelectorAll: (selector) => selector === '[data-prototype-navigation-key]'
            ? navLinks
            : selector === '[data-prototype-brand]' ? brands : [],
        createElement: (tagName) => {
            if (tagName === 'template') {
                const template = { content: { html: '', childNodes: [], querySelector: () => null } };
                Object.defineProperty(template, 'innerHTML', {
                    set(value) {
                        template.content.html = value;
                        const node = new FakeElement('section');
                        node.html = value;
                        template.content.childNodes = [node];
                    },
                });
                return template;
            }
            return new FakeElement(tagName);
        },
    });

    const location = {
        href: 'http://127.0.0.1:8015/prototipo#conteudo-prototipo',
        assigned: null,
        reloaded: false,
        get origin() { return new URL(this.href).origin; },
        assign(url) { this.assigned = new URL(url, this.href).href; this.href = this.assigned; },
        reload() { this.reloaded = true; },
    };
    const history = {
        stack: [{ url: location.href, state: { foreign: 'preserved' } }],
        index: 0,
        scrollRestoration: 'auto',
        replaceCount: 0,
        get state() { return this.stack[this.index].state; },
        replaceState(state, unused, url) {
            this.replaceCount += 1;
            this.stack[this.index] = { state, url: new URL(url, location.href).href };
            location.href = this.stack[this.index].url;
        },
        pushState(state, unused, url) {
            this.stack.splice(this.index + 1);
            this.stack.push({ state, url: new URL(url, location.href).href });
            this.index = this.stack.length - 1;
            location.href = this.stack[this.index].url;
        },
        back() {
            if (this.index === 0) return;
            this.index -= 1;
            location.href = this.stack[this.index].url;
            windowHub.dispatchEvent({ type: 'popstate', state: this.state });
        },
        forward() {
            if (this.index >= this.stack.length - 1) return;
            this.index += 1;
            location.href = this.stack[this.index].url;
            windowHub.dispatchEvent({ type: 'popstate', state: this.state });
        },
    };
    const requests = [];
    const fetch = (url, options) => {
        const pending = deferred();
        const request = { url: url.href, options, pending, aborted: false };
        options.signal.addEventListener('abort', () => {
            request.aborted = true;
            pending.reject(new Error('aborted'));
        }, { once: true });
        requests.push(request);
        return pending.promise;
    };
    const window = Object.assign(windowHub, {
        location,
        history,
        fetch,
        AbortController,
        scrollY: 0,
        setTimeout(callback, delay) {
            const id = ++timerSequence;
            timers.set(id, { at: now + delay, callback });
            return id;
        },
        clearTimeout(id) { timers.delete(id); },
        scrollTo(x, y) { this.scrollY = y; },
    });
    body.dataset.prototypeInitialHeading = 'Início';
    body.dataset.prototypeInitialContentOwnsHeading = 'false';
    body.dataset.prototypeInitialScenario = 'ativo';
    const CustomEvent = class {
        constructor(type, options = {}) { this.type = type; this.detail = options.detail; }
    };
    const context = vm.createContext({
        window,
        document,
        history,
        fetch,
        AbortController,
        URL,
        URLSearchParams,
        TextEncoder,
        Element: FakeElement,
        HTMLFormElement: class extends FakeElement {},
        FormData: class { entries() { return []; } },
        CustomEvent,
        performance: { now: () => now },
        requestAnimationFrame(callback) {
            const id = ++rafSequence;
            rafQueue.push({ id, callback });
            return id;
        },
        console,
    });
    vm.runInContext(source, context, { filename: 'prototype-navigation.js' });

    const navigation = (active) => navKeys.map((key) => ({
        key,
        label: key,
        icon: key,
        href: `http://127.0.0.1:8015${key === 'home' ? '/prototipo' : `/prototipo/${key === 'library' ? 'minha-lista' : key === 'releases' ? 'lancamentos' : key === 'profile' ? 'perfil' : 'explorar'}`}?cenario=ativo`,
        active: key === active,
        current: key === active,
    }));
    const payload = (name, active = name.toLowerCase()) => JSON.stringify({
        version: 1,
        title: `${name} — JZL Movies`,
        heading: name,
        contentOwnsHeading: false,
        scenario: 'ativo',
        navigation: navigation(active),
        html: `<section data-page="${name}">${name}</section>`,
    });
    const click = (path) => {
        const link = new FakeElement('a');
        link.href = new URL(path, location.href).href;
        link.setAttribute('href', path);
        const event = {
            type: 'click', target: link, button: 0,
            defaultPrevented: false, metaKey: false, ctrlKey: false, shiftKey: false, altKey: false,
            preventDefault() { this.defaultPrevented = true; },
        };
        document.dispatchEvent(event);
        return event;
    };
    const response = (request, body, overrides = {}) => ({
        ok: overrides.ok ?? true,
        redirected: overrides.redirected ?? false,
        url: overrides.url ?? request.url,
        headers: { get: () => overrides.contentType ?? 'application/json; charset=UTF-8' },
        text: overrides.text ?? (() => Promise.resolve(body)),
    });
    const resolveRequest = (request, name, overrides = {}) => request.pending.resolve(response(request, payload(name, overrides.active), overrides));
    const flush = async () => {
        for (let round = 0; round < 12; round += 1) {
            await Promise.resolve();
            if (rafQueue.length > 0) {
                const queued = rafQueue;
                rafQueue = [];
                queued.forEach(({ callback }) => callback(now));
            }
        }
    };
    const advance = async (milliseconds) => {
        const target = now + milliseconds;
        while (true) {
            const due = [...timers.entries()].filter(([, timer]) => timer.at <= target).sort((a, b) => a[1].at - b[1].at)[0];
            if (!due) break;
            timers.delete(due[0]);
            now = due[1].at;
            due[1].callback();
            await flush();
        }
        now = target;
        await flush();
    };
    const metrics = () => JSON.parse(documentElement.dataset.jzlNavigationMetrics);
    const scroll = async (y) => {
        window.scrollY = y;
        window.dispatchEvent({ type: 'scroll' });
        await flush();
    };
    return { window, document, history, location, region, homeNode, main, feedback, body, requests, click, payload, response, resolveRequest, flush, advance, metrics, scroll };
}

async function complete(env, request, name, overrides = {}) {
    env.resolveRequest(request, name, overrides);
    await env.flush();
}

const completed = [];
async function scenario(name, callback) {
    await callback(createEnvironment());
    completed.push(name);
}

(async () => {
    await scenario('A-B-A cancels the pending request', async (env) => {
        assert.equal(new URL(env.location.href).hash, '#conteudo-prototipo');
        assert.equal(env.history.state.foreign, 'preserved');
        env.click('/prototipo/explorar');
        assert.equal(env.requests.length, 1);
        env.click('/prototipo');
        await env.flush();
        assert.equal(env.requests[0].aborted, true);
        assert.equal(env.region.content, 'HOME');
        assert.equal(env.history.stack.length, 1);
        assert.equal(env.metrics().failedNavigations, 0);
        assert.equal(env.feedback.classList.contains('is-error'), false);
    });

    await scenario('repeated target is deduplicated', async (env) => {
        env.click('/prototipo/explorar');
        env.click('/prototipo/explorar');
        assert.equal(env.requests.length, 1);
        assert.equal(env.metrics().deduplicatedRequests, 1);
        await complete(env, env.requests[0], 'Explorar', { active: 'explore' });
        assert.match(env.region.content, /Explorar/);
        assert.equal(env.history.stack.length, 2);
        assert.equal(env.document.dispatched.filter((type) => type === 'jzl:initialize').length, 1);
    });

    await scenario('late B cannot replace C', async (env) => {
        env.click('/prototipo/explorar');
        const lateBody = deferred();
        env.requests[0].pending.resolve(env.response(env.requests[0], '', { text: () => lateBody.promise }));
        await env.flush();
        env.click('/prototipo/perfil');
        assert.equal(env.requests.length, 2);
        await complete(env, env.requests[1], 'Perfil', { active: 'profile' });
        lateBody.resolve(env.payload('Explorar', 'explore'));
        await env.flush();
        assert.match(env.region.content, /Perfil/);
        assert.equal(new URL(env.location.href).pathname, '/prototipo/perfil');
    });

    await scenario('popstate cancels a pending push', async (env) => {
        env.click('/prototipo/explorar');
        await complete(env, env.requests[0], 'Explorar', { active: 'explore' });
        await env.advance(300001);
        env.click('/prototipo/perfil');
        const pendingProfile = env.requests[1];
        env.history.back();
        assert.equal(pendingProfile.aborted, true);
        assert.equal(env.requests.length, 3);
        await complete(env, env.requests[2], 'Início', { active: 'home' });
        assert.match(env.region.content, /Início/);
        assert.equal(new URL(env.location.href).pathname, '/prototipo');
    });

    await scenario('new push supersedes a pending popstate', async (env) => {
        env.click('/prototipo/explorar');
        await complete(env, env.requests[0], 'Explorar', { active: 'explore' });
        await env.advance(300001);
        env.history.back();
        const pendingHome = env.requests[1];
        env.click('/prototipo/perfil');
        assert.equal(pendingHome.aborted, true);
        await complete(env, env.requests[2], 'Perfil', { active: 'profile' });
        assert.match(env.region.content, /Perfil/);
        assert.equal(new URL(env.location.href).pathname, '/prototipo/perfil');
    });

    await scenario('failed push during popstate recovers traditionally', async (env) => {
        env.click('/prototipo/explorar');
        await complete(env, env.requests[0], 'Explorar', { active: 'explore' });
        await env.advance(300001);
        env.history.back();
        env.click('/prototipo/perfil');
        env.requests[2].pending.reject(new Error('network'));
        await env.flush();
        assert.equal(new URL(env.location.assigned).pathname, '/prototipo/perfil');
    });

    await scenario('same URL entries keep independent scroll positions', async (env) => {
        await env.scroll(500);
        const firstHomeId = env.history.state.jzl.entryId;
        env.click('/prototipo/explorar');
        await complete(env, env.requests.at(-1), 'Explorar', { active: 'explore' });
        env.click('/prototipo');
        await env.flush();
        const secondHomeId = env.history.state.jzl.entryId;
        assert.notEqual(firstHomeId, secondHomeId);
        await env.scroll(1200);
        env.click('/prototipo/perfil');
        await complete(env, env.requests.at(-1), 'Perfil', { active: 'profile' });
        env.history.back();
        await env.flush();
        assert.equal(env.window.scrollY, 1200);
        env.history.back();
        await env.flush();
        env.history.back();
        await env.flush();
        assert.equal(env.window.scrollY, 500);
    });

    await scenario('normal failure preserves content and offers recovery', async (env) => {
        env.click('/prototipo/explorar');
        env.requests[0].pending.reject(new Error('network'));
        await env.flush();
        assert.equal(env.region.content, 'HOME');
        assert.equal(env.feedback.classList.contains('is-error'), true);
        assert.equal(env.location.assigned, null);
    });

    await scenario('popstate failure uses traditional recovery', async (env) => {
        env.click('/prototipo/explorar');
        await complete(env, env.requests[0], 'Explorar', { active: 'explore' });
        await env.advance(300001);
        env.history.back();
        env.requests[1].pending.reject(new Error('network'));
        await env.flush();
        assert.equal(new URL(env.location.assigned).pathname, '/prototipo');
    });

    await scenario('timeout fails without leaving the indicator active', async (env) => {
        env.click('/prototipo/explorar');
        await env.advance(12000);
        assert.equal(env.requests[0].aborted, true);
        assert.equal(env.metrics().failedNavigations, 1);
        assert.equal(env.body.classList.contains('is-navigating'), false);
        assert.equal(env.feedback.classList.contains('is-error'), true);
    });

    await scenario('invalid JSON is rejected', async (env) => {
        env.click('/prototipo/explorar');
        env.requests[0].pending.resolve(env.response(env.requests[0], '{'));
        await env.flush();
        assert.equal(env.region.content, 'HOME');
        assert.equal(env.feedback.classList.contains('is-error'), true);
    });

    await scenario('unexpected response origin is rejected', async (env) => {
        env.click('/prototipo/explorar');
        env.requests[0].pending.resolve(env.response(env.requests[0], env.payload('Explorar', 'explore'), {
            url: 'https://example.com/prototipo/explorar?__jzl_fragment=1',
        }));
        await env.flush();
        assert.equal(env.region.content, 'HOME');
        assert.equal(env.feedback.classList.contains('is-error'), true);
    });

    await scenario('fast response never shows the visual indicator', async (env) => {
        env.click('/prototipo/explorar');
        await complete(env, env.requests[0], 'Explorar', { active: 'explore' });
        await env.advance(200);
        assert.equal(env.metrics().loadingIndicatorsShown, 0);
        assert.equal(env.body.classList.contains('is-navigating'), false);
    });

    await scenario('slow response shows and then removes the discrete indicator', async (env) => {
        env.click('/prototipo/explorar');
        await env.advance(200);
        assert.equal(env.body.classList.contains('is-navigating'), true);
        await complete(env, env.requests[0], 'Explorar', { active: 'explore' });
        assert.equal(env.body.classList.contains('is-navigating'), false);
        assert.equal(env.metrics().loadingIndicatorsShown, 1);
        assert.equal(env.metrics().permanentNodesPreserved, true);
    });

    await scenario('initial page is reused without another request', async (env) => {
        const initialNode = env.homeNode;
        env.click('/prototipo/explorar');
        await env.advance(40);
        await complete(env, env.requests[0], 'Explorar', { active: 'explore' });
        assert.equal(env.metrics().cacheMisses, 1);
        assert.equal(env.metrics().fragmentRequests, 1);
        assert.equal(env.metrics().lastCacheMissDurationMs, 40);
        env.click('/prototipo');
        await env.flush();
        assert.equal(env.requests.length, 1);
        assert.equal(env.region.childNodes[0], initialNode);
        assert.equal(env.metrics().cacheHits, 1);
        assert.equal(env.metrics().lastCacheHitDurationMs, 0);
        assert.equal(env.metrics().loadingIndicatorsShown, 0);
    });

    await scenario('implicit initial scenario matches real explicit navigation links', async (env) => {
        const initialNode = env.homeNode;
        env.click('/prototipo/explorar?cenario=ativo');
        await complete(env, env.requests[0], 'Explorar', { active: 'explore' });
        env.click('/prototipo?cenario=ativo');
        await env.flush();
        assert.equal(env.requests.length, 1);
        assert.equal(env.region.childNodes[0], initialNode);
        assert.equal(new URL(env.location.href).search, '?cenario=ativo');
        assert.equal(env.history.stack.length, 3);
    });

    await scenario('cache hit cancels a pending miss', async (env) => {
        env.click('/prototipo/perfil');
        await complete(env, env.requests[0], 'Perfil', { active: 'profile' });
        const profileNode = env.region.childNodes[0];
        env.click('/prototipo');
        await env.flush();
        env.click('/prototipo/explorar');
        const pendingExplore = env.requests[1];
        env.click('/prototipo/perfil');
        await env.flush();
        assert.equal(pendingExplore.aborted, true);
        assert.equal(env.requests.length, 2);
        assert.equal(env.region.childNodes[0], profileNode);
        assert.equal(env.body.classList.contains('is-navigating'), false);
        assert.equal(env.metrics().failedNavigations, 0);
    });

    await scenario('DOM identity local state and listeners survive cache reuse', async (env) => {
        env.click('/prototipo/explorar');
        await complete(env, env.requests[0], 'Explorar', { active: 'explore' });
        const exploreNode = env.region.childNodes[0];
        exploreNode.localState = 17;
        env.click('/prototipo');
        await env.flush();
        env.click('/prototipo/explorar');
        await env.flush();
        assert.equal(env.region.childNodes[0], exploreNode);
        assert.equal(env.region.childNodes[0].localState, 17);
        assert.equal(env.document.dispatched.filter((type) => type === 'jzl:initialize').length, 1);
        assert.equal(env.requests.length, 1);
    });

    await scenario('filters scenarios and canonical query identity stay isolated', async (env) => {
        env.click('/prototipo/explorar?cenario=ativo&q=sinal');
        await complete(env, env.requests[0], 'Explorar ativo', { active: 'explore' });
        const activeSearchNode = env.region.childNodes[0];
        env.click('/prototipo');
        await env.flush();
        env.click('/prototipo/explorar?cenario=novo&q=sinal');
        await complete(env, env.requests[1], 'Explorar novo', { active: 'explore' });
        const newScenarioNode = env.region.childNodes[0];
        assert.notEqual(newScenarioNode, activeSearchNode);
        env.click('/prototipo');
        await env.flush();
        env.click('/prototipo/explorar?q=sinal&cenario=ativo');
        await env.flush();
        assert.equal(env.requests.length, 2);
        assert.equal(env.region.childNodes[0], activeSearchNode);
        assert.equal(env.metrics().cacheMisses, 2);
        env.click('/prototipo');
        await env.flush();
        env.click('/prototipo/explorar?tipo=filmes&tipo=series');
        await complete(env, env.requests[2], 'Tipos um', { active: 'explore' });
        env.click('/prototipo');
        await env.flush();
        env.click('/prototipo/explorar?tipo=series&tipo=filmes');
        assert.equal(env.requests.length, 4);
        assert.equal(env.metrics().cacheMisses, 4);
    });

    await scenario('scalar and array parameter order keeps conservative identities', async (env) => {
        env.click('/prototipo/explorar?q=sinal&q%5B%5D=outro');
        await complete(env, env.requests[0], 'Escalar antes do array', { active: 'explore' });
        const firstNode = env.region.childNodes[0];
        env.click('/prototipo');
        await env.flush();
        env.click('/prototipo/explorar?q%5B%5D=outro&q=sinal');
        assert.equal(env.requests.length, 2);
        await complete(env, env.requests[1], 'Array antes do escalar', { active: 'explore' });
        assert.notEqual(env.region.childNodes[0], firstNode);
    });

    await scenario('duplicate parameter order keeps conservative identities', async (env) => {
        env.click('/prototipo/explorar?q=um&q=dois');
        await complete(env, env.requests[0], 'Duplicados um dois', { active: 'explore' });
        const firstNode = env.region.childNodes[0];
        env.click('/prototipo');
        await env.flush();
        env.click('/prototipo/explorar?q=dois&q=um');
        assert.equal(env.requests.length, 2);
        await complete(env, env.requests[1], 'Duplicados dois um', { active: 'explore' });
        assert.notEqual(env.region.childNodes[0], firstNode);
    });

    await scenario('expired entry is discarded and fetched again', async (env) => {
        env.click('/prototipo/explorar');
        await complete(env, env.requests[0], 'Explorar', { active: 'explore' });
        const firstExploreNode = env.region.childNodes[0];
        env.click('/prototipo');
        await env.flush();
        await env.advance(300001);
        env.click('/prototipo/explorar');
        assert.equal(env.requests.length, 2);
        await complete(env, env.requests[1], 'Explorar atualizada', { active: 'explore' });
        assert.notEqual(env.region.childNodes[0], firstExploreNode);
        assert.equal(env.metrics().expiredCacheEntries >= 1, true);
        assert.equal(env.metrics().releasedNodeReferences >= 1, true);
    });

    await scenario('expired active page remains visible but a new representation is fetched', async (env) => {
        const initialNode = env.homeNode;
        await env.advance(300001);
        env.click('/prototipo');
        await env.flush();
        assert.equal(env.requests.length, 0);
        assert.equal(env.region.childNodes[0], initialNode);
        env.click('/prototipo?cenario=ativo');
        assert.equal(env.requests.length, 1);
        assert.equal(env.region.childNodes[0], initialNode);
        await complete(env, env.requests[0], 'Início atualizado', { active: 'home' });
        assert.notEqual(env.region.childNodes[0], initialNode);
        assert.equal(env.metrics().cacheMisses, 1);
    });

    await scenario('expired active page is fetched for another history entry', async (env) => {
        const initialNode = env.homeNode;
        env.click('/prototipo?cenario=ativo');
        await env.flush();
        assert.equal(env.requests.length, 0);
        await env.advance(300001);
        env.history.back();
        assert.equal(env.requests.length, 1);
        assert.equal(env.region.childNodes[0], initialNode);
        await complete(env, env.requests[0], 'Início restaurado', { active: 'home' });
        assert.notEqual(env.region.childNodes[0], initialNode);
    });

    await scenario('response URL uses the exact requested serialization for spaces', async (env) => {
        env.click('/prototipo/explorar?q=dois%20filmes');
        assert.match(env.requests[0].url, /q=dois\+filmes/);
        await complete(env, env.requests[0], 'Dois filmes', { active: 'explore' });
        assert.match(env.region.content, /Dois filmes/);
        assert.match(env.location.href, /q=dois%20filmes/);
        assert.equal(env.feedback.classList.contains('is-error'), false);
    });

    await scenario('unexpected response path is rejected', async (env) => {
        env.click('/prototipo/explorar?q=sinal');
        env.requests[0].pending.resolve(env.response(env.requests[0], env.payload('Explorar', 'explore'), {
            url: 'http://127.0.0.1:8015/prototipo/perfil?q=sinal&__jzl_fragment=1',
        }));
        await env.flush();
        assert.equal(env.region.content, 'HOME');
        assert.equal(env.feedback.classList.contains('is-error'), true);
    });

    await scenario('unexpected response query is rejected', async (env) => {
        env.click('/prototipo/explorar?q=sinal');
        env.requests[0].pending.resolve(env.response(env.requests[0], env.payload('Explorar', 'explore'), {
            url: 'http://127.0.0.1:8015/prototipo/explorar?q=outro&__jzl_fragment=1',
        }));
        await env.flush();
        assert.equal(env.region.content, 'HOME');
        assert.equal(env.feedback.classList.contains('is-error'), true);
    });

    await scenario('LRU keeps six inactive pages and releases the oldest', async (env) => {
        const paths = [
            ['/prototipo/explorar', 'Explorar', 'explore'],
            ['/prototipo/minha-lista', 'Lista', 'library'],
            ['/prototipo/lancamentos', 'Lançamentos', 'releases'],
            ['/prototipo/perfil', 'Perfil', 'profile'],
            ['/prototipo/perfil/historico', 'Histórico', 'profile'],
            ['/prototipo/titulo/um', 'Título um', 'home'],
            ['/prototipo/titulo/dois', 'Título dois', 'home'],
        ];
        for (const [path, name, active] of paths) {
            env.click(path);
            await complete(env, env.requests.at(-1), name, { active });
        }
        assert.equal(env.metrics().cachedPages, 6);
        assert.equal(env.metrics().capacityEvictions, 1);
        assert.equal(env.metrics().releasedNodeReferences >= 1, true);
        env.click('/prototipo');
        assert.equal(env.requests.length, 8);
        assert.equal(env.metrics().cacheMisses, 8);
    });

    await scenario('LRU promotes a recently reused page', async (env) => {
        const paths = [
            ['/prototipo/explorar', 'Explorar', 'explore'],
            ['/prototipo/minha-lista', 'Lista', 'library'],
            ['/prototipo/lancamentos', 'Lançamentos', 'releases'],
            ['/prototipo/perfil', 'Perfil', 'profile'],
            ['/prototipo/perfil/historico', 'Histórico', 'profile'],
            ['/prototipo/titulo/um', 'Título um', 'home'],
        ];
        let exploreNode = null;
        for (const [path, name, active] of paths) {
            env.click(path);
            await complete(env, env.requests.at(-1), name, { active });
            if (path === '/prototipo/explorar') exploreNode = env.region.childNodes[0];
        }
        env.click('/prototipo/explorar');
        await env.flush();
        assert.equal(env.region.childNodes[0], exploreNode);
        assert.equal(env.requests.length, 6);
        env.click('/prototipo/titulo/dois');
        await complete(env, env.requests.at(-1), 'Título dois', { active: 'home' });
        assert.equal(env.metrics().capacityEvictions, 1);
        env.click('/prototipo/explorar');
        await env.flush();
        assert.equal(env.requests.length, 7);
        assert.equal(env.region.childNodes[0], exploreNode);
    });

    await scenario('back and forward reuse visited pages', async (env) => {
        env.click('/prototipo/explorar');
        await complete(env, env.requests[0], 'Explorar', { active: 'explore' });
        env.click('/prototipo/perfil');
        await complete(env, env.requests[1], 'Perfil', { active: 'profile' });
        env.history.back();
        await env.flush();
        assert.match(env.region.content, /Explorar/);
        env.history.back();
        await env.flush();
        assert.equal(env.region.content, 'HOME');
        env.history.forward();
        await env.flush();
        assert.match(env.region.content, /Explorar/);
        env.history.forward();
        await env.flush();
        assert.match(env.region.content, /Perfil/);
        assert.equal(env.requests.length, 2);
    });

    await scenario('network failures and invalid responses are never cached', async (env) => {
        env.click('/prototipo/explorar');
        env.requests[0].pending.resolve(env.response(env.requests[0], '{'));
        await env.flush();
        env.click('/prototipo/explorar');
        env.requests[1].pending.reject(new Error('network'));
        await env.flush();
        env.click('/prototipo/explorar');
        assert.equal(env.requests.length, 3);
        assert.equal(env.metrics().cacheHits, 0);
        assert.equal(env.metrics().cacheMisses, 3);
    });

    await scenario('scroll writes are throttled and consolidated before transition', async (env) => {
        assert.equal(env.history.replaceCount, 1);
        for (let y = 10; y <= 200; y += 10) {
            await env.scroll(y);
        }
        assert.equal(env.history.replaceCount, 1);
        await env.advance(249);
        assert.equal(env.history.replaceCount, 1);
        await env.advance(1);
        assert.equal(env.history.replaceCount, 2);
        env.click('/prototipo/explorar');
        assert.equal(env.history.replaceCount, 3);
        assert.equal(env.history.state.jzl.scrollY, 200);
        assert.equal(env.metrics().historyStateWrites, 3);
    });

    process.stdout.write(JSON.stringify(completed));
})().catch((error) => {
    console.error(error.stack || error);
    process.exitCode = 1;
});
JS;

        $temporary = tempnam(sys_get_temp_dir(), 'jzl-navigation-');
        self::assertNotFalse($temporary);
        file_put_contents($temporary, $harness);
        $pipes = [];
        try {
            $process = @proc_open(
                ['node', $temporary, dirname(__DIR__) . '/public/assets/js/prototype-navigation.js'],
                [1 => ['pipe', 'w'], 2 => ['pipe', 'w']],
                $pipes,
                dirname(__DIR__),
                null,
                ['bypass_shell' => true],
            );
            if (!is_resource($process)) {
                self::markTestSkipped('Node.js não está disponível para o teste comportamental da navegação.');
            }
            $stdout = stream_get_contents($pipes[1]);
            $stderr = stream_get_contents($pipes[2]);
            fclose($pipes[1]);
            fclose($pipes[2]);
            $exitCode = proc_close($process);
        } finally {
            @unlink($temporary);
        }

        self::assertSame(0, $exitCode, $stderr);
        $scenarios = json_decode($stdout, true, 512, JSON_THROW_ON_ERROR);
        self::assertCount(32, $scenarios);
        self::assertContains('A-B-A cancels the pending request', $scenarios);
        self::assertContains('same URL entries keep independent scroll positions', $scenarios);
        self::assertContains('slow response shows and then removes the discrete indicator', $scenarios);
        self::assertContains('LRU keeps six inactive pages and releases the oldest', $scenarios);
        self::assertContains('LRU promotes a recently reused page', $scenarios);
        self::assertContains('implicit initial scenario matches real explicit navigation links', $scenarios);
        self::assertContains('expired active page remains visible but a new representation is fetched', $scenarios);
        self::assertContains('response URL uses the exact requested serialization for spaces', $scenarios);
        self::assertContains('scroll writes are throttled and consolidated before transition', $scenarios);
    }

    /** @param array<string, mixed> $query */
    private function dispatch(string $path, array $query): Response
    {
        $request = new Request(
            queryParams: $query,
            server: ['REQUEST_METHOD' => 'GET', 'REQUEST_URI' => $path],
        );
        $session = new Session(false);
        $app = [
            'request' => $request,
            'view' => new View(dirname(__DIR__) . '/resources/views'),
            'session' => $session,
            'csrf' => new Csrf($session),
            'validator' => new Validator(),
            'config' => ['name' => 'JZL Movies'],
            'router' => new Router(),
        ];
        /** @var Router $router */
        $router = require dirname(__DIR__) . '/routes/web.php';

        return $router->dispatch($request);
    }

    /** @return array<string, mixed> */
    private function decode(Response $response): array
    {
        return json_decode($response->body(), true, 512, JSON_THROW_ON_ERROR);
    }
}
