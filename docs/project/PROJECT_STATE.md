# Estado atual — JZL Movies

## Estado estruturado

<!-- project-state:start -->
current_stage=JZL-09A.1
status=IMPLEMENTED
base_branch=main
work_branch=feat/jzl-09a-app-shell
last_reviewed_implementation_sha=07e273b2a111439cc7b55568dd57cc9ad08cb31d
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
- JZL-05 publicada no SHA `dc9282082c8a82f3d1aea1e13ddaff6fcdf2ceee`: Minha Lista com categorias derivadas, filtros, ordenação e integração demonstrativa com Home e detalhes. O Host confirmou a CI Windows/Linux [49549385391](https://github.com/JosielViega/jzl-movies/actions/runs/49549385391) e solicitou a JZL-05.1 para alinhar casos extremos de classificação e compactar a introdução.
- JZL-05.1 aprovada tecnicamente pelo Host no SHA `fbb61b7fa5f30e2a42c322d6e0b00f6ba7347317`: 15 arquivos no delta e 31 no escopo acumulado, contrato JZL-05 preservado, classificação PHP/JavaScript alinhada, disponibilidade desconhecida e introdução compacta.
- CI [49556146109](https://github.com/JosielViega/jzl-movies/actions/runs/49556146109) aprovada em PHP 8.2 Windows/Linux: 215 testes, 1325/1332 assertions e 3/0 skips respectivamente; 65 arquivos de produção, zero não classificados/conflitos e mirror íntegro de 160 arquivos.
- Usuário confirmou a aprovação da revisão manual em 2026-12-15. O Host revisou código, logs da CI e captura mobile, sem reexecutar testes locais; a verificação automatizada do JavaScript é estrutural, não substitui a homologação de interações.
- Refinamentos estéticos não bloqueantes para avaliação na JZL-08: reduzir rótulos repetidos de categoria nos pôsteres, compactar ordenação e suavizar barra horizontal das categorias.
- JZL-05 e JZL-05.1 integradas pelo PR #5 no SHA-base `413085db2e9516be616b0bd0d46889766814407a`; CI pós-merge [49791471919](https://github.com/JosielViega/jzl-movies/actions/runs/49791471919) aprovada antes do início desta tarefa.
- JZL-06 implementa Explorar com busca/filtros sobre as 12 fixtures e Lançamentos pessoais derivados da mesma fonte estruturada usada pela Home. A implementação original foi revisada pelo Host e refinada na JZL-06.1.
- O Host confirmou a CI Windows/Linux [49799558882](https://github.com/JosielViega/jzl-movies/actions/runs/49799558882) da JZL-06 no SHA `c0a144b549efdff4c852c816b7bd5e3ae496ba8f` e solicitou a JZL-06.1 para alinhar a grade e os tokens visuais, a ordenação isolada e as projeções temporais de filmes, temporadas e episódios.
- JZL-06.1 aprovada tecnicamente pelo Host no SHA `c6cab550e28b75cf008f550fcf67fb9071429730`: 23 arquivos no delta e 28 no escopo acumulado, contrato JZL-06 preservado, grade compartilhada, tokens corrigidos, projeções temporais e contagens consistentes.
- CI [49811243696](https://github.com/JosielViega/jzl-movies/actions/runs/49811243696) aprovada em PHP 8.2 Windows/Linux: 235 testes, 1444/1451 assertions e 3/0 skips respectivamente; 67 arquivos de produção, zero não classificados/conflitos e mirror íntegro de 162 arquivos.
- Usuário confirmou homologação manual em 2026-12-16. O Host revisou código e logs da CI, sem reexecutar testes locais ou visualizar capturas refinadas.
- JZL-06 e JZL-06.1 integradas pelo PR #6 no SHA-base `53932b2034511830b281fa60df588a8b34a2ba5d`; CI pós-merge [49842473524](https://github.com/JosielViega/jzl-movies/actions/runs/49842473524) aprovada antes do início desta tarefa.
- JZL-07 implementa Perfil e Histórico demonstrativos derivados das mesmas fixtures de detalhes e biblioteca. O cenário ativo contém 1 filme e 11 episódios, totalizando 597 minutos conhecidos; `em-dia` contém 1 filme e 16 episódios, totalizando 817 minutos; `novo` permanece zerado.
- O histórico usa datas e durações estruturadas, filtros por tipo, agrupamento cronológico e estados vazios distintos. Não introduz banco, autenticação, persistência, avaliações ou recursos sociais.
- O Host revisou a JZL-07 no SHA `ede12c93f9f95fbe639f4bb65e386b78f2c15cd8` e confirmou a CI Windows/Linux [49872980098](https://github.com/JosielViega/jzl-movies/actions/runs/49872980098), solicitando exclusivamente os três refinamentos da JZL-07.1.
- JZL-07.1 corrige a especificidade do acesso ao histórico, alinha os cards ao fallback compartilhado e separa duração individual de tempo acumulado sem alterar catálogo, marcações, datas ou contrato.
- Gates locais da JZL-07.1 concluídos: 256 testes e 1580 assertions, 3 skips esperados; auditoria com 71 arquivos de produção e zero não classificados/conflitos; mirror íntegro com 166 arquivos; contrato JZL-07 preservado e aprovado objetivamente.
- JZL-07.1 aprovada tecnicamente pelo Host no SHA `96bb582b87cd436436738c1124ff7226f90c2665`: 11 arquivos no delta e 29 no escopo acumulado, contrato JZL-07 preservado, correções de contraste, fallback e duração acumulada confirmadas.
- CI [50046424728](https://github.com/JosielViega/jzl-movies/actions/runs/50046424728) aprovada em PHP 8.2 Windows/Linux: 256 testes, 1580/1587 assertions e 3/0 skips respectivamente; 71 arquivos de produção, zero não classificados/conflitos e mirror íntegro de 166 arquivos.
- Usuário confirmou validação manual em 2026-12-17. O Host revisou código e logs da CI, sem reexecutar testes locais. A descrição das cores no relatório do executor estava invertida; o CSS revisado define fundo branco e texto escuro.
- JZL-07 e JZL-07.1 integradas pelo PR #7 no SHA-base `ee556547e2c9c0c71fc3c28c4b2d987c5908c59e`; CI pós-merge [50052362668](https://github.com/JosielViega/jzl-movies/actions/runs/50052362668) aprovada antes da JZL-08B.
- JZL-08A concluiu a avaliação global das interfaces com prioridade mobile e capturas do usuário em 422 × 980 px. A JZL-08B implementa filtros nativos recolhíveis, densidade visual consistente e documentação da estratégia futura de desempenho, sem App Shell, navegação dinâmica ou carregamento progressivo.
- JZL-08B aprovada tecnicamente pelo Host no SHA `95e760c70527c8f519e2bd777b93e48dbdade9e3`: 32 arquivos no escopo autorizado, contratos anteriores preservados, componente compartilhado de filtros nativos, densidade mobile refinada e documentação da estratégia de desempenho.
- CI [50104175786](https://github.com/JosielViega/jzl-movies/actions/runs/50104175786) aprovada em PHP 8.2 Windows/Linux: 262 testes, 1619/1626 assertions e 3/0 skips respectivamente; 72 arquivos de produção, zero não classificados/conflitos e mirror íntegro de 167 arquivos.
- Usuário confirmou a homologação visual final (JZL-08C) em 2026-12-17. Host revisou código e logs da CI, sem reexecutar testes locais ou visualizar novas capturas; baseline quantitativo inválido descartado, sem percentual de ganho alegado. A fundação visual do protótipo fica homologada, sem antecipar marca definitiva ou domínio.
- JZL-08B/JZL-08C integradas pelo PR #8 no SHA-base `854bc792277ba36c26930020b533e51882009666`; CI pós-merge [50109684278](https://github.com/JosielViega/jzl-movies/actions/runs/50109684278) concluída com sucesso antes da JZL-09A.
- JZL-09A implementa App Shell progressivo, contrato JSON de fragmentos, navegação dinâmica cancelável, histórico/rolagem, recuperação nativa e ciclo de vida idempotente. As rotas PHP completas permanecem como fallback; não há cache, prefetch, Service Worker, TMDB ou persistência.
- O Host revisou a JZL-09A no SHA `07e273b2a111439cc7b55568dd57cc9ad08cb31d` e confirmou a CI Windows/Linux [50120067548](https://github.com/JosielViega/jzl-movies/actions/runs/50120067548), solicitando os refinamentos de estabilidade da JZL-09A.1 antes de qualquer cache de páginas.
- JZL-09A.1 separa conteúdo renderizado, URL, entrada e operação pendente; deduplica intenções idênticas; invalida concorrência; associa rolagem a entradas estáveis; preserva âncoras; e atrasa o indicador visual por 200 ms sem ocultar conteúdo. Cache, prefetch e JZL-09B permanecem fora do escopo.
- A implementação JZL-09A.1 aguarda revisão do Host, CI da branch e homologação manual. As medições locais são diagnósticas e não representam garantia de produção.
- Nome comercial, marca definitiva, estados funcionais da coleção, MVP detalhado e arquitetura de domínio continuam pendentes. Contratos HD-* são referências históricas inativas.
