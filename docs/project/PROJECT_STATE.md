# Estado atual — JZL Movies

## Estado estruturado

<!-- project-state:start -->
current_stage=JZL-05
status=AUTOMATED_TESTS_PASSED
base_branch=main
work_branch=feat/jzl-05-library
last_reviewed_implementation_sha=dc9282082c8a82f3d1aea1e13ddaff6fcdf2ceee
manual_validation=PENDING
<!-- project-state:end -->

- JZL-00 aprovada; JZL-01 e JZL-01.1 integradas pelo PR #1; JZL-02 homologada e integrada pelo PR #2 no SHA `8d3f18253c24bda2e4dc2cfcd92c749a2f818f9a`, com CI pós-merge 49339529381 aprovada.
- JZL-03: revisão incremental do Host no SHA `561aaa1b7ecde4879f1ef5bd20129f00bf4d845b` confirma 29 arquivos no escopo, contratos JZL-01/02 inalterados, núcleo e dependências preservados. Cinco rotas GET explícitas, layout compartilhado, cenário validado e estados vazios; refinamentos pendentes da JZL-02 implementados.
- CI [49353682697](https://github.com/JosielViega/jzl-movies/actions/runs/49353682697) aprovada em PHP 8.2 Windows/Linux: 178 testes, 949/956 assertions e 3/0 skips respectivamente; 61 arquivos de produção, zero não classificados/conflitos e mirror de 156 arquivos íntegro.
- Usuário informou execução e aprovação do roteiro manual completo em 2026-12-14. Homologação registrada para navegação, responsividade, cenários e interações demonstrativas. Host revisou código e CI, sem reexecutar testes locais.
- JZL-03 integrada pelo PR #3 no SHA-base `89339404273548ef9c0e847da49a6857783b9dd2`; CI pós-merge 49356774112 aprovada antes do início desta tarefa.
- A implementação original da JZL-04 foi publicada no SHA `cf9f823d528120d53f220b6a8598e3143d994ecd`, teve a CI Windows/Linux [49362128181](https://github.com/JosielViega/jzl-movies/actions/runs/49362128181) confirmada pelo Host e recebeu homologação manual do usuário.
- JZL-04.1 aprovada tecnicamente pelo Host no SHA `458960ef0c52256227b7dbe8d0d4ae2074388b33`: 16 arquivos no delta e 23 no escopo acumulado, contrato JZL-04 preservado. Progresso demonstrativo unificado, cenários coerentes, temporada inicial determinística, tabs acessíveis e refinamentos visuais.
- CI [49533860314](https://github.com/JosielViega/jzl-movies/actions/runs/49533860314) aprovada em PHP 8.2 Windows/Linux: 194 testes, 1184/1191 assertions e 3/0 skips respectivamente; 64 arquivos de produção, zero não classificados/conflitos, mirror íntegro de 159 arquivos.
- Usuário aprovou a JZL-04.1 em 2026-12-15, após envio de capturas mobile. Host revisou código, CI e capturas, sem reexecutar testes locais; a aprovação do usuário complementa a evidência visual parcial.
- JZL-04 e JZL-04.1 foram integradas no SHA-base `d96cb3eb91b41ca7c6adc95ef77a8c5e00699f46`; a CI pós-merge [49544956776](https://github.com/JosielViega/jzl-movies/actions/runs/49544956776) foi aprovada antes do início da JZL-05.
- JZL-05 publicada no SHA `dc9282082c8a82f3d1aea1e13ddaff6fcdf2ceee`: Minha Lista com categorias derivadas, filtros, ordenação e integração demonstrativa com Home e detalhes. O Host confirmou a CI Windows/Linux [49549385391](https://github.com/JosielViega/jzl-movies/actions/runs/49549385391) e solicitou a JZL-05.1 para alinhar casos extremos de classificação e compactar a introdução; validação manual permanece pendente.
- JZL-05.1 validada localmente: 215 testes, 1325 asserções e 3 skips esperados; 65 arquivos de produção classificados e mirror íntegro com 160 arquivos. Classificação PHP/JavaScript, disponibilidade desconhecida e composição compacta foram verificadas; homologação manual permanece pendente.
- Protótipo multipágina sob `/prototipo`, sem banco, TMDB ou persistência. Próximo passo autorizado: concluir gates, publicar a branch da JZL-05 e encaminhar revisão ao Host.
- Nome comercial, marca definitiva, estados funcionais da coleção, MVP detalhado e arquitetura de domínio continuam pendentes. Contratos HD-* são referências históricas inativas.
