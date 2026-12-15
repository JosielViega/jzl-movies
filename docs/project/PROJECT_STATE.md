# Estado atual — JZL Movies

## Estado estruturado

<!-- project-state:start -->
current_stage=JZL-04
status=AUTOMATED_TESTS_PASSED
base_branch=main
work_branch=feat/jzl-04-media-details
last_reviewed_implementation_sha=561aaa1b7ecde4879f1ef5bd20129f00bf4d845b
manual_validation=PENDING
<!-- project-state:end -->

- JZL-00 aprovada; JZL-01 e JZL-01.1 integradas pelo PR #1; JZL-02 homologada e integrada pelo PR #2 no SHA `8d3f18253c24bda2e4dc2cfcd92c749a2f818f9a`, com CI pós-merge 49339529381 aprovada.
- JZL-03: revisão incremental do Host no SHA `561aaa1b7ecde4879f1ef5bd20129f00bf4d845b` confirma 29 arquivos no escopo, contratos JZL-01/02 inalterados, núcleo e dependências preservados. Cinco rotas GET explícitas, layout compartilhado, cenário validado e estados vazios; refinamentos pendentes da JZL-02 implementados.
- CI [49353682697](https://github.com/JosielViega/jzl-movies/actions/runs/49353682697) aprovada em PHP 8.2 Windows/Linux: 178 testes, 949/956 assertions e 3/0 skips respectivamente; 61 arquivos de produção, zero não classificados/conflitos e mirror de 156 arquivos íntegro.
- Usuário informou execução e aprovação do roteiro manual completo em 2026-12-14. Homologação registrada para navegação, responsividade, cenários e interações demonstrativas. Host revisou código e CI, sem reexecutar testes locais.
- JZL-03 integrada pelo PR #3 no SHA-base `89339404273548ef9c0e847da49a6857783b9dd2`; CI pós-merge 49356774112 aprovada antes do início desta tarefa.
- A implementação original da JZL-04 foi publicada no SHA `cf9f823d528120d53f220b6a8598e3143d994ecd`, teve a CI Windows/Linux [49362128181](https://github.com/JosielViega/jzl-movies/actions/runs/49362128181) confirmada pelo Host e recebeu homologação manual do usuário.
- JZL-04.1 em refinamento após revisão técnica do Host: progresso demonstrativo unificado entre Home e detalhes, cenários coerentes, temporada inicial determinística, tabs acessíveis e ajustes visuais pontuais. A revalidação manual incremental, publicação e nova CI permanecem pendentes.
- Protótipo multipágina sob `/prototipo`, sem banco, TMDB ou persistência. O SHA estruturado da última implementação revisada permanece preservado até a revisão da JZL-04.1 pelo Host.
- Nome comercial, marca definitiva, estados funcionais da coleção, MVP detalhado e arquitetura de domínio continuam pendentes. Contratos HD-* são referências históricas inativas.
