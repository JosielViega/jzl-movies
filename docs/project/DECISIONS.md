# Decisões do JZL Movies

## JZL-ADR-001 — Base técnica provisória

Usar PHP, MySQL, Composer, HTML, CSS e JavaScript sobre a fundação derivada do ModeloPHP, preservando compatibilidade com hospedagem compartilhada HostGator, licença MIT, segurança, testes e deploy fail-closed.

## JZL-ADR-002 — Governança Host-Driven

Preservar o fluxo em que o usuário decide e homologa, o ChatGPT Host planeja e revisa, e o Codex executa tarefas delimitadas. Os contratos `HD-*` são históricos e inativos; o primeiro contrato próprio será preparado após o baseline.

## JZL-ADR-003 — Produto gratuito e fontes de referência

O produto não terá monetização. TMDB será a fonte principal do catálogo e a única fonte de avaliações. Sequel, Netflix, TV Time e Letterboxd orientam, respectivamente, visual, descoberta, acompanhamento e perfil/histórico, sem incorporar código de terceiros.

## JZL-ADR-004 — Fundação visual do protótipo

Adotar a direção Cinematic Minimal, mobile-first, visual e minimalista como fundação homologada do protótipo após a JZL-01.1. A homologação cobre composição, paleta de trabalho, componentes e responsividade demonstrativa; não aprova nome comercial, identidade de marca definitiva nem regras de domínio.

## JZL-ADR-005 — Navegação multipágina do protótipo

Usar rotas GET explícitas, renderização PHP no servidor e links nativos para as cinco páginas demonstrativas. O cenário validado via query string acompanha os links e o seletor, sem sessão adicional, SPA, AJAX ou persistência. Esta decisão valida a composição compartilhada e não define arquitetura de domínio futura.

## JZL-ADR-006 — Perfil e histórico como projeções demonstrativas

Derivar histórico e estatísticas das fixtures estruturadas de detalhes e da classificação existente da biblioteca. Data assistida e duração em minutos são metadados explícitos; textos de apresentação nunca são analisados para recuperar domínio. Registros sem data ou duração permanecem visíveis com estado desconhecido, e conclusão não é redefinida fora de `LibraryFixtures`. Esta decisão vale somente para o protótipo e não antecipa banco, autenticação ou modelo de domínio.

## JZL-ADR-007 — Direção de desempenho e navegação futura

Planejar a evolução mobile-first como App Shell progressivo sobre rotas PHP tradicionais, preservando URLs, histórico e fallback sem JavaScript. Priorizar viewport, carregamento sob demanda, cache limitado, prefetch controlado e dados compartilhados antes da integração real com TMDB. A JZL-08B registra essa direção, mas não implementa SPA, navegação dinâmica, cache, prefetch, Service Worker ou infraestrutura especulativa.

## JZL-ADR-008 — App Shell como aprimoramento progressivo

Manter cada rota do protótipo como documento PHP completo e adicionar um contrato parcial versionado somente para navegações elegíveis. O cliente preserva shell, URL, histórico, foco e rolagem, valida integralmente a resposta antes da troca e oferece recuperação por carregamento nativo. Inicializações JavaScript devem ser repetíveis e sem listeners duplicados. Cache, prefetch, Service Worker e dados compartilhados não fazem parte desta decisão e dependem de contratos posteriores. A JZL-ADR-005 permanece como fundamento do fallback e da renderização no servidor; sua exclusão de AJAX descreve a fase JZL-03, superada apenas pelo aprimoramento progressivo delimitado aqui.

## JZL-ADR-009 — Cache limitado de páginas visitadas

Reaproveitar os mesmos nós DOM de páginas efetivamente visitadas, mantendo somente a ativa no documento. O cache da sessão do documento usa `Map`, limite experimental de seis inativas, TTL de cinco minutos e remoção LRU; a página inicial entra sem nova requisição. A identidade inclui rota e parâmetros GET canônicos, sem âncora ou `__jzl_fragment`. Hits preservam estado local e não exibem carregamento; misses continuam sob o contrato e a recuperação da JZL-ADR-008. Não há prefetch, persistência ou sincronização de domínio, e uma futura identidade autenticada exigirá isolamento e invalidação explícitos.

## Decisões pendentes

- Nome comercial definitivo.
- Identidade visual definitiva.
- Estados detalhados da coleção.
- Delimitação final do MVP.
- Arquitetura de domínio.

As pendências não devem ser resolvidas implicitamente durante tarefas técnicas.
