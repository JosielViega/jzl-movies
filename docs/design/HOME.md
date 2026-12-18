# Home contextual — JZL-02

A Home experimental em `/prototipo` amplia a fundação Cinematic Minimal homologada sem introduzir domínio, persistência ou integração externa. Todo conteúdo continua fictício e existe apenas para demonstrar composição e estados de interface.

## Hierarquia

No cenário padrão `ativo`, as seções aparecem nesta ordem:

1. Próximos episódios.
2. Quero assistir.
3. Próximos lançamentos.
4. Disponíveis recentemente.
5. Em alta.
6. Explorar.

Próximos episódios preserva os cards compactos 16:9. Seu progresso, próximo episódio, temporada e título são derivados da mesma síntese dos episódios disponíveis usada nos detalhes, evitando percentuais paralelos. As seções de coleção e descoberta reutilizam o mesmo card 2:3 e a mesma view de seção. Próximos lançamentos usa um card específico, compacto e reutilizável, ordenado cronologicamente.

Na JZL-05, `Assistindo` e `Quero assistir` passam a ser derivados da projeção compartilhada de `LibraryFixtures`. A Home mostra no máximo três itens em acompanhamento e oferece um link para o excedente diretamente na categoria Assistindo da Minha Lista.

## Cenários demonstrativos

O parâmetro GET `cenario` aceita somente `ativo`, `novo` e `em-dia`. Ausência, arrays ou valores fora da allowlist resultam em `ativo`; o valor recebido não é refletido no HTML.

- `ativo`: coleção preenchida, episódios pendentes, lançamentos pessoais e disponibilidades recentes.
- `novo`: não renderiza coleção, episódios ou lançamentos pessoais; apresenta um convite curto e prioriza Em alta e Explorar.
- `em-dia`: substitui a lista de episódios por uma indicação compacta de estado e preserva coleção, futuros e disponibilidades recentes derivadas dos dados. Episódios disponíveis ficam assistidos, mas filmes recentes não assistidos continuam elegíveis.

O seletor “Controle de demonstração” envia um formulário GET para a página atual e funciona sem JavaScript, sessão ou armazenamento adicional. Links internos preservam o cenário validado; o convite do usuário novo direciona para `/prototipo/explorar`.

## Componentes e condicionais

- `episode-card.php`: acompanhamento demonstrativo com progresso acessível, marcar e desfazer.
- `poster-card.php`: pôster 2:3, fallback e contexto temporal opcional.
- `poster-section.php`: composição compartilhada das prateleiras de pôsteres.
- `release-card.php`: pôster pequeno, tipo, temporada/episódio quando aplicável e data destacada.
- `section-header.php`: título e descrição concisa.

Seções vazias são omitidas individualmente na Home. A ausência conhecida de imagem permanece representada por `null`, sem requisição inválida; falhas reais de imagens continuam tratadas pelo JavaScript existente.

## Referência temporal

As fixtures usam explicitamente **18 de dezembro de 2026** (`2026-12-18`) como data fictícia de referência. Desde a JZL-06, futuros e recentes são projeções de `ReleaseFixtures`: a Home mostra os três primeiros futuros (20, 22 e 23 de dezembro), liga para o excedente e deduplica mídia nos recentes. Esses dados não representam informação em tempo real.

## Reaproveitamento

O padrão de seção reutilizável, a renderização condicional e a densidade dos cards de agenda foram adaptados seletivamente das referências autorizadas do Flickary (`home-editorial-shelf.php` e `home.php`) no SHA `ad6abcd93710966014e5d9a25860ea3574ca9deb`, sob licença MIT. Nenhum domínio, autenticação, serviço TMDB ou infraestrutura de navegação foi importado.

## Limitações e decisões futuras

- não há calendário completo, regras definitivas de disponibilidade ou timezone de domínio;
- Em alta e Explorar são seleções estáticas, não ranking ou recomendação;
- coleção e estados assistidos não persistem;
- autenticação, catálogo TMDB, busca, perfil e arquitetura de domínio permanecem fora desta etapa;
- a fundação visual está homologada para o protótipo, mas nome, marca e regras funcionais continuam pendentes.

## Homologação e refinamentos

Home contextual aprovada pelo usuário em 2026-12-14, com capturas mobile dos três cenários. O Host confirmou a CI e revisou a implementação `9a0da5da5f23cbb7421640ca864bd36cd5c58d84`. A JZL-03 implementa os refinamentos não bloqueantes registrados nessa revisão; a nova navegação e seus ajustes foram homologados pelo usuário em 2026-12-14, conforme aprovação do roteiro manual da JZL-03. A JZL-04.1 apenas alinha os cards de acompanhamento às fixtures de detalhes; os refinamentos foram aprovados pelo usuário em 2026-12-15.

A JZL-08B preserva a ordem e os limites das seções, compacta espaçamentos e cards de próximos episódios no mobile e mantém ação, progresso, identificação e alvo mínimo de toque. Não adiciona banner nem altera projeções.

Na JZL-09A, a Home pode ser inserida pela região parcial do App Shell. Imagens e ações de acompanhamento são reinicializadas por um ciclo de vida idempotente; listeners não se acumulam. Como o estado demonstrativo continua apenas em memória, sair e voltar à Home renderiza novamente as fixtures do servidor.
