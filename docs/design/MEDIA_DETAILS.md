# Detalhes de filmes, séries e animes — JZL-04

A rota demonstrativa `/prototipo/titulo/{id}` acrescenta detalhes cinematográficos ao protótipo sem introduzir banco, autenticação, TMDB ou persistência. Os dados são fixtures locais e usam **18 de dezembro de 2026** como referência temporal fixa.

## Composição visual

A página combina backdrop com degradê, pôster ou fallback, título principal, tipo, ano, duração quando conhecida, gêneros, situação de lançamento e sinopse. A hierarquia mantém o estilo Cinematic Minimal: uma identidade ampla, metadados compactos e superfícies discretas. `Arquivo Fantasma` demonstra imagem ausente sem URL vazia; duração ou exibição desconhecida é declarada textualmente, sem inventar dados.

## Rotas e identificadores

- `GET /prototipo/titulo/{id}` renderiza somente IDs conhecidos por `MediaDetailsFixtures`.
- IDs desconhecidos retornam HTTP 404.
- O parâmetro `cenario` continua limitado a `ativo`, `novo` e `em-dia`; valores inválidos recaem em `ativo` sem reflexão.
- O seletor de cenário envia para a própria página e os links da Home, Explorar, Minha Lista e Lançamentos preservam o cenário validado.

Os IDs estáveis são `orbita-nove`, `jardim-neon`, `atlas-vermelho`, `mare-de-vidro`, `sinal-de-inverno`, `kintsugi-sete`, `depois-do-sol`, `cidade-suspensa`, `pulsar-azul` e `arquivo-fantasma`.

## Componentes

`poster-card.php`, `release-card.php` e `episode-card.php` agora expõem links HTML para os detalhes sem transformar os botões de acompanhamento em links aninhados. `media-episode-card.php` representa número, estado, data, duração, link de detalhe e ação permitida do episódio. A página usa o layout e a navegação compartilhados, mas o título do conteúdo é o único `h1` e nenhuma seção global é marcada como destino atual.

## Temporadas e episódios

Séries e animes apresentam todas as temporadas no HTML. Sem JavaScript, os painéis permanecem visíveis e as ações locais ficam desabilitadas; com JavaScript, os seletores são habilitados e apenas a temporada ativa fica visível, sem recarga. Trocar de temporada não recria o DOM e, portanto, preserva as alterações locais.

Os estados são:

- `Assistido`: episódio disponível marcado no cenário ou pela ação local;
- `Próximo`: primeiro episódio disponível ainda não assistido;
- `Disponível`: demais episódios conhecidos e já exibidos;
- `Futuro`: data posterior a `2026-12-18`, sem ação de marcar;
- `Exibição não confirmada`: data desconhecida, sem ação de marcar.

## Estados demonstrativos e progresso

No cenário `novo`, a coleção e todas as marcações começam vazias. Em `ativo`, as fixtures exibem coleção e progresso parcial. Em `em-dia`, todos os episódios disponíveis dos títulos acompanhados começam assistidos; episódios futuros e desconhecidos continuam fora do cálculo e sem ação. Para filmes lançados, adicionar/remover da lista e marcar/desmarcar assistido funcionam somente em memória. Filmes futuros ou com lançamento desconhecido não oferecem marcação de assistido.

O progresso é `episódios disponíveis assistidos / episódios disponíveis conhecidos`, arredondado para percentual inteiro. O texto, `aria-valuenow` e a barra são atualizados juntos. Estados futuros e desconhecidos não entram no denominador.

## Acessibilidade

A estrutura usa título principal único, regiões nomeadas, tabs com `aria-selected` e `aria-controls`, barra com semântica de `progressbar`, estados escritos além da cor, foco visível, alvos de pelo menos 44 px e anúncios `aria-live`. Imagens têm dimensões; imagens decorativas têm texto alternativo vazio e os contêineres de pôster fornecem rótulo ou fallback. As transições respeitam `prefers-reduced-motion`.

## Reaproveitamento do Flickary

A composição de identidade e a hierarquia de temporadas, progresso e episódios foram adaptadas seletivamente de `media-detail.php` e `series-season.php` do Flickary no SHA `ad6abcd93710966014e5d9a25860ea3574ca9deb`, sob licença MIT. Não foram importados autenticação, formulários persistentes, avaliações, histórico, agenda, TMDB, domínio ou serviços do projeto de referência.

## Limitações e decisões futuras

As ações se perdem ao recarregar ou trocar de cenário. O link de detalhe de episódio aponta para a âncora estável do próprio card porque rotas individuais de episódio estão fora do escopo. Sinopses, datas e durações são conteúdo fictício controlado. Regras reais de disponibilidade, catálogo externo, domínio, persistência, avaliações e acompanhamento funcional ficam para tarefas futuras; nenhuma decisão da JZL-05 é antecipada.
