# Estado atual — JZL Movies

## Estado estruturado

<!-- project-state:start -->
current_stage=JZL-02
status=AUTOMATED_TESTS_PASSED
base_branch=main
work_branch=feat/jzl-02-home
last_reviewed_implementation_sha=f4db03f2469bd2ce2a0af817fc557fb8a7688e38
manual_validation=PENDING
<!-- project-state:end -->

- JZL-00 aprovada pelo Host e pelo usuário: implementação `f778bd97a946e9c0bb0b98fcae60804e592db44c`, CI 49290487197, registro documental `5332309619f458954722e977776b42504c9d5d0b`.
- JZL-01 e refinamento JZL-01.1 aprovados tecnicamente pelo Host: revisão dos 28 arquivos iniciais e delta de 12 arquivos da correção; contrato JZL-01 preservado, sem alterações de dependências ou núcleo.
- CI [49300310776](https://github.com/JosielViega/jzl-movies/actions/runs/49300310776) no SHA revisado: Windows e Linux aprovados em PHP 8.2; 162 testes, 815/822 assertions respectivamente, 3/0 skips de plataforma; 50 arquivos de produção, zero não classificados/conflitos, mirror de 145 arquivos íntegro em ambos.
- Usuário aprovou a fundação visual refinada em 2026-12-14, enviando captura mobile da Home compacta. Aprovação registrada para a composição e direção visual do protótipo. Não equivale a homologação de marca definitiva, produção ou funcionalidades reais; o Host não reexecutou os testes locais.
- Protótipo isolado em `/prototipo`, porta local reportada 8015, sem banco, TMDB ou persistência. A Home abre diretamente em Próximos episódios, com pôsteres compactos e navegação responsiva.
- O PR #1 foi integrado pelo Host à `main` no SHA `f4db03f2469bd2ce2a0af817fc557fb8a7688e38`; a CI do merge [49301918982](https://github.com/JosielViega/jzl-movies/actions/runs/49301918982) foi aprovada antes do início da JZL-02.
- JZL-02 implementada em `feat/jzl-02-home`: Home contextual com seis seções no cenário ativo, três cenários demonstrativos por GET, fixtures locais com referência temporal explícita, seções condicionais e componentes reutilizáveis. Não há banco, sessão adicional, persistência ou integração externa.
- Evidência local JZL-02: suíte completa com 168 testes, 861 asserções e 3 testes ignorados; testes focados, smoke HTTP, sintaxe JavaScript, contrato e verificações de deploy executados; auditoria sem arquivos não classificados ou conflitos e mirror HostGator com 148 arquivos. Homologação visual mobile e desktop permanece pendente.
- Nome comercial, identidade de marca definitiva, estados funcionais da coleção, MVP detalhado e arquitetura de domínio continuam pendentes.
- Contratos HD-* permanecem referências históricas inativas do ModeloPHP.
