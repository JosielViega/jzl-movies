# Descoberta do protótipo — JZL-06

`/prototipo/explorar` usa as 12 entradas de `MediaDetailsFixtures` como catálogo local e fictício. A busca fica no primeiro plano e aceita trecho de título sem diferenciar caixa ou acentos, normaliza espaços e combina tipo, gênero, ano e ordenação.

Consultas devem ser UTF-8 válido, sem controles, entre 2 e 120 caracteres quando não vazias. Arrays e valores inválidos não são refletidos. Filtros fora das allowlists retornam aos padrões seguros. Sem busca ou filtros restritivos, a página mostra Em alta, Filmes, Séries e Animes; as prateleiras cobrem o catálogo sem repetir títulos. Com filtros, mostra contagem, grid responsivo e estado vazio com limpeza.

O formulário e os links de detalhes preservam o cenário validado. Não há TMDB, recomendação, ranking real, paginação ou persistência nesta etapa.
