# Descoberta do protótipo — JZL-06

`/prototipo/explorar` usa as 12 entradas de `MediaDetailsFixtures` como catálogo local e fictício. A busca fica no primeiro plano e aceita trecho de título sem diferenciar caixa ou acentos, normaliza espaços e combina tipo, gênero, ano e ordenação.

Consultas devem ser UTF-8 válido, sem controles, entre 2 e 120 caracteres quando não vazias. Arrays e valores inválidos não são refletidos. Filtros fora das allowlists retornam aos padrões seguros. Sem busca, filtros ou ordenação especial, a página mostra Em alta, Filmes, Séries e Animes; as prateleiras cobrem o catálogo sem repetir títulos. Uma ordenação não padrão apresenta o catálogo completo ordenado. Com busca ou filtros, mostra contagem, a mesma grade responsiva da Minha Lista e estado vazio com limpeza.

O formulário e os links de detalhes preservam o cenário validado. Não há TMDB, recomendação, ranking real, paginação ou persistência nesta etapa.

O campo de busca, a organização dos filtros, o estado vazio e a transição entre descoberta e resultados foram adaptados seletivamente de `resources/views/pages/search.php`, `app/Controllers/SearchController.php` e `app/Discovery/ContentDiscoveryService.php` do Flickary no SHA `ad6abcd93710966014e5d9a25860ea3574ca9deb`, sob licença MIT. Nenhum serviço, integração TMDB ou classe externa foi importado.

## Homologação

JZL-06 e JZL-06.1 aprovadas pelo usuário em 2026-12-16. O Host revisou o SHA `c6cab550e28b75cf008f550fcf67fb9071429730` e confirmou a CI Windows/Linux 49811243696, sem reexecutar testes locais. A aprovação abrange o comportamento demonstrativo, não a integração funcional futura.
