# Lançamentos pessoais — JZL-06

`/prototipo/lancamentos` deriva sua agenda exclusivamente da coleção projetada por `MediaDetailsFixtures`. Filmes, estreias de temporada e episódios têm IDs de evento estáveis e distintos do título; datas conhecidas são campos ISO estruturados, nunca extraídos de rótulos localizados.

A referência fixa é `2026-12-18`. Eventos são agrupados, no máximo uma vez, em Hoje, Amanhã, Nesta semana, Em breve, Disponíveis recentemente ou Sem data confirmada. Datas futuras são crescentes, recentes são decrescentes e datas inválidas são descartadas. Filmes lançados com data estruturada seguem a mesma janela dos episódios; itens antigos e qualquer evento já assistido não contam nem aparecem. Uma estreia de temporada elimina a duplicação de seu primeiro episódio apenas quando ambos têm a mesma data ISO válida, preservando a marcação conhecida do episódio.

A Home consome a mesma projeção: três futuros cronológicos, link para excedentes e recentes sem duplicar mídia, inclusive filmes não assistidos no cenário em dia. A página completa mantém eventos individuais e filtro por tipo. Contagens consideram somente grupos visíveis; agenda global vazia direciona a Explorar, enquanto filtro sem correspondência limpa apenas o tipo e preserva o cenário.

A organização cronológica, o card compacto e o tratamento explícito de datas desconhecidas foram adaptados seletivamente de `resources/views/pages/schedule.php` e `app/Media/MediaReleasePolicy.php` do Flickary no SHA `ad6abcd93710966014e5d9a25860ea3574ca9deb`, sob licença MIT. Nenhuma regra de domínio ou classe externa foi importada. Agenda real, calendário complexo, timezone de domínio e notificações permanecem fora do escopo.

## Homologação

JZL-06 e JZL-06.1 aprovadas pelo usuário em 2026-12-16. O Host revisou o SHA `c6cab550e28b75cf008f550fcf67fb9071429730` e confirmou a CI Windows/Linux 49811243696, sem reexecutar testes locais. A aprovação abrange o comportamento demonstrativo, não a integração funcional futura.

Na JZL-08B, o filtro de tipo começa recolhido e seu valor validado permanece no resumo. Grupos, contagens, eventos, estados vazios e referência temporal são preservados, com cards horizontais mais densos no mobile.
