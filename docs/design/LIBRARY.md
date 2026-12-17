# Minha Lista e acompanhamento automático — JZL-05

`/prototipo/minha-lista` organiza a coleção fictícia do protótipo a partir das mesmas fixtures usadas pela Home e pelos detalhes. A tela continua sem banco, autenticação ou integração externa: categorias e contagens são projeções determinísticas do cenário validado e da referência temporal fixa de **18 de dezembro de 2026**.

## Composição e categorias

A página apresenta introdução curta, três categorias com contagens globais, filtro por tipo, ordenação e uma grade responsiva de pôsteres. A categoria não é armazenada separadamente:

| Categoria | Regra demonstrativa |
|---|---|
| Quero assistir | filme não assistido ou obra episódica da coleção sem episódio disponível assistido |
| Assistindo | obra episódica já iniciada, com progresso parcial, em dia mas ainda em exibição, ou com disponibilidade restante não confirmada |
| Assistidos | filme assistido ou obra episódica encerrada com todos os episódios disponíveis assistidos e sem episódio futuro/desconhecido |

`Em dia` é um estado dentro de **Assistindo**, não sinônimo de conclusão. Ele indica que todos os episódios disponíveis conhecidos foram assistidos e a história continua em andamento. `Disponibilidade não confirmada` cobre obras já iniciadas sem informação suficiente sobre o restante. `Concluído` exige situação encerrada, episódios conhecidos, cobertura integral dos elegíveis e ausência de episódios futuros ou desconhecidos. Uma história encerrada sem qualquer episódio assistido continua em **Quero assistir**.

## Filtros, ordenação e contagens

Os parâmetros GET aceitos são `categoria` (`quero-assistir`, `assistindo`, `assistidos`), `tipo` (`todos`, `filmes`, `series`, `animes`) e `ordem` (`atividade`, `titulo`, `adicionados`). Ausência, arrays ou valores fora das allowlists usam os padrões seguros sem refletir entrada arbitrária. Links e formulário preservam cenário e combinações válidas.

As contagens das categorias representam toda a coleção do cenário antes do filtro de tipo. A ordenação é determinística: atividade mais recente, título com comparação normalizada ou data de adição mais recente, sempre com desempates estáveis. Os filtros e a ordenação usam links e formulário GET nativos, portanto funcionam sem JavaScript.

## Estados vazios

- coleção vazia: convite para Explorar;
- categoria vazia: explicação específica da categoria;
- combinação de tipo vazia: mensagem para remover ou trocar o filtro.

Os estados nunca inventam conteúdo para preencher a grade. Itens fora da coleção não entram em contagens ou resultados.

## Fixtures compartilhadas e integração

`LibraryFixtures` projeta `MediaDetailsFixtures`, incluindo coleção, marcações, disponibilidade, situação da história e metadados estáveis de atividade/adição. A Home deriva `Assistindo` e `Quero assistir` dessa mesma projeção, com até três itens em acompanhamento e link para o excedente. Os detalhes recebem a categoria calculada e exibem a transição local junto das ações existentes.

Marcar um filme ou o primeiro episódio adiciona o título à coleção nesta demonstração. Remover da coleção não apaga as marcações locais; readicionar reapresenta a categoria derivada. Em séries e animes, marcar o último episódio disponível pode levar a `Assistindo · Em dia`, `Assistindo · Disponibilidade não confirmada` ou `Assistidos · Concluído`, conforme a situação da história. Desmarcar a última marcação devolve a obra a **Quero assistir**. Tudo se perde ao recarregar.

## Responsividade, imagens e acessibilidade

A introdução é deliberadamente compacta para priorizar o título da página, categorias, filtros, ordenação e grade. A grade preserva duas colunas em 320 px, três a partir de 375 px e cresce progressivamente em áreas maiores. Categorias e filtros continuam operáveis por teclado, com destino atual, nomes acessíveis, foco visível e estados escritos além de cor. Pôsteres com imagem escondem o caractere de fallback; imagem ausente ou falha real torna o fallback textual visível.

## Reaproveitamento do Flickary

Foi consultada apenas a organização visual de filtros, grade, estado vazio e parâmetros de URL em `resources/views/pages/library.php` do Flickary, SHA `ad6abcd93710966014e5d9a25860ea3574ca9deb`, sob licença MIT. Não foram importados domínio, queries, autenticação, persistência, serviços ou regras funcionais.

## Limitações e pendências

- categorias são regras demonstrativas, não decisão definitiva de domínio;
- datas de atividade e adição são fixtures estáveis, não histórico real;
- ações não persistem entre recargas ou páginas;
- filtros não representam busca nem catálogo completo;
- sincronização persistente, histórico, notificações, autenticação e JZL-06 permanecem fora do escopo.

## Homologação e refinamentos futuros

JZL-05 e JZL-05.1 aprovadas pelo usuário em 2026-12-15. O Host revisou o SHA `fbb61b7fa5f30e2a42c322d6e0b00f6ba7347317`, confirmou a CI Windows/Linux e avaliou a captura mobile, sem reexecutar testes locais. A homologação abrange a interface e os comportamentos demonstrativos, não regras definitivas de domínio. Avaliar na JZL-08 os refinamentos estéticos não bloqueantes: rótulos repetidos de categoria nos pôsteres, compactação da ordenação e barra horizontal das categorias.

A JZL-08B mantém categorias e contagens sempre visíveis e recolhe tipo e ordenação em um painel compartilhado. O card não repete `Quero assistir` dentro da categoria correspondente nem duplica o mesmo estado acima e abaixo do título; lançamento futuro, disponibilidade não confirmada, Em dia, pendências, progresso e distinção entre filme assistido e obra concluída permanecem explícitos.
