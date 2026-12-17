# Detalhes de filmes, séries e animes — JZL-04

A rota demonstrativa `/prototipo/titulo/{id}` acrescenta detalhes cinematográficos ao protótipo sem introduzir banco, autenticação, TMDB ou persistência. Os dados são fixtures locais e usam **18 de dezembro de 2026** como referência temporal fixa.

## Composição visual

A página combina backdrop com degradê, pôster ou fallback, título principal, tipo, ano, duração quando conhecida, gêneros, situação de lançamento e sinopse. A hierarquia mantém o estilo Cinematic Minimal: uma identidade ampla, metadados compactos e superfícies discretas. `Arquivo Fantasma` demonstra imagem ausente sem URL vazia; duração ou exibição desconhecida é declarada textualmente, sem inventar dados.

## Rotas e identificadores

- `GET /prototipo/titulo/{id}` renderiza somente IDs conhecidos por `MediaDetailsFixtures`.
- IDs desconhecidos retornam HTTP 404.
- O parâmetro `cenario` continua limitado a `ativo`, `novo` e `em-dia`; valores inválidos recaem em `ativo` sem reflexão.
- O seletor de cenário envia para a própria página e os links da Home, Explorar, Minha Lista e Lançamentos preservam o cenário validado.

Os IDs estáveis incluem os dez títulos originais e, desde a JZL-05, `ultimo-fotograma` e `farol-de-nevoa`, adicionados para cobrir filme assistido e obra com exibição desconhecida sem alterar os exemplos existentes.

As datas usadas por projeções temporais são campos ISO estruturados, nunca extraídos dos textos localizados exibidos na interface. A JZL-06.1 registrou as datas já existentes de `Depois do Sol` (`2024-07-18`) e `Último Fotograma` (`2023-05-12`); datas de temporadas e episódios continuam independentes e somente são associadas quando há igualdade válida e explícita.

A JZL-07 acrescenta `durationMinutes` e `watchedAtIso` estruturados aos filmes e episódios pertinentes. O histórico exige marcação assistida e disponibilidade válida; a data da atividade não pode ser futura nem anteceder a disponibilidade conhecida. Duração e data desconhecidas permanecem `null`, sem análise dos textos localizados ou fabricação de valores. Pertencer à coleção não cria atividade por si só.

## Componentes

`poster-card.php`, `release-card.php` e `episode-card.php` expõem links HTML para os detalhes sem transformar os botões de acompanhamento em links aninhados. `media-episode-card.php` representa número, estado, data, duração e ação permitida do episódio; seu fallback compacto 16:9 preserva o ID estável, mas não simula uma rota individual inexistente. A página usa o layout e a navegação compartilhados, mas o título do conteúdo é o único `h1` e nenhuma seção global é marcada como destino atual.

## Temporadas e episódios

Séries e animes apresentam progresso, próximo episódio e temporadas antes da sinopse, mantendo todas as temporadas no HTML. Sem JavaScript, os painéis permanecem visíveis e as ações locais ficam desabilitadas; com JavaScript, os seletores são habilitados e apenas a temporada ativa fica visível, sem recarga. A temporada inicial contém o primeiro episódio disponível pendente ou, quando todos estão assistidos, é a última com episódios disponíveis. Trocar de temporada não recria o DOM, não é desfeito por uma ação de episódio e preserva as alterações locais.

Os estados são:

- `Assistido`: episódio disponível marcado no cenário ou pela ação local;
- `Próximo`: primeiro episódio disponível ainda não assistido;
- `Disponível`: demais episódios conhecidos e já exibidos;
- `Futuro`: data posterior a `2026-12-18`, sem ação de marcar;
- `Exibição não confirmada`: data desconhecida, sem ação de marcar.

## Estados demonstrativos e progresso

No cenário `novo`, a coleção e todas as marcações começam vazias. Em `ativo`, as fixtures exibem coleção e progresso parcial. Em `em-dia`, somente os episódios disponíveis dos títulos pertencentes à coleção começam assistidos; títulos fora da coleção, episódios futuros e episódios desconhecidos não recebem marcação automática. O cenário também não transforma filmes lançados em assistidos. Para filmes lançados, adicionar/remover da lista e marcar/desmarcar assistido funcionam somente em memória. Filmes futuros ou com lançamento desconhecido não oferecem marcação de assistido.

