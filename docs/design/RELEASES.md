# Lançamentos pessoais — JZL-06

`/prototipo/lancamentos` deriva sua agenda exclusivamente da coleção projetada por `MediaDetailsFixtures`. Filmes, estreias de temporada e episódios têm IDs de evento estáveis e distintos do título; datas conhecidas são campos ISO estruturados, nunca extraídos de rótulos localizados.

A referência fixa é `2026-12-18`. Eventos são agrupados, no máximo uma vez, em Hoje, Amanhã, Nesta semana, Em breve, Disponíveis recentemente ou Sem data confirmada. Datas futuras são crescentes, recentes são decrescentes e datas inválidas são descartadas. Disponibilidades de hoje/recentes já assistidas não aparecem; futuros e datas desconhecidas permanecem no cenário em dia. Uma estreia de temporada elimina a duplicação de seu primeiro episódio apenas quando ambos têm a mesma data explícita.

A Home consome a mesma projeção: três futuros cronológicos, link para excedentes e recentes sem duplicar mídia. A página completa mantém eventos individuais e filtro por tipo. Agenda real, calendário complexo, timezone de domínio e notificações permanecem fora do escopo.
