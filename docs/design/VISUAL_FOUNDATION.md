# Fundação visual experimental — JZL-01

Esta fundação aplica a direção **Cinematic Minimal** a uma Home isolada em `/prototipo`. Ela usa conteúdo fictício; a fundação visual refinada na JZL-01.1 foi homologada pelo usuário em 2026-12-14, com captura mobile. Não representa identidade definitiva nem funcionalidade de domínio.

## Direção

- Imagens como protagonistas, superfícies escuras e hierarquia tipográfica direta.
- Branco como destaque de ação; verde reservado para progresso, sucesso e conclusão.
- Pouco texto, ações rápidas, conteúdo prioritário e leitura mobile-first.
- Sequel como referência visual principal; Netflix para descoberta; TV Time para acompanhamento.

## Tokens

| Papel | Valor |
|---|---|
| Fundo | `#0C0D10` |
| Superfície | `#17181D` |
| Superfície elevada | `#24262D` |
| Texto principal | `#F5F5F7` |
| Texto secundário | `#A1A1AA` |
| Borda | `#34363D` |
| Sucesso/assistido | `#34D399` |

Os tokens estão centralizados em `public/assets/css/prototype.css`, prefixados com `--prototype-` para evitar interferência no layout original. Espaçamentos: 4, 8, 12, 16, 24, 32 e 48 px. Raios: 8, 12, 16 px e pill. Transição padrão: 180 ms.

## Tipografia e proporções

Tipografia `system-ui` com fallbacks nativos, sem fontes externas. Pôsteres usam 2:3; cards de episódio usam 16:9. Todas as imagens declaram dimensões e `aspect-ratio`, carregam com `loading="lazy"` e `decoding="async"`.

## Componentes existentes

- navegação lateral no desktop e inferior no mobile;
- sprite local de ícones SVG;
- cabeçalho de seção sem subtítulo decorativo;
- card compacto de episódio com progresso e ação;
- card de pôster com tipo, ano e fallback;
- variação do card de pôster com categoria, progresso e estado para a grade da Minha Lista;
- feedback temporário em região `aria-live`.
- cabeçalho compacto de perfil com capa de pôsteres, identidade e resumo estatístico;
- card horizontal de histórico com imagem 2:3, metadados e duração explícita.

Os cinco destinos são páginas reais do protótipo, renderizadas no servidor. A definição compartilhada alimenta sidebar e navegação inferior, com `aria-current="page"` calculado no servidor e cenário validado preservado nos links.

## Responsividade

- **320–559 px:** margens de 16 px, cabeçalho compacto, navegação inferior, episódios em lista vertical e pôsteres em trilhas horizontais por toque. Entre 375 e 430 px, aproximadamente três pôsteres 2:3 permanecem visíveis; em 320 px, a trilha preserva legibilidade e indica continuidade.
- **560–899 px:** espaçamento ampliado e cards com maior aproveitamento horizontal.
- **900 px ou mais:** sidebar fixa, área principal independente e Grid de episódios que cria colunas somente quando cada card mantém largura útil para títulos legíveis.

As trilhas usam `overflow-x: auto`, `overscroll-behavior-inline: contain`, scroll-snap localizado e barras discretas que preservam a indicação de continuidade. O documento bloqueia overflow horizontal global apenas no layout do protótipo.

A Minha Lista usa grade própria em vez de trilha: duas colunas em 320 px, três entre 375 e 559 px e preenchimento progressivo em telas maiores. O mesmo contêiner de imagem esconde o fallback quando a imagem está válida e o restaura para ausência conhecida ou erro de carregamento.

Perfil e histórico mantêm a mesma escala e os mesmos tokens: o resumo estatístico passa de duas para quatro colunas quando há espaço, e o histórico passa de uma para duas colunas somente no desktop. Verde continua reservado ao tempo assistido e demais estados positivos; filtros, datas e superfícies permanecem neutros.

## Interação demonstrativa

