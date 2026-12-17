# Histórico demonstrativo — JZL-07

`GET /prototipo/perfil/historico` apresenta a atividade fictícia que também alimenta as estatísticas do perfil. A rota é GET explícita, preserva `cenario` e aceita `tipo=todos|filmes|series|animes` por allowlist estrita. Valores ausentes, em array ou inválidos recaem em `todos` sem reflexão no HTML.

## Fonte e ordenação

`HistoryFixtures` deriva registros de `MediaDetailsFixtures`; pertencer à coleção, isoladamente, não cria histórico. Um filme entra somente quando lançado e marcado como assistido. Um episódio entra somente quando disponível e marcado como assistido. Cada item mantém ID estável, obra, tipo, título contextual, pôster local ou fallback, duração estruturada e data de atividade estruturada.

Datas ISO são validadas como calendário, não podem superar **18 de dezembro de 2026** nem anteceder a disponibilidade conhecida. Datas ausentes ou inválidas não apagam o registro: ele aparece no grupo `Data não informada`, depois dos grupos datados. A ordenação é data decrescente e ID estável como desempate. Os grupos recentes usam `Hoje` e `Ontem`; os demais usam data localizada em português.

Duração individual aceita somente minutos inteiros positivos até 65.535. Valores ausentes ou inválidos são exibidos como `Duração não informada` e não entram na soma de tempo do perfil. A formatação do total acumulado é separada, aceita inteiros não negativos sem o limite individual e usa aritmética de horas e minutos, nunca `DateTime`. Não há inferência a partir de rótulos textuais.

## Filtros e estados vazios

Os filtros alteram somente a projeção visível, preservando cenário e rota. Se o histórico global estiver vazio, a página aponta para Explorar. Se apenas o filtro estiver vazio, a interface oferece limpar o filtro sem afirmar que não existe atividade. Cards horizontais compactos ligam somente à obra, pois o protótipo não possui rota individual de episódio.

## Acessibilidade, responsividade e limites

Os filtros são links reais com estado atual textual, foco visível e alvos mínimos. A lista usa uma coluna no mobile e duas no desktop quando os cards preservam largura legível; a imagem mantém proporção 2:3 e fallback local. O mecanismo compartilhado oculta o fallback somente quando a imagem carrega e o restaura com `is-missing` em falha real, sem tratamento paralelo no componente. A navegação destaca Perfil como seção associada, mas não aplica `aria-current="page"` ao link de Perfil enquanto o histórico está aberto.

O histórico não implementa paginação, busca, exclusão, edição, avaliação, sincronização, API, banco ou persistência. Recarregar apenas recalcula as mesmas fixtures locais.

## Reaproveitamento do Flickary

Foram consultados seletivamente `history.php`, `WatchDuration.php`, `PersonalStatistics.php` e `PersonalStatisticsRepository.php` do Flickary no SHA `ad6abcd93710966014e5d9a25860ea3574ca9deb`, sob licença MIT. Foram adaptados os padrões de agrupamento cronológico, card compacto e normalização de duração; SQL, repositórios, autenticação e domínio persistente não foram importados.

## Homologação

JZL-07 e JZL-07.1 aprovadas pelo usuário em 2026-12-17. O Host revisou o SHA `96bb582b87cd436436738c1124ff7226f90c2665` e confirmou a CI Windows/Linux 50046424728, sem reexecutar testes locais. A aprovação abrange o comportamento demonstrativo, não a implementação funcional futura.

A JZL-08B aplica o painel compartilhado recolhível ao tipo e prioriza a linha do tempo. O resumo identifica o valor validado, enquanto retorno ao Perfil, agrupamento, datas, durações, estados vazios, cenário e fallback compartilhado permanecem inalterados. Os cards horizontais usam menor espaçamento sem ocultar informação essencial.
