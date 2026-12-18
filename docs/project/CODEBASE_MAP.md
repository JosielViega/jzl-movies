# Mapa técnico compacto

| Módulo | Pontos de entrada / implementação | Testes / referência |
|---|---|---|
| HTTP | `public/index.php`, `bootstrap/app.php`, `routes/web.php`, `app/Core/{Router,Request,Response}.php` | `tests/RouterTest.php` |
| Página demonstrativa | `app/Controllers/HomeController.php`, `app/Core/View.php`, `resources/views/`, `public/assets/` | `docs/ARCHITECTURE.md` |
| Protótipo visual e App Shell | `app/Controllers/PrototypeController.php`, `app/Prototype/{HomeFixtures,MediaDetailsFixtures,LibraryFixtures,DiscoveryFixtures,ReleaseFixtures,HistoryFixtures,ProfileFixtures}.php`, rotas `/prototipo*`, `resources/views/layouts/{prototype,prototype-fragment}.php`, `resources/views/components/prototype/{page-region,feedback}.php`, demais views do protótipo, `public/assets/{css,js,images}/prototype*` e `public/assets/js/prototype-navigation.js` | `tests/{PrototypeController,PrototypeNavigation,PrototypeMediaDetails,PrototypeLibrary,PrototypeDiscovery,PrototypeReleases,PrototypeHistory,PrototypeProfile,PrototypeMobileRefinement,PrototypeAppShell,HomeFixtures,MediaDetailsFixtures,LibraryFixtures,DiscoveryFixtures,ReleaseFixtures,HistoryFixtures,ProfileFixtures}Test.php`, `docs/design/{APP_SHELL,VISUAL_FOUNDATION,HOME,NAVIGATION,MEDIA_DETAILS,LIBRARY,DISCOVERY,RELEASES,HISTORY,PROFILE,PERFORMANCE_STRATEGY}.md` |
| Segurança | `app/Core/{Session,Csrf,ErrorHandler,Logger}.php`, `app/Validation/Validator.php`, `app/Helpers/functions.php` | `tests/{Csrf,Validator,Helpers}Test.php`, `docs/SECURITY.md` |
| Configuração e banco | `.env.example`, `config/{app,database}.php`, `app/Core/Database.php`, `bin/migrate.php`, `database/migrations/` | `docs/ARCHITECTURE.md` |
| Desenvolvimento local | `bin/{setup,serve,server-router,port-status,port-release}.php`, `bin/lib/{Port,PortRegistry,ProjectSetup}.php` | `tests/{Port,PortRegistry,ProjectSetup}Test.php`, `docs/LOCAL_DEVELOPMENT.md` |
| Deploy | `bin/{deploy-audit,invalidate-hostgator-package,build-hostgator-mirror,verify-hostgator-mirror}.php`, `bin/lib/{DeployCoverageGuard,HostgatorPackagePaths,HostgatorMirrorBuilder,HostgatorMirrorVerifier}.php`, `deploy/hostgator/config/deploy.php` | testes `Hostgator*` e `DeployCoverageGuardTest.php` |
| Qualidade e estado | `composer.json`, scripts em `bin/`, `phpunit.xml`, `.github/workflows/ci.yml` | testes `ChangedFiles`, `PhpLinter`, `DocumentationGuard`, `ProjectStatus`, `Task*` |
| Produto | `docs/project/{PROJECT,REQUIREMENTS,ROADMAP,PROJECT_STATE,DECISIONS,KNOWN_ISSUES}.md` | política em `docs/workflow/DOCUMENTATION_POLICY.md` |

Não existem repositories, services, entidades, migrations ou integrações de domínio. Os contratos em `docs/workflow/tasks/HD-*.json` são exemplos históricos inativos do ModeloPHP. Atualize este mapa apenas quando pontos de entrada, módulos ou testes mudarem.