JavaScript puro habilita a ação somente depois de registrar sua interação, permite marcar um episódio como assistido, aumenta o progresso fictício, troca a ação para desfazer e anuncia o resultado. O estado existe somente na memória da página; não há `localStorage`, cookie, banco ou chamada de API. Recarregar restaura os dados do Controller.

## Acessibilidade

- alvos interativos com aproximadamente 44 px ou mais;
- skip link, landmarks, títulos hierárquicos e nomes acessíveis;
- foco visível para teclado;
- `aria-pressed` na ação de acompanhamento, `role="progressbar"` com `aria-valuenow` sincronizado e `aria-live` no feedback;
- destino atual identificado por `aria-current="page"` em cada navegação;
- `prefers-reduced-motion` reduz transições;
- fallback textual quando uma imagem falha;
- ausência conhecida de imagem representada por `null`, sem renderizar `<img>` ou solicitar URL inválida.

Na JZL-03, o aviso do fallback foi separado da etiqueta de tipo nos pôsteres estreitos. Datas futuras usam cor neutra; verde permanece reservado para progresso, sucesso e conclusão.

## Origem e licença do reaproveitamento

Foram consultados seletivamente `discovery-card.php`, `media-card.php`, `layouts/app.php` e trechos relacionados de `public/assets/css/app.css` do [Flickary](https://github.com/JosielViega/flickary), SHA `ad6abcd93710966014e5d9a25860ea3574ca9deb`, licença MIT.

Foram adaptadas somente as ideias de fallback sob a imagem, escaping contextual, proporção 2:3, lazy loading, scroll-snap e navegação responsiva. Markup, classes, tokens, ilustrações e interação foram criados especificamente para o JZL Movies. Nenhuma classe de domínio, fonte, biblioteca ou folha CSS completa foi importada.

Na JZL-02, as referências autorizadas `home-editorial-shelf.php` e `pages/home.php` do mesmo SHA orientaram seletivamente a extração da seção reutilizável de pôsteres, a renderização condicional dos cenários e a densidade do card de agenda. O reaproveitamento continuou restrito a padrões de apresentação, sem importar domínio ou infraestrutura.

## Limitações e pendências

- conteúdo, progresso, identidade, histórico e estatísticas de perfil são demonstrativos; a navegação entre páginas é real, mas não representa domínio funcional;
- a fundação e a paleta de trabalho estão homologadas para o protótipo; nome comercial e identidade de marca definitiva continuam pendentes;
- não há catálogo externo, TMDB, persistência, autenticação, edição de perfil ou recursos sociais;
- a homologação do usuário abrange a fundação visual; ajustes de legibilidade/responsividade podem ser necessários conforme evoluam as telas. O Host não executou homologação local independente.

## Refinamento mobile JZL-08B

A direção Cinematic Minimal passa a usar um painel compartilhado em `details/summary` para pesquisa e filtros. Os controles começam recolhidos, preservam resumo textual, indicador de valores não padrão, foco visível e alvo mínimo de 44 px. Espaçamentos, cards horizontais e barras de rolagem foram compactados sem mudar paleta, proporções, cinco destinos ou mecanismos GET.

## Homologação visual final — JZL-08C

O usuário aprovou a fundação visual refinada em 2026-12-17. O Host revisou a implementação `95e760c70527c8f519e2bd777b93e48dbdade9e3` e confirmou a CI Windows/Linux 50104175786. A referência visual mobile fica homologada para a evolução incremental; responsividade desktop permanece exigida, sem layout exclusivo. A aprovação não implica que a marca, o domínio ou o desempenho funcional estejam concluídos. O baseline quantitativo coletado sem CSS foi descartado; não há percentual de melhoria medido pelo Host.

## Preservação visual no App Shell

A JZL-09A preserva tokens, proporções, breakpoints e composição homologados. Durante a navegação dinâmica, o conteúdo atual permanece visível com redução discreta de opacidade e indicação de atividade; não há skeleton, tela intermediária nem atraso mínimo. Falhas usam a região de feedback existente e oferecem recuperação por link nativo. A validação responsiva continua cobrindo 320, 375, 422, 430 e 1200 px sem overflow global.