O progresso é calculado uma única vez em `MediaDetailsFixtures` como `episódios disponíveis assistidos / episódios disponíveis conhecidos`, arredondado para percentual inteiro. A mesma síntese alimenta detalhes e cards da Home, incluindo próximo episódio e percentual após a marcação. O texto, `aria-valuenow` e a barra são atualizados juntos. Estados futuros e desconhecidos não entram no denominador.

A JZL-05 acrescenta a categoria demonstrativa derivada ao detalhe. Marcar filme ou episódio adiciona automaticamente o título à coleção; remover não apaga marcações locais, e readicionar recupera a categoria calculada. Obras em andamento totalmente atualizadas exibem `Assistindo · Em dia`; disponibilidade restante desconhecida é declarada como não confirmada; somente obras encerradas e integralmente cobertas exibem `Assistidos · Concluído`. Encerramento sem marcação não inicia acompanhamento. `Farol de Névoa` preserva ano 2027 e disponibilidade desconhecida, sem data inventada ou indicação de exibição. O texto de quantidade usa singular em `1 episódio`. O fallback do pôster permanece oculto enquanto a imagem carrega e reaparece somente quando não há imagem ou ocorre falha real.

## Acessibilidade

A estrutura usa título principal único, regiões nomeadas, tabs com `aria-selected` e `aria-controls`, barra com semântica de `progressbar`, estados escritos além da cor, foco visível, alvos de pelo menos 44 px e anúncios `aria-live`. O seletor de temporadas sincroniza foco, `tabIndex`, estado e painel com ArrowLeft, ArrowRight, Home e End; Enter e Space preservam o comportamento nativo dos botões. Imagens têm dimensões; imagens decorativas têm texto alternativo vazio e os contêineres de pôster fornecem rótulo ou fallback. As transições respeitam `prefers-reduced-motion`.

## Reaproveitamento do Flickary

A composição de identidade e a hierarquia de temporadas, progresso e episódios foram adaptadas seletivamente de `media-detail.php` e `series-season.php` do Flickary no SHA `ad6abcd93710966014e5d9a25860ea3574ca9deb`, sob licença MIT. Não foram importados autenticação, formulários persistentes, avaliações, histórico, agenda, TMDB, domínio ou serviços do projeto de referência.

## Limitações e decisões futuras

As ações se perdem ao recarregar ou trocar de cenário. Rotas individuais de episódio estão fora do escopo, por isso os cards não apresentam links sem destino real. Sinopses, datas e durações são conteúdo fictício controlado. Regras reais de disponibilidade, catálogo externo, domínio, persistência, avaliações e acompanhamento funcional ficam para tarefas futuras; as categorias da JZL-05 são demonstrativas e não antecipam um modelo definitivo.

## Homologação e refinamento

A implementação original da JZL-04 recebeu homologação manual do usuário. A revisão técnica posterior do Host solicitou os refinamentos de consistência, acessibilidade e apresentação documentados na JZL-04.1; o Host confirmou a CI e revisou o SHA `458960ef0c52256227b7dbe8d0d4ae2074388b33`, e o usuário aprovou os refinamentos em 2026-12-15. O Host não reexecutou testes locais. Os refinamentos de fallback e singular foram incorporados pela JZL-05; a JZL-05.1 alinhou os casos extremos de classificação e recebeu homologação manual do usuário em 2026-12-15.

A JZL-08B reduz apenas espaçamentos e escala do título no mobile. A identidade, ações locais, temporadas, episódios, progresso, próximo episódio, disponibilidade e sinopse continuam com o mesmo comportamento.

A JZL-09A passa a carregar detalhes elegíveis pelo App Shell. O título do conteúdo continua sendo o único `h1`; imagens, coleção, marcação de filme/episódio e temporadas são reinicializadas de forma idempotente após cada inserção. Ações permanecem locais à renderização atual e o 404 de identificador desconhecido tem resposta parcial própria, sem eliminar o 404 HTML tradicional.
