# Changelog

Todas as mudanças relevantes do JZL Movies serão documentadas aqui.

## [Unreleased]

### Added

- JZL-09B: cache em memória das páginas visitadas, com reaproveitamento dos nós DOM, página inicial incluída, limite de seis inativas, TTL de cinco minutos e remoção LRU.
- Métricas locais de hit/miss, expiração, capacidade, requisições e tempos de navegação, sem telemetria externa ou percentuais sem baseline.
- JZL-09A: App Shell progressivo sobre as rotas PHP, com contrato JSON versionado, região de página compartilhada e fallback de documento completo.
- Navegação dinâmica com cancelamento, validação antes da troca, History API, restauração de rolagem, foco, recuperação nativa e métricas diagnósticas locais.
- Ciclo de vida JavaScript idempotente para imagens, Home e detalhes inseridos dinamicamente.
- JZL-08B: componente compartilhado de pesquisa e filtros recolhíveis, com resumo validado, indicador de controles ativos e funcionamento sem JavaScript.
- Estratégia planejada de desempenho para App Shell, cache, carregamento progressivo, prefetch e dados compartilhados, sem antecipar sua implementação.
- JZL-07: perfil demonstrativo com identidade fictícia, estatísticas derivadas e obras assistidas recentemente.
- Histórico cronológico derivado das fixtures, com filtros por tipo, durações estruturadas e estados vazios globais ou filtrados.
- JZL-06: busca local com filtros combináveis sobre o catálogo fictício e prateleiras editoriais sem duplicação.
- Agenda pessoal de filmes, temporadas e episódios, com datas ISO estruturadas, grupos cronológicos, filtros e estados sem data.
- JZL-05: Minha Lista funcional no protótipo, com categorias derivadas, contagens globais, filtros por tipo, ordenação e estados vazios.
- Projeção compartilhada de acompanhamento, estados Em dia/Concluído, dois títulos fictícios de cobertura e contrato determinístico JZL-05.
- Integração local entre biblioteca, Home e detalhes, incluindo entrada automática na coleção e categoria atualizada em memória.
- JZL-03: cinco páginas demonstrativas com rotas GET explícitas e navegação real entre Início, Explorar, Minha Lista, Lançamentos e Perfil.
- Layout compartilhado com identificação, cabeçalho, navegações mobile/desktop, seletor de cenário, dados fictícios e feedback acessível.
- Estados vazios das páginas independentes, perfil demonstrativo, contrato JZL-03 e documentação de navegação.
- JZL-02: Home contextual com cenários ativo, novo e em dia selecionáveis por parâmetro GET validado.
- Seções de próximos lançamentos, disponíveis recentemente e Em alta, com fixtures locais e referência fictícia em 18 de dezembro de 2026.
- Componentes reutilizáveis de seção de pôsteres e card compacto de lançamento.
- Contrato determinístico JZL-02 e documentação específica da Home.
- JZL-01: fundação visual Cinematic Minimal e Home experimental isolada em `/prototipo`.
- Componentes reutilizáveis de navegação, cards, cabeçalho de seção e sprite SVG.
- Ilustrações SVG locais e interação temporária de acompanhamento com desfazer.
- Contrato determinístico e documentação da fundação visual experimental.

- Baseline inicial do JZL Movies derivado do ModeloPHP.
- Identidade técnica provisória, visão do produto, requisitos, roadmap e estado próprios.
- Interface demonstrativa inicial em português do Brasil.

### Changed

- JZL-09B.1: identidade do cache alinhada à semântica PHP para cenário padrão, escalares, arrays e duplicados; TTL da página ativa e validação estrita da URL interna corrigidos sem alterar URL pública, capacidade ou prazo.
- Rolagem do App Shell passa a manter posições em memória e limitar gravações em `history.replaceState` a 250 ms, consolidando o estado nas transições.
- Voltar, avançar e revisitar URLs válidas podem restaurar imediatamente a página desacoplada, preservando foco, histórico, listeners e estado local sem novo GET de fragmento.
- JZL-09A.1: concorrência e histórico da navegação dinâmica estabilizados com deduplicação de destino pendente, cancelamento ao retornar ao conteúdo visível, identidade por entrada e rolagens independentes para URLs repetidas.
- Indicador de navegação adiado por 200 ms, sem redução de opacidade ou sucesso visual automático; âncoras nativas, feedback de ações e recuperação de falhas permanecem preservados.
- As cinco áreas, Histórico e detalhes preservam o shell visual durante navegações elegíveis, sem introduzir cache, prefetch ou persistência.
- JZL-08B: densidade mobile refinada em Home, Explorar, Minha Lista, Lançamentos, detalhes, Perfil e Histórico; rótulos redundantes removidos com estados, progresso, fallback e alvos de toque preservados.
- JZL-07.1: contraste do acesso ao histórico, fallback compartilhado dos cards e formatação de tempo acumulado refinados sem alterar as fixtures existentes.
- JZL-06.1: Explorar reutiliza a grade responsiva da Minha Lista e a ordenação isolada mostra o catálogo completo; Lançamentos passa a projetar filmes lançados e estreias de temporada com datas ISO estritas, marcações e contagens visíveis coerentes.
- Home passa a derivar futuros e recentes da mesma projeção usada pela página de Lançamentos, com limite e link para excedentes.
- JZL-05.1: precedência e rótulos da coleção alinhados entre PHP e JavaScript, disponibilidade de Farol de Névoa corrigida e introdução da Minha Lista compactada.
- Home deriva Assistindo/Quero assistir da biblioteca; fallbacks de imagem e singular de episódio foram corrigidos conforme a revisão anterior.
- JZL-04.1: progresso demonstrativo unificado entre Home e detalhes, cenários corrigidos, seleção inicial e navegação acessível de temporadas, cards 16:9 e hierarquia responsiva refinada.
- Links internos preservam o cenário validado; seções vazias são omitidas individualmente e o cenário em dia não sugere disponibilidades pendentes.
- Fallback de pôster, barras horizontais, datas futuras e Grid de episódios no desktop refinados conforme a revisão da JZL-02.
- Navegação de lançamentos habilitada quando o cenário possui conteúdo e card de pôster ampliado com contexto temporal opcional.
- JZL-01.1: Home experimental compactada, com próximos episódios em primeiro plano, cards responsivos e menor espaçamento vertical.
- Progresso acessível sincronizado com a interação, ação desabilitada sem JavaScript e ausência conhecida de imagem tratada sem requisição inválida.
- Pacote Composer definido como `josielviega/jzl-movies`.
- Nome de sessão definido como `jzl_movies_session` e timezone local como `America/Sao_Paulo`.
- Contratos e etapas `HD-*` classificados como históricos e inativos para este produto.
