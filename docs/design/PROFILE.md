# Perfil demonstrativo — JZL-07

`GET /prototipo/perfil` apresenta uma identidade fictícia e um resumo pessoal derivado das fixtures locais já usadas pelo protótipo. A tela não cria conta, autenticação, edição, rede social, banco ou persistência.

## Composição

O cabeçalho combina até quatro pôsteres locais recentes, avatar textual, nome `Josie Demo`, identificador `@josie-demo` e contadores sociais zerados. Os números sociais são explicitamente demonstrativos e não sugerem seguidores funcionais. O bloco principal mostra tempo conhecido assistido, filmes, episódios de séries, episódios de animes e obras concluídas; uma ação real leva ao histórico preservando o cenário validado.

Até seis obras distintas assistidas recentemente reutilizam `poster-section.php` e `poster-card.php`. A deduplicação usa o ID estável da obra e mantém a ordem da atividade mais recente. No cenário `novo`, identidade e escopo permanecem visíveis, enquanto estatísticas zeradas e estado vazio apontam para Explorar.

## Derivação das estatísticas

`ProfileFixtures` consome a projeção de `HistoryFixtures` e a classificação de `LibraryFixtures`, sem manter uma segunda fonte de progresso. Filmes e episódios são contados a partir de registros válidos do histórico. O total de tempo soma somente durações estruturadas conhecidas e pode ultrapassar o limite de uma duração individual; registros sem duração continuam contabilizados e tornam explícita a parcialidade do total. Séries e animes concluídos reutilizam a categoria `assistidos` da biblioteca, evitando redefinir conclusão.

Com a referência fixa em **18 de dezembro de 2026**, as fixtures produzem:

| Cenário | Filmes | Episódios de séries | Episódios de animes | Obras concluídas | Tempo conhecido |
|---|---:|---:|---:|---:|---:|
| `ativo` | 1 | 10 | 1 | 0 | 597 min (`9 h 57 min`) |
| `novo` | 0 | 0 | 0 | 0 | `0 min` |
| `em-dia` | 1 | 14 | 2 | 1 | 817 min (`13 h 37 min`) |

## Acessibilidade, responsividade e limites

A página mantém um único `h1`, landmarks existentes, texto além da cor, foco visível e alvos mínimos. O acesso ao histórico usa fundo branco e texto escuro com especificidade local, sem alterar globalmente os links. O resumo usa duas colunas nas menores larguras e quatro quando há espaço; a capa e as prateleiras permanecem compactas de 320 px ao desktop. Não há avaliações, gráficos, metas, edição, compartilhamento ou recursos sociais. Os números são projeções demonstrativas e não definem o futuro modelo de domínio.

## Reaproveitamento do Flickary

Foram consultados seletivamente `profile.php`, `public-profile.php` e `PersonalStatistics.php` do Flickary no SHA `ad6abcd93710966014e5d9a25860ea3574ca9deb`, sob licença MIT. Foram adaptadas apenas a hierarquia compacta de identidade, estatísticas e obras recentes; autenticação, repositórios, banco, relações sociais e regras de domínio não foram importados.

## Homologação

JZL-07 e JZL-07.1 aprovadas pelo usuário em 2026-12-17. O Host revisou o SHA `96bb582b87cd436436738c1124ff7226f90c2665` e confirmou a CI Windows/Linux 50046424728, sem reexecutar testes locais. A aprovação abrange o comportamento demonstrativo, não a implementação funcional futura.

A JZL-08B compacta capa, jornada e estatísticas no mobile e simplifica textos auxiliares, preservando identidade, tempo assistido, indicadores sociais, recentes, contraste do acesso ao histórico e projeções dos três cenários.
